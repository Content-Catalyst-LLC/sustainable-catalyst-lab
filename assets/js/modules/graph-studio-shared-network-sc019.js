/* Sustainable Catalyst Lab — SC-019 Graph Studio adoption of the shared research graph runtime (opt-in, default off).
 *
 * Graph Studio keeps its scientific authority: the native provenance module (v0.135.8.5.3) still builds the model,
 * owns traversal (all / upstream / downstream / focus), the context-aware relation filter, layouts, selection and
 * per-project presentation-state persistence. This module only maps the subgraph Graph Studio selects to the
 * shared contract (sc-shared-research-graph/1.0, revision 1.1) and asks the authoritative shared runtime (vendored,
 * see assets/lib/sc-shared-research-graph-3.84.0/SHARED_GRAPH_RUNTIME_LOCK.json) to draw it. Selections made in the
 * shared view are sent back to Graph Studio (selectNode / selectEdge), which persists them as before.
 *
 * Off unless the WordPress option and filter enable it (PHP loader) or, for local review, the page sets
 * window.SCLabSharedNetworkSC019Enabled = true. It follows the native contract: no DOM observers, no simulated input, no requests.
 */
(function (W, factory) {
  'use strict';
  const api = factory(W);
  if (typeof module === 'object' && module.exports) module.exports = api;
  if (W && W.document) {
    const Lab = W.SCLab = W.SCLab || {};
    Lab.GraphStudioSharedNetworkSC019 = api;
    if (W.SCLabSharedNetworkSC019Enabled === true) api.enable();
  }
})(typeof window !== 'undefined' ? window : undefined, function (W) {
  'use strict';
  const VERSION = '0.1.0';
  const GRAPH_SCHEMA = 'sc-shared-research-graph/1.0';
  const HOST_ATTR = 'data-gs-shared-network';
  const S = { enabled: false, host: null, view: null, signature: null, renders: 0 };

  const str = (v) => (v === undefined || v === null ? '' : String(v));
  const inferred = (meta) => !!meta && (meta.inferred === true || meta.explicit === false || str(meta.basis).toLowerCase() === 'inferred');

  /** Map Graph Studio's model and its visible subgraph to the shared contract. Pure; no scientific values are added. */
  function toSharedGraph(model, visible, opts) {
    const o = opts || {};
    const m = model || { nodes: [], edges: [] };
    const nodeIds = visible && Array.isArray(visible.nodes) ? new Set(visible.nodes) : null;
    const edgeIds = visible && Array.isArray(visible.edges) ? new Set(visible.edges) : null;
    const nodes = (m.nodes || []).filter((n) => n && (!nodeIds || nodeIds.has(n.id))).map((n) => ({
      id: str(n.id), kind: str(n.type || 'object').toLowerCase(), group: str(n.type || 'object').toLowerCase(),
      label: str(n.label || n.id), summary: str(n.detail), sourceProduct: 'lab', authority: 'graph-studio-provenance',
      objectRef: str(n.objectRef || n.id), metadata: n.metadata && typeof n.metadata === 'object' ? n.metadata : {},
    }));
    const present = new Set(nodes.map((n) => n.id));
    const edges = (m.edges || []).filter((e) => e && (!edgeIds || edgeIds.has(e.id)) && present.has(str(e.from)) && present.has(str(e.to)))
      .map((e) => ({
        id: str(e.id), source: str(e.from), target: str(e.to), relation: str(e.relation || 'related-to'),
        explicit: !inferred(e.metadata), directed: true, traceable: true,
        metadata: e.metadata && typeof e.metadata === 'object' ? e.metadata : {},
      }));
    const limitations = ['Presentation only: Graph Studio decides which objects and relationships are shown; nothing is inferred by the renderer.'];
    if (m.source === 'derived-declared-lineage') limitations.push('This lineage is derived from the bound figure\'s declared configuration, not from recorded provenance.');
    return {
      schema: GRAPH_SCHEMA, contractRevision: '1.1', graphId: 'lab:graph-studio:' + str(m.signature ? hash(m.signature) : 'unbound'),
      sourceProduct: 'lab', project: { id: o.projectId || null, title: o.title || 'Graph Studio provenance' },
      lens: 'provenance', availableLenses: ['provenance'], nodes, edges,
      semantics: { source: str(m.source || 'unknown'), traversal: str(visible && visible.traversal || 'all'), relation: str(visible && visible.relation || 'all') },
      limitations,
      boundaries: { automaticTruthDetermination: false, automaticCausalityInference: false, productAuthority: 'graph-studio' },
    };
  }

  function hash(s) { let h = 2166136261; for (let i = 0; i < s.length; i++) { h ^= s.charCodeAt(i); h = Math.imul(h, 16777619); } return (h >>> 0).toString(16); }
  function native() { return W && W.SCLab && W.SCLab.GraphStudioNativeProvenanceV013585; }
  function runtime() { return W && W.SCSharedResearchGraphRuntime; }

  function ensureHost() {
    const n = native(), t = n && n.target && n.target();
    if (!t || !t.parentNode) return null;
    if (S.host && S.host.isConnected) return S.host;
    const host = W.document.createElement('section');
    host.setAttribute(HOST_ATTR, VERSION);
    host.setAttribute('aria-label', 'Provenance network drawn with the shared research graph renderer');
    t.parentNode.insertBefore(host, t.nextSibling);
    S.host = host;
    return host;
  }

  /** Draw Graph Studio's current visible subgraph with the shared runtime. Returns false when anything is missing. */
  function render(host) {
    const n = native(), R = runtime();
    if (!n || !R || typeof n.currentModel !== 'function' || typeof R.create !== 'function') return false;
    const target = host || ensureHost();
    if (!target) return false;
    const model = n.currentModel();
    if (!model) return false;
    const vis = n.visibleSubgraph();
    const sig = JSON.stringify([model.signature, vis.nodes, vis.edges]);
    if (target === S.host && sig === S.signature && S.view) return true; // selection-only change: the shared view already shows it
    S.signature = sig;
    S.view = S.view || R.create();
    S.view.render(target, toSharedGraph(model, vis), {
      title: 'Provenance network', subtitle: 'Graph Studio traversal: ' + vis.traversal + ' · relation: ' + vis.relation,
      labels: { kicker: 'GRAPH STUDIO / PROVENANCE (SHARED RENDERER)', footLeft: 'Shared renderer · Graph Studio remains the provenance authority', footRight: 'Selections are saved by Graph Studio' },
      inspector: false, colorBy: 'group',
      onSelect: (node) => { try { n.selectNode(node.id); } catch (_e) { /* Graph Studio refuses unknown ids */ } },
      onEdgeSelect: (edge) => { try { n.selectEdge(edge.id); } catch (_e) { /* idem */ } },
    });
    S.renders++;
    return true;
  }

  function onState() { if (S.enabled) render(); }

  function enable() {
    if (S.enabled || !W || !W.document) return S.enabled;
    S.enabled = true;
    W.document.addEventListener('sc-lab:native-provenance-state', onState);
    if (W.document.readyState === 'loading') W.document.addEventListener('DOMContentLoaded', () => W.setTimeout(onState, 0));
    else W.setTimeout(onState, 0);
    return true;
  }

  function status() {
    const R = runtime();
    return { version: VERSION, enabled: S.enabled, runtimeVersion: R && R.version || null, hostMounted: !!(S.host && S.host.isConnected), renders: S.renders, nativeAuthority: true };
  }

  return Object.freeze({ version: VERSION, toSharedGraph, render, enable, status });
});

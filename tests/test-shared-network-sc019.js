'use strict';
// SC-019 Graph Studio shared network: vendored runtime lock and the adapter's mapping (Node, no browser).
const fs = require('fs');
const path = require('path');
const crypto = require('crypto');
const root = path.resolve(__dirname, '..');
const A = require(path.join(root, 'assets/js/modules/graph-studio-shared-network-sc019.js'));
function ok(value, message) { if (!value) { console.error('FAIL - ' + message); process.exit(1); } }

// 1. The vendored runtime is byte-identical to the lock (the authoritative copy lives in the Workspace package).
const vdir = path.join(root, 'assets/lib/sc-shared-research-graph-3.84.0');
const lock = JSON.parse(fs.readFileSync(path.join(vdir, 'SHARED_GRAPH_RUNTIME_LOCK.json'), 'utf8'));
ok(lock.schema === 'sc-shared-research-graph-runtime-lock/1.0' && lock.decision === 'SC-019', 'lock schema and decision');
for (const f of lock.files) {
  const bytes = fs.readFileSync(path.join(vdir, f.path));
  ok(crypto.createHash('sha256').update(bytes).digest('hex') === f.sha256, 'vendored file matches lock: ' + f.path);
}
const runtimeJs = fs.readFileSync(path.join(vdir, 'sc-shared-research-graph-runtime.js'), 'utf8');
ok(runtimeJs.includes("const VERSION='" + lock.runtimeVersion + "'"), 'runtime version matches lock');

// 2. Mapping keeps Graph Studio's decisions: only the visible subgraph, no added scientific values.
const model = {
  source: 'bound-scientific-object', signature: 'sig-1',
  nodes: [
    { id: 'source', type: 'source', label: 'SOURCE', detail: 'Survey', objectRef: 'obj:source', metadata: {} },
    { id: 'dataset', type: 'dataset', label: 'DATASET', detail: '120 rows', objectRef: 'obj:dataset', metadata: {} },
    { id: 'transform', type: 'transform', label: 'TRANSFORM', detail: 'Pipeline', objectRef: 'obj:t', metadata: {} },
    { id: 'figure', type: 'figure', label: 'FIGURE', detail: '', objectRef: 'obj:f', metadata: {} },
  ],
  edges: [
    { id: 'e1', from: 'source', to: 'dataset', relation: 'sourced-from', metadata: {} },
    { id: 'e2', from: 'dataset', to: 'transform', relation: 'transformed-by', metadata: { inferred: true } },
    { id: 'e3', from: 'transform', to: 'figure', relation: 'renders', metadata: {} },
  ],
};
const all = A.toSharedGraph(model, { nodes: ['source', 'dataset', 'transform', 'figure'], edges: ['e1', 'e2', 'e3'], traversal: 'all', relation: 'all' });
ok(all.schema === 'sc-shared-research-graph/1.0' && all.contractRevision === '1.1' && all.sourceProduct === 'lab', 'contract envelope');
ok(all.nodes.length === 4 && all.edges.length === 3, 'all objects shown when Graph Studio shows all');
ok(all.edges.find((e) => e.id === 'e1').explicit === true && all.edges.find((e) => e.id === 'e2').explicit === false, 'inferred only where Graph Studio metadata says so');
ok(all.edges.every((e) => e.directed === true && e.source && e.target), 'provenance edges are directed');
ok(all.nodes.every((n) => n.authority === 'graph-studio-provenance' && !('community' in n) && !('membershipStability' in n)), 'no community or stability values invented');
ok(all.edges.every((e) => !('weight' in e)), 'no weights invented');
const up = A.toSharedGraph(model, { nodes: ['dataset', 'source'], edges: ['e1'], traversal: 'upstream', relation: 'all' });
ok(up.nodes.map((n) => n.id).sort().join() === 'dataset,source' && up.edges.length === 1, 'upstream traversal subgraph from Graph Studio is respected');
ok(up.semantics.traversal === 'upstream', 'traversal recorded');
const filtered = A.toSharedGraph(model, { nodes: ['source', 'dataset', 'transform', 'figure'], edges: ['e3'], traversal: 'all', relation: 'renders' });
ok(filtered.edges.length === 1 && filtered.edges[0].relation === 'renders', 'relation filter from Graph Studio is respected');
const derived = A.toSharedGraph({ ...model, source: 'derived-declared-lineage' }, null);
ok(derived.limitations.some((l) => /declared configuration/.test(l)) && derived.nodes.length === 4, 'derived lineage is labelled as such');
ok(A.toSharedGraph(null, null).nodes.length === 0, 'empty model is safe');

// 3. Interaction rules of the native provenance contract also hold for the adapter.
const js = fs.readFileSync(path.join(root, 'assets/js/modules/graph-studio-shared-network-sc019.js'), 'utf8');
ok(!js.includes('MutationObserver') && !js.includes('.click()') && !/\bfetch\(/.test(js) && !js.includes('localStorage'), 'no observers, synthetic clicks, requests or own persistence');
const nativeJs = fs.readFileSync(path.join(root, 'assets/js/modules/graph-studio-native-provenance-v013585.js'), 'utf8');
ok(/visibleSubgraph,target\}/.test(nativeJs) && nativeJs.includes('function visibleSubgraph(){const v=S.model?visibilityResult()'), 'native module exposes its own visible subgraph (read-only)');
console.log('PASS SC-019 Graph Studio shared network adapter and vendored runtime lock');

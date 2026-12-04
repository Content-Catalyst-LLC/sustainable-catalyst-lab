<?php
if (!defined('ABSPATH')) { exit; }

/**
 * SC-019 — Graph Studio adoption of the authoritative shared research graph runtime (Workspace
 * packages/sc-shared-research-graph). Default off.
 *
 * When enabled (option '1' and the filter left true), Lab pages load the vendored runtime and its stylesheet,
 * only after both match the SHA-256 recorded in SHARED_GRAPH_RUNTIME_LOCK.json, and then an adapter that draws
 * Graph Studio's provenance subgraph with it beside the native view. The native provenance module keeps the
 * model, traversal, relation filtering, layouts, selection and per-project persistence; this is presentation only.
 * If a vendored file is missing or modified, nothing is served and Graph Studio is unchanged.
 */
final class SC_Lab_Graph_Studio_Shared_Network_SC019 {
    const VERSION = '0.1.0';
    const FEATURE = 'SC-019/graph-studio-shared-network';
    const OPTION = 'sc_lab_shared_network_renderer_enabled';
    const VENDOR = 'assets/lib/sc-shared-research-graph-3.84.0/';
    const LOCK = 'assets/lib/sc-shared-research-graph-3.84.0/SHARED_GRAPH_RUNTIME_LOCK.json';
    const JS = 'assets/js/modules/graph-studio-shared-network-sc019.js';

    private static $verified = null;

    public static function init() {
        add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueue'), PHP_INT_MAX);
    }

    public static function is_enabled() {
        $enabled = get_option(self::OPTION, '0') === '1';
        return apply_filters('sc_lab_shared_network_renderer_enabled', $enabled) === true;
    }

    /** Lock entries for the runtime script and stylesheet, or null when the lock is unreadable. */
    public static function lock_files() {
        $path = SC_LAB_DIR . self::LOCK;
        if (!is_file($path)) { return null; }
        $lock = json_decode((string) file_get_contents($path), true);
        if (!is_array($lock) || ($lock['schema'] ?? '') !== 'sc-shared-research-graph-runtime-lock/1.0' || !is_array($lock['files'] ?? null)) { return null; }
        $out = array();
        foreach ($lock['files'] as $f) {
            if (in_array($f['role'] ?? '', array('runtime', 'styles'), true)) { $out[$f['role']] = $f; }
        }
        return count($out) === 2 ? $out : null;
    }

    public static function vendor_verified() {
        if (self::$verified === null) {
            $files = self::lock_files();
            $ok = $files !== null;
            foreach ((array) $files as $f) {
                $p = SC_LAB_DIR . self::VENDOR . basename((string) $f['path']);
                $ok = $ok && is_file($p) && hash_equals((string) $f['sha256'], (string) hash_file('sha256', $p));
            }
            self::$verified = $ok;
        }
        return self::$verified;
    }

    /** Same scope as the figure bundle renderer: the Lab app page only. */
    private static function is_lab_request() {
        if (is_admin()) { return false; }
        global $post;
        if ($post instanceof WP_Post && has_shortcode((string) $post->post_content, 'sc_lab_app')) { return true; }
        if (function_exists('is_page') && is_page('lab')) { return true; }
        $path = isset($_SERVER['REQUEST_URI']) ? (string) parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
        return (bool) preg_match('~/(?:lab)/?$~', $path);
    }

    public static function enqueue() {
        if (!self::is_lab_request() || !self::is_enabled() || !self::vendor_verified()) { return; }
        $files = self::lock_files();
        $ver = substr((string) $files['runtime']['sha256'], 0, 16);
        wp_enqueue_style('sc-shared-research-graph-runtime', SC_LAB_URL . self::VENDOR . basename((string) $files['styles']['path']), array(), substr((string) $files['styles']['sha256'], 0, 16));
        wp_enqueue_script('sc-shared-research-graph-runtime', SC_LAB_URL . self::VENDOR . basename((string) $files['runtime']['path']), array(), $ver, true);
        wp_add_inline_script('sc-shared-research-graph-runtime', 'window.SCLabSharedNetworkSC019Enabled=true;', 'after');
        wp_enqueue_script('sc-lab-graph-studio-shared-network-sc019', SC_LAB_URL . self::JS, array('sc-shared-research-graph-runtime'), self::VERSION, true);
        // No dependency on the native module's handle (a zero-request alias since v0.152.0.5): the adapter waits for
        // Graph Studio's 'sc-lab:native-provenance-state' event, so load order does not matter.
    }
}

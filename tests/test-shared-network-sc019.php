<?php
// SC-019 Graph Studio shared network: WordPress loader contract (stubbed WordPress). Default off; fail closed.
$root = dirname(__DIR__);
define('ABSPATH', '/');
define('SC_LAB_URL', 'https://example.test/wp-content/plugins/sustainable-catalyst-lab/');
$assert = function ($cond, $msg) { if (!$cond) { fwrite(STDERR, "FAIL - $msg\n"); exit(1); } };
$GLOBALS['options'] = array(); $GLOBALS['enqueued'] = array(); $GLOBALS['inline'] = array(); $GLOBALS['filters'] = array(); $GLOBALS['actions'] = array();
class WP_Post { public $post_content = '[sc_lab_app module="graph-studio"]'; }
function add_action($tag, $cb) { $GLOBALS['actions'][$tag][] = $cb; }
function is_admin() { return false; }
function is_page($slug) { return false; }
function has_shortcode($content, $tag) { return strpos($content, '[' . $tag) !== false; }
function get_option($k, $d = false) { return array_key_exists($k, $GLOBALS['options']) ? $GLOBALS['options'][$k] : $d; }
function apply_filters($tag, $value) { return isset($GLOBALS['filters'][$tag]) ? $GLOBALS['filters'][$tag]($value) : $value; }
function wp_enqueue_script($h, $src, $deps = array(), $ver = false) { $GLOBALS['enqueued'][$h] = array($src, $deps, $ver); }
function wp_enqueue_style($h, $src, $deps = array(), $ver = false) { $GLOBALS['enqueued']['style:' . $h] = array($src, $deps, $ver); }
function wp_add_inline_script($h, $js, $pos = 'after') { $GLOBALS['inline'][$h][$pos][] = $js; }
$GLOBALS['post'] = new WP_Post();

$plugin = file_get_contents($root . '/sustainable-catalyst-lab.php');
$assert(strpos($plugin, 'SC_Lab_Graph_Studio_Shared_Network_SC019::init();') !== false, 'plugin initializes the SC-019 loader');

$tampered = getenv('SC019_TAMPERED_DIR');
define('SC_LAB_DIR', $tampered ? rtrim($tampered, '/') . '/' : $root . '/');
require $root . '/includes/class-sc-lab-graph-studio-shared-network-sc019.php';
$C = 'SC_Lab_Graph_Studio_Shared_Network_SC019';
$C::init();
$run = function () { $GLOBALS['enqueued'] = array(); $GLOBALS['inline'] = array(); foreach ($GLOBALS['actions']['wp_enqueue_scripts'] as $cb) { call_user_func($cb); } };

// Default: off, nothing served, Graph Studio unchanged.
$run();
$assert(!$C::is_enabled() && $GLOBALS['enqueued'] === array(), 'default off serves nothing');
// Option on but the filter vetoes: still off.
$GLOBALS['options'][$C::OPTION] = '1';
$GLOBALS['filters']['sc_lab_shared_network_renderer_enabled'] = function ($v) { return false; };
$run();
$assert($GLOBALS['enqueued'] === array(), 'filter can veto');
unset($GLOBALS['filters']['sc_lab_shared_network_renderer_enabled']);
$run();
if ($tampered) {
    $assert(!$C::vendor_verified() && $GLOBALS['enqueued'] === array(), 'a modified vendored runtime is never served');
    echo "PASS SC-019 shared network loader refuses a modified vendored runtime\n";
    exit(0);
}
$assert($C::vendor_verified(), 'vendored runtime matches its lock');
$e = $GLOBALS['enqueued'];
$assert(isset($e['sc-shared-research-graph-runtime'], $e['style:sc-shared-research-graph-runtime'], $e['sc-lab-graph-studio-shared-network-sc019']), 'runtime, stylesheet and adapter enqueued when enabled');
$assert($e['sc-lab-graph-studio-shared-network-sc019'][1] === array('sc-shared-research-graph-runtime'), 'adapter depends only on the runtime');
$assert(strpos(json_encode($GLOBALS['inline']), 'SCLabSharedNetworkSC019Enabled=true') !== false, 'adapter switched on only by the loader');
// Off the Lab page nothing is served.
$GLOBALS['post'] = null; $_SERVER['REQUEST_URI'] = '/library/';
$run();
$assert($GLOBALS['enqueued'] === array(), 'other pages are untouched');
echo "PASS SC-019 shared network loader: default off, lock-verified, Lab page only\n";

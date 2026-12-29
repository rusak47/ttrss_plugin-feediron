<?php
// Integration check: load FeedIron with stubs, exercise hook_sanitize.
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);

define('PLUGIN_DIR', '/var/www/html/tt-rss/plugins.local/feediron');
chdir(PLUGIN_DIR);

class Plugin {}
interface IHandler {}

class StubHost {
    const HOOK_PREFS_TABS = 'hook_prefs_tabs';
    const HOOK_ARTICLE_FILTER = 'hook_article_filter';
    const HOOK_SANITIZE = 'hook_sanitize';
    public $conf;
    function get($plugin, $name) { return $this->conf; }
    function add_hook($type, $sender, $priority = 50) {}
}

$json = '{"ss.lv":{"type":"xpath","keep_css_classes":true,"xpath":["a"]},"other.com":{"type":"xpath","xpath":["b"]}}';

require PLUGIN_DIR . '/init.php';

$h = new StubHost;
$h->conf = $json;
$fr = new Feediron;
$fr->init($h);

$doc = new DOMDocument();
$allowed = ['div', 'a'];
$disallowed = ['id', 'style', 'class', 'width', 'height', 'allow', 'srcdoc'];

// Case 1: ss.lv (keep_css_classes true) -> class removed from disallowed
$r = $fr->hook_sanitize($doc, 'https://www.ss.lv/msg/x', $allowed, $disallowed, 1);
assert(!in_array('class', $r[2]), 'ss.lv should drop class from disallowed');
echo "PASS ss_lv_keeps_css_classes\n";

// Case 2: other.com (no keep_css_classes) -> class stays disallowed
$r = $fr->hook_sanitize($doc, 'https://other.com/x', $allowed, $disallowed, 2);
assert(in_array('class', $r[2]), 'other.com should keep class disallowed');
echo "PASS other_domain_strips_classes\n";

// Case 3: return shape is [doc, allowed, disallowed]
assert(is_array($r) && count($r) === 3 && $r[0] instanceof DOMDocument, 'return shape');
assert($r[1] === $allowed, 'allowed list preserved');
echo "PASS return_shape\n";

echo "ALL_OK\n";

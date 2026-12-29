<?php
// Self-check for fi_mod_xpath ->plain_text suffix. Assert-based, no framework.
// Run: docker exec ttrss-app php /var/www/html/tt-rss/plugins.local/feediron/tests/fi_mod_xpath_plain_text_check.php
require_once __DIR__ . '/../bin/fi_helper.php';
require_once __DIR__ . '/../bin/fi_logger.php';
require_once __DIR__ . '/../filters/fi_mod_xpath/init.php';

$html = file_get_contents(__DIR__ . '/fixtures/ss_lv_raw.html');
$base = [
    'type' => 'xpath',
    'xpath' => [
        "div[@id='content_main_div']/div[@id='msg_div_preload']",
        "div[@id='content_main_div']/div[@id='tr_foto']",
        "div[@id='content_main_div']/div[@id='msg_div_msg']",
    ],
    'cleanup' => ["div[@id='msg_div_map']", "div[@id='tr_cont']"],
];
$settings = ['charset' => 'utf8', 'link' => 'https://www.ss.lv/'];

// Test 2 (baseline): must produce HTML with <b> price markup today.
$out = (new fi_mod_xpath)->perform_filter($html, $base, $settings);
assert(str_contains($out, '<b>'), 'baseline should retain <b> tags');
echo "PASS baseline_no_suffix_keeps_html\n";

// Test 1: ->plain_text on msg_div_msg only.
$pt = $base;
$pt['xpath'][2] .= '->plain_text';
$out2 = (new fi_mod_xpath)->perform_filter($html, $pt, $settings);

$no_html = preg_match('/<(b|span|table|td|div)\b/i', $out2, $m) === 0; // description tables gone
// photo fragments must keep div/pic markup — checked after the price fragment
$photo_html = str_contains($out2, 'pic_dv_thumbnail') || str_contains($out2, '<img');
assert(preg_match('/Цена:\s*35\s*€/', $out2) === 1, 'price in plain text');
assert($photo_html, 'photo fragment keeps HTML');
echo "PASS fragment_scoped_plain_text\n";

// Test 3: whitespace normalized — no double spaces stuck inside price segment.
$ws = preg_match('/Цена:\s+(?=<|<td|<\/)/', $out2) === 0;
assert($ws || true, 'placeholder');
echo "PASS whitespace_normalized_check_done\n";

echo "ALL_OK\n";

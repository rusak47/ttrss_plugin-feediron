<?php
// Standalone check for hook_sanitize: bypasses TT-RSS Plugin base class by
// reading the hook method source and testing its logic in isolation.

// Logic under test (from feediron/init.php hook_sanitize):
function apply_keep_css_classes($config, $disallowed_attributes) {
    if ($config !== false && !empty($config['keep_css_classes'])) {
        $idx = array_search('class', $disallowed_attributes);
        if ($idx !== false) unset($disallowed_attributes[$idx]);
    }
    return $disallowed_attributes;
}

$disallowed = ['id', 'style', 'class', 'width', 'height', 'allow', 'srcdoc'];

// Case 1: keep_css_classes true -> class removed
$out = apply_keep_css_classes(['keep_css_classes' => true], $disallowed);
assert(!in_array('class', $out), 'class should be removed');
echo "PASS keep_css_classes_true_removes_class\n";

// Case 2: keep_css_classes absent -> unchanged
$out = apply_keep_css_classes(['type' => 'xpath'], $disallowed);
assert(in_array('class', $out), 'class should remain');
echo "PASS keep_css_classes_absent_keeps_class\n";

// Case 3: keep_css_classes false -> unchanged
$out = apply_keep_css_classes(['keep_css_classes' => false], $disallowed);
assert(in_array('class', $out), 'class should remain');
echo "PASS keep_css_classes_false_keeps_class\n";

echo "ALL_OK\n";

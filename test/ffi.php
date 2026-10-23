<?php

$exports = require __DIR__ . '/../src/Yoga/JSON.php';
$undefined = $exports['_undefined'];
$stringify = $exports['_unsafeStringify'];
$prettyStringify = $exports['_unsafePrettyStringify'];

$cases = [
    [$undefined, null],
    [[$undefined, null, false, 0, ''], [null, null, false, 0, '']],
    [(object) ['absent' => $undefined, 'present' => null], (object) ['present' => null]],
    [
        (object) ['items' => [$undefined, (object) ['absent' => $undefined, 'value' => 'é']]],
        (object) ['items' => [null, (object) ['value' => 'é']]],
    ],
    [gmp_init('18446744073709551615'), '18446744073709551615'],
];

foreach ($cases as [$input, $expected]) {
    foreach ([$stringify($input), $prettyStringify(2, $input)] as $json) {
        $actual = json_decode($json, false, 512, JSON_THROW_ON_ERROR);
        if ($actual != $expected || get_debug_type($actual) !== get_debug_type($expected)) {
            throw new RuntimeException('Foreign JSON normalization mismatch: ' . $json);
        }
    }
}

$original = (object) ['absent' => $undefined, 'value' => 'unchanged'];
$stringify($original);
if ($original->absent !== $undefined || $original->value !== 'unchanged') {
    throw new RuntimeException('JSON normalization mutated its input.');
}

echo "11 JSON FFI checks passed\n";

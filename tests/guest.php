<?php
if (PHP_SAPI !== 'cli') {
    exit;
}
require_once __DIR__ . '/../models/Guest.php';

if (assessSkills([]) !== null || assessSkills(['1', '2', '0', '2', '9']) !== null
    || assessSkills(['1', '2', '0', '2', ['1']]) !== null) {
    throw new RuntimeException('Invalid or incomplete quiz accepted.');
}

$responses = ['1', '2', '1', '0', '0'];
if (assessSkills($responses)['difficulty'] !== 'Easy') {
    throw new RuntimeException('Expected Easy for two correct answers.');
}
$responses[2] = '0';
if (assessSkills($responses)['difficulty'] !== 'Medium') {
    throw new RuntimeException('Expected Medium for three correct answers.');
}
$result = assessSkills(['1', '2', '0', '2', '1']);
if ($result['score'] !== 5 || $result['difficulty'] !== 'Hard') {
    throw new RuntimeException('Expected Hard for a perfect score.');
}
echo "Guest assessment checks passed.\n";

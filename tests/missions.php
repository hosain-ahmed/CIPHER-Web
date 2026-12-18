<?php
// Run against disposable seed data only.
if (PHP_SAPI !== 'cli') {
    exit;
}
require_once __DIR__ . '/../models/Mission.php';

$model = new Mission(db());
$missions = $model->getAllMissions();
if (array_column($missions, 'code') !== ['C-101', 'L-302', 'L-305']
    || $model->getSolvedCodes(2) !== ['C-101'] || $model->getSolvedCodes(1)) {
    throw new RuntimeException('Unexpected directory or solve status.');
}
foreach ($missions as $row) {
    $details = $model->getMissionByCode($row['code']);
    if (!$details || $details['code'] !== $row['code'] || isset($details['answer']) || isset($row['answer'])) {
        throw new RuntimeException('Wrong mission or exposed answer.');
    }
}
db()->beginTransaction();
try {
    db()->exec('UPDATE missions SET archived_at = NOW() WHERE id = 1');
    if ($model->getMissionByCode('C-101') || $model->getSolvedCodes(2) || count($model->getAllMissions()) !== 2) {
        throw new RuntimeException('Archived mission still visible.');
    }
} finally {
    db()->rollBack();
}
echo "Mission checks passed.\n";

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
    $mission = $model->getMissionByCode('C-101');
    $mission['code'] = 'TEST-1';
    if (!$model->createMission($mission, 'first') || $model->createMission($mission, 'second')) {
        throw new RuntimeException('Create or duplicate handling failed.');
    }
    $mission['title'] = 'Updated';
    if (!$model->updateMission($mission, '') || $model->getMissionByCode('TEST-1')['title'] !== 'Updated') {
        throw new RuntimeException('Mission update failed.');
    }
    if (!$model->archiveMission('TEST-1') || $model->archiveMission('TEST-1') || !$model->archiveMission('C-101')) {
        throw new RuntimeException('Archive failed.');
    }
    if ($model->getMissionByCode('C-101') || $model->getSolvedCodes(2) || count($model->getAllMissions()) !== 2) {
        throw new RuntimeException('Archived mission still visible.');
    }
} finally {
    db()->rollBack();
}
echo "Mission checks passed.\n";

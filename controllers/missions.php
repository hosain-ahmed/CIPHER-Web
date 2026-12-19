<?php
require_once __DIR__ . '/../models/Mission.php';

$user = currentUser();
$missionModel = new Mission(db());
$missions = $missionModel->getAllMissions();
$solvedCodes = [];
if ($user) {
    $solvedCodes = $missionModel->getSolvedCodes($user['id']);
}
$categories = [];
foreach ($missions as $mission) {
    if (!in_array($mission['category'], $categories, true)) {
        $categories[] = $mission['category'];
    }
}
sort($categories);
$title = 'Missions';
require __DIR__ . '/../views/missions/missions.php';

<?php
require_once __DIR__ . '/../models/Mission.php';

$user = currentUser();
$missionModel = new Mission(db());
$mission = false;
$solved = false;
$title = 'Mission not found';
if (isset($_GET['id']) && is_string($_GET['id']) && trim($_GET['id']) !== '') {
    $mission = $missionModel->getMissionByCode(trim($_GET['id']));
}
if (!$mission) {
    http_response_code(404);
} else {
    $title = $mission['code'];
    if (isAgent($user)) {
        $solved = in_array($mission['code'], $missionModel->getSolvedCodes($user['id']), true);
    }
}
require __DIR__ . '/../views/missions/mission.php';

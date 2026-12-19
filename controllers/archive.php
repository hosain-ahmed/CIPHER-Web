<?php
require_once __DIR__ . '/../models/Mission.php';

requireAdmin();
requirePost();
$code = trim((string) filter_input(INPUT_POST, 'code'));
$missionModel = new Mission(db());
if ($code === '' || !$missionModel->archiveMission($code)) {
    http_response_code(404);
    exit('Mission not found or already archived.');
}
header('Location: missions.php', true, 303);
exit;

<?php
require_once __DIR__ . '/../models/Mission.php';

$user = currentUser();
$missionModel = new Mission(db());
$missions = $missionModel->featuredMissions();
$title = 'Challenge Platform';
$stylesheet = 'index';
require __DIR__ . '/../views/home.php';

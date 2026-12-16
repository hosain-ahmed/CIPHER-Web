<?php
require_once __DIR__ . '/../models/Mission.php';

$user = currentUser();
$missions = featuredMissions();
$title = 'Challenge Platform';
$stylesheet = 'index';
require __DIR__ . '/../views/home.php';

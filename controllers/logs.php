<?php
require_once __DIR__ . '/../models/ActivityLog.php';

$user = requireUser();
$logs = getUserLogs($user['id']);
$events = array_unique(array_column($logs, 'event'));
$title = 'Activity Log';
require __DIR__ . '/../views/admin/logs.php';

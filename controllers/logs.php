<?php
require_once __DIR__ . '/../models/ActivityLog.php';

$user = requireUser();
if ($user['role'] === 'admin') {
    header('Location: dashboard.php#activity');
    exit;
}
$logs = getUserLogs($user['id']);
$events = array_unique(array_column($logs, 'event'));
$title = 'Activity Log';
require __DIR__ . '/../views/admin/logs.php';

<?php
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/ActivityLog.php';

$user = requireAdmin();
$totals = getDashboardTotals();
$activity = getRecentActivity();
$topAgents = array_slice(getLeaderboard(), 0, 3);
$title = 'Dashboard';
require __DIR__ . '/../views/admin/dashboard.php';

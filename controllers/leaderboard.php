<?php
require_once __DIR__ . '/../models/Admin.php';

$user = currentUser();
$agents = getLeaderboard();
$agentCount = count($agents);
$minimumXp = 0;
if ($agentCount > 0) {
    $minimumXp = $agents[$agentCount - 1]['xp'];
}
$title = 'Leaderboard';
require __DIR__ . '/../views/admin/leaderboard.php';

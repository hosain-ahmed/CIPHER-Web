<?php
// Run against the fresh demo seed.
if (PHP_SAPI !== 'cli') {
    exit;
}
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/ActivityLog.php';

$agents = getLeaderboard();
if (array_column($agents, 'codename') !== ['0xK3Y_N0D3', 'admin', 'shadow_byte']
    || array_column($agents, 'agent_rank') !== [1, 2, 2]
    || array_column($agents, 'solves') !== [1, 0, 0]
    || array_column($agents, 'xp') !== [50, 0, 0]) {
    throw new RuntimeException('Unexpected leaderboard order, ranks or progress.');
}

$logs = getUserLogs(2);
if (count($logs) !== 1 || $logs[0]['event'] !== 'Mission Solved'
    || $logs[0]['xp'] !== 50 || $logs[0]['coins'] !== 15 || getUserLogs(1)) {
    throw new RuntimeException('Unexpected personal activity.');
}
echo "Report checks passed.\n";

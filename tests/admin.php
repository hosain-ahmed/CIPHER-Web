<?php
// Run only against a disposable demo database.
if (PHP_SAPI !== 'cli') {
    exit;
}
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/ActivityLog.php';
require_once __DIR__ . '/../models/User.php';

db()->beginTransaction();
try {
    $agents = getAgents();
    $activity = getRecentActivity();
    if (count($agents) !== 3 || isset($agents[0]['password_hash'])
        || count($activity) !== 1 || $activity[0]['codename'] !== '0xK3Y_N0D3') {
        throw new RuntimeException('Unexpected demo agents or recent activity.');
    }
    db()->exec('UPDATE mission_solves SET solved_at = CURRENT_DATE - INTERVAL 1 DAY WHERE user_id = 2');
    db()->exec('INSERT INTO mission_solves (user_id, mission_id, xp_earned, coins_earned) VALUES (1, 2, 150, 45)');
    db()->exec('UPDATE missions SET archived_at = NOW() WHERE id = 1');
    $totals = getDashboardTotals();
    if ($totals['accounts'] !== 3 || $totals['agents'] !== 2 || $totals['locked'] !== 1
        || $totals['missions'] !== 2 || $totals['solved_today'] !== 0) {
        throw new RuntimeException('Unexpected dashboard totals.');
    }
    if (updateAgentStatus(1, 'locked') || updateAgentStatus(999, 'locked')
        || !updateAgentStatus(2, 'locked') || activeUserById(2)
        || deleteLockedAgent(2)
        || updateAgentStatus(2, 'locked') || !updateAgentStatus(2, 'active') || !activeUserById(2)) {
        throw new RuntimeException('Unexpected account status change.');
    }
    if (deleteLockedAgent(1) || demoteAdmin(1, 1) || demoteAdmin(1, 3)
        || !deleteLockedAgent(3) || deleteLockedAgent(3) || count(getAgents()) !== 2) {
        throw new RuntimeException('Unexpected deletion or role change.');
    }
    db()->exec("INSERT INTO users (codename, full_name, email, password_hash, role)
                VALUES ('other_admin', 'Test', 'other@example.test', 'unused', 'admin')");
    $otherId = (int) db()->lastInsertId();
    if (demoteAdmin($otherId, 1) || demoteAdmin($otherId, $otherId) || demoteAdmin(2, $otherId)
        || !demoteAdmin(1, $otherId) || activeUserById($otherId)['role'] !== 'user'
        || deleteLockedAgent($otherId)) {
        throw new RuntimeException('Unexpected administrator permissions.');
    }
} finally {
    db()->rollBack();
}
echo "Admin checks passed.\n";

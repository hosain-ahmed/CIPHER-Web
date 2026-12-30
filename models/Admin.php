<?php
require_once __DIR__ . '/../config/database.php';

function getDashboardTotals(): array
{
    return db()->query("SELECT
        (SELECT COUNT(*) FROM users) AS accounts,
        (SELECT COUNT(*) FROM users WHERE role = 'user') AS agents,
        (SELECT COUNT(*) FROM users WHERE role = 'user' AND status = 'locked') AS locked,
        (SELECT COUNT(*) FROM missions WHERE archived_at IS NULL) AS missions,
        (SELECT COUNT(*) FROM mission_solves s JOIN users u ON u.id = s.user_id
         WHERE u.role = 'user' AND s.solved_at >= CURRENT_DATE
         AND s.solved_at < CURRENT_DATE + INTERVAL 1 DAY) AS solved_today")->fetch();
}

function getAgents(): array
{
    return db()->query('SELECT id, codename, email, role, status,
                        EXISTS (SELECT 1 FROM mission_solves WHERE user_id = users.id)
                        OR EXISTS (SELECT 1 FROM activity_logs WHERE user_id = users.id) AS has_history
                        FROM users ORDER BY codename')->fetchAll();
}

function deleteLockedAgent(int $agentId): bool
{
    $query = db()->prepare("DELETE FROM users WHERE id = ? AND role = 'user' AND status = 'locked'
                            AND NOT EXISTS (SELECT 1 FROM mission_solves WHERE user_id = users.id)
                            AND NOT EXISTS (SELECT 1 FROM activity_logs WHERE user_id = users.id)");
    $query->execute([$agentId]);
    return $query->rowCount() === 1;
}

function demoteAdmin(int $adminId, int $targetId): bool
{
    // Recheck the acting admin in the same write. ID 1 is the built-in admin in seed.sql.
    $query = db()->prepare("UPDATE users target JOIN users actor ON actor.id = ?
                            SET target.role = 'user'
                            WHERE actor.role = 'admin' AND actor.status = 'active'
                            AND target.id = ? AND target.role = 'admin'
                            AND target.id <> actor.id AND target.id <> 1");
    $query->execute([$adminId, $targetId]);
    return $query->rowCount() === 1;
}

function updateAgentStatus(int $agentId, string $status): bool
{
    $query = db()->prepare("UPDATE users SET status = ? WHERE id = ? AND role = 'user' AND status <> ?");
    $query->execute([$status, $agentId, $status]);
    return $query->rowCount() === 1;
}

function getLeaderboard(): array
{
    // Only XP determines rank. Codename orders agents within a tie.
    return db()->query("SELECT u.codename, u.xp, COUNT(m.id) AS solves,
                               RANK() OVER (ORDER BY u.xp DESC) AS agent_rank
                        FROM users u
                        LEFT JOIN mission_solves s ON s.user_id = u.id
                        LEFT JOIN missions m ON m.id = s.mission_id AND m.archived_at IS NULL
                        WHERE u.role = 'user'
                        GROUP BY u.id, u.codename, u.xp
                        ORDER BY u.xp DESC, u.codename")->fetchAll();
}

function getTier(int $xp): string
{
    if ($xp >= 2400) {
        return 'Master';
    }
    if ($xp >= 1800) {
        return 'Specialist';
    }
    if ($xp >= 400) {
        return 'Candidate';
    }
    if ($xp >= 300) {
        return 'Pupil';
    }
    return 'Newbie';
}

<?php
require_once __DIR__ . '/../config/database.php';

function getDashboardTotals(): array
{
    return db()->query('SELECT
        (SELECT COUNT(*) FROM users) AS accounts,
        (SELECT COUNT(*) FROM missions WHERE archived_at IS NULL) AS missions,
        (SELECT COUNT(*) FROM mission_solves
         WHERE solved_at >= CURRENT_DATE AND solved_at < CURRENT_DATE + INTERVAL 1 DAY) AS solved_today')->fetch();
}

function getAgents(): array
{
    return db()->query('SELECT id, codename, email, role, status FROM users ORDER BY codename')->fetchAll();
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
    return db()->query('SELECT u.codename, u.xp, COUNT(m.id) AS solves,
                               RANK() OVER (ORDER BY u.xp DESC) AS agent_rank
                        FROM users u
                        LEFT JOIN mission_solves s ON s.user_id = u.id
                        LEFT JOIN missions m ON m.id = s.mission_id AND m.archived_at IS NULL
                        GROUP BY u.id, u.codename, u.xp
                        ORDER BY u.xp DESC, u.codename')->fetchAll();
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

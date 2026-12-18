<?php
require_once __DIR__ . '/../config/database.php';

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

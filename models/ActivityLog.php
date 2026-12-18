<?php
require_once __DIR__ . '/../config/database.php';

function getUserLogs(int $userId): array
{
    $query = db()->prepare('SELECT event, details, xp, coins, created_at
                            FROM activity_logs WHERE user_id = ?
                            ORDER BY created_at DESC, id DESC');
    $query->execute([$userId]);
    return $query->fetchAll();
}

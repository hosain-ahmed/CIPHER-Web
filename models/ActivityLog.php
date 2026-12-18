<?php
require_once __DIR__ . '/../config/database.php';

function getRecentActivity(): array
{
    return db()->query('SELECT u.codename, l.event, l.details, l.created_at
                        FROM activity_logs l JOIN users u ON u.id = l.user_id
                        ORDER BY l.created_at DESC, l.id DESC LIMIT 5')->fetchAll();
}

function getUserLogs(int $userId): array
{
    $query = db()->prepare('SELECT event, details, xp, coins, created_at
                            FROM activity_logs WHERE user_id = ?
                            ORDER BY created_at DESC, id DESC');
    $query->execute([$userId]);
    return $query->fetchAll();
}

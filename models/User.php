<?php
require_once __DIR__ . '/../config/database.php';

function activeUserById(int $id): ?array
{
    $query = db()->prepare("SELECT id, codename, full_name, email, role, xp, coins
                             FROM users WHERE id = ? AND status = 'active'");
    $query->execute([$id]);
    return $query->fetch() ?: null;
}

<?php
require_once __DIR__ . '/../config/database.php';

function featuredMissions(): array
{
    return db()->query('SELECT code, title, category, difficulty, xp, coins
                        FROM missions WHERE archived_at IS NULL ORDER BY id LIMIT 4')->fetchAll();
}

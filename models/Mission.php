<?php
require_once __DIR__ . '/../config/database.php';

class Mission
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function featuredMissions(): array
    {
        $sql = 'SELECT code, title, category, difficulty, xp, coins
                FROM missions WHERE archived_at IS NULL ORDER BY id LIMIT 4';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getAllMissions(): array
    {
        $sql = 'SELECT code, title, subtitle, category, difficulty, xp, coins
                FROM missions WHERE archived_at IS NULL ORDER BY id';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getMissionByCode(string $code)
    {
        $sql = 'SELECT code, title, subtitle, category, difficulty, description, payload, hint, xp, coins
                FROM missions WHERE code = ? AND archived_at IS NULL';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$code]);
        return $stmt->fetch();
    }

    public function getSolvedCodes(int $userId): array
    {
        $sql = 'SELECT m.code FROM mission_solves s JOIN missions m ON m.id = s.mission_id
                WHERE s.user_id = ? AND m.archived_at IS NULL';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}

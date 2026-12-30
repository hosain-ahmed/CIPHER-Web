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

    public function createMission(array $mission, string $answer): bool
    {
        $sql = 'INSERT INTO missions (code, title, subtitle, category, difficulty, description,
                                      payload, hint, xp, coins, answer)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        try {
            $stmt->execute([$mission['code'], $mission['title'], $mission['subtitle'], $mission['category'],
                            $mission['difficulty'], $mission['description'], $mission['payload'], $mission['hint'],
                            $mission['xp'], $mission['coins'], $answer]);
            return true;
        } catch (PDOException $error) {
            if ($error->errorInfo[1] === 1062) {
                return false;
            }
            throw $error;
        }
    }

    public function updateMission(array $mission, string $answer): bool
    {
        // A blank replacement keeps the stored answer without sending it to the editor.
        $sql = "UPDATE missions SET title = ?, subtitle = ?, category = ?, difficulty = ?,
                description = ?, payload = ?, hint = ?, xp = ?, coins = ?,
                answer = CASE WHEN ? = '' THEN answer ELSE ? END
                WHERE code = ? AND archived_at IS NULL";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$mission['title'], $mission['subtitle'], $mission['category'], $mission['difficulty'],
                        $mission['description'], $mission['payload'], $mission['hint'], $mission['xp'],
                        $mission['coins'], $answer, $answer, $mission['code']]);
        // MySQL also reports zero changed rows when the submitted values are unchanged.
        return $stmt->rowCount() === 1 || $this->getMissionByCode($mission['code']) !== false;
    }

    public function archiveMission(string $code): bool
    {
        $stmt = $this->pdo->prepare('UPDATE missions SET archived_at = NOW() WHERE code = ? AND archived_at IS NULL');
        $stmt->execute([$code]);
        return $stmt->rowCount() === 1;
    }

    public function submitAnswer(int $userId, string $code, string $answer): array
    {
        $this->pdo->beginTransaction();
        try {
            // A second request for this account waits until the first one finishes.
            $stmt = $this->pdo->prepare("SELECT role FROM users WHERE id = ? AND status = 'active' FOR UPDATE");
            $stmt->execute([$userId]);
            $role = $stmt->fetchColumn();
            if ($role === false) {
                $this->pdo->rollBack();
                return ['status' => 'unauthorized', 'message' => 'Sign in required.'];
            }
            if ($role !== 'user') {
                $this->pdo->rollBack();
                return ['status' => 'forbidden', 'message' => 'Only agents can submit mission answers.'];
            }

            $stmt = $this->pdo->prepare('SELECT id, title, answer, xp, coins FROM missions
                                         WHERE code = ? AND archived_at IS NULL FOR UPDATE');
            $stmt->execute([$code]);
            $mission = $stmt->fetch();
            if (!$mission) {
                $this->pdo->rollBack();
                return ['status' => 'missing', 'message' => 'Mission no longer available.'];
            }

            $stmt = $this->pdo->prepare('SELECT user_id FROM mission_solves WHERE user_id = ? AND mission_id = ?');
            $stmt->execute([$userId, $mission['id']]);
            if ($stmt->fetch()) {
                $this->pdo->rollBack();
                return ['status' => 'duplicate', 'message' => 'Already solved. No additional rewards.'];
            }

            $xp = 0;
            $coins = 0;
            if ($answer === $mission['answer']) {
                $xp = $mission['xp'];
                $coins = $mission['coins'];
                $stmt = $this->pdo->prepare('INSERT INTO mission_solves (user_id, mission_id, xp_earned, coins_earned)
                                             VALUES (?, ?, ?, ?)');
                $stmt->execute([$userId, $mission['id'], $xp, $coins]);

                $stmt = $this->pdo->prepare('UPDATE users SET xp = xp + ?, coins = coins + ? WHERE id = ?');
                $stmt->execute([$xp, $coins, $userId]);
                $event = 'Mission Solved';
                $result = ['status' => 'solved', 'message' => "Correct! +$xp XP and +$coins coins.",
                           'xp' => $xp, 'coins' => $coins];
            } else {
                $event = 'Mission Failed';
                $result = ['status' => 'incorrect', 'message' => 'Incorrect answer. Try again.'];
            }

            $stmt = $this->pdo->prepare('INSERT INTO activity_logs (user_id, event, details, xp, coins)
                                         VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$userId, $event, $mission['title'], $xp, $coins]);
            $this->pdo->commit();
            return $result;
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }
}

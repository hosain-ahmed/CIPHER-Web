<?php
require_once __DIR__ . '/../config/database.php';

function activeUserById(int $id): ?array
{
    $query = db()->prepare("SELECT id, codename, full_name, email, role, xp, coins, created_at
                             FROM users WHERE id = ? AND status = 'active'");
    $query->execute([$id]);
    $user = $query->fetch();
    if (!$user) {
        return null;
    }
    return $user;
}

function registerUser(string $codename, string $name, string $email, string $password): bool
{
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $query = db()->prepare('INSERT INTO users (codename, full_name, email, password_hash)
                            VALUES (?, ?, ?, ?)');
    try {
        $query->execute([$codename, $name, $email, $hash]);
        return true;
    } catch (PDOException $error) {
        // MySQL checks both unique fields even if two people register at once.
        if ($error->errorInfo[1] === 1062) {
            return false;
        }
        throw $error;
    }
}

function checkLogin(string $codename, string $password): ?int
{
    $query = db()->prepare("SELECT id, password_hash FROM users
                            WHERE codename = ? AND status = 'active'");
    $query->execute([$codename]);
    $user = $query->fetch();
    if (!$user || !password_verify($password, $user['password_hash'])) {
        return null;
    }
    return $user['id'];
}

function updateProfile(int $id, string $name, string $email): bool
{
    $query = db()->prepare("UPDATE users SET full_name = ?, email = ?
                            WHERE id = ? AND status = 'active'");
    try {
        $query->execute([$name, $email, $id]);
        return true;
    } catch (PDOException $error) {
        if ($error->errorInfo[1] === 1062) {
            return false;
        }
        throw $error;
    }
}

function changePassword(int $userId, string $currentPassword, string $newPassword): bool
{
    $query = db()->prepare("SELECT password_hash FROM users WHERE id = ? AND status = 'active'");
    $query->execute([$userId]);
    $currentHash = $query->fetchColumn();
    if (!$currentHash || !password_verify($currentPassword, $currentHash)) {
        return false;
    }

    // Only update if the password has not changed since verification.
    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
    $query = db()->prepare("UPDATE users SET password_hash = ?
                            WHERE id = ? AND status = 'active' AND password_hash = ?");
    $query->execute([$newHash, $userId, $currentHash]);
    return $query->rowCount() === 1;
}

function deleteOwnAccount(int $userId, string $password): bool
{
    if ($password === '' || strlen($password) > 72 || str_contains($password, "\0")) {
        return false;
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        // Lock the account before removing its dependent rows so a solve cannot race deletion.
        $query = $pdo->prepare("SELECT password_hash FROM users
                                WHERE id = ? AND role = 'user' AND status = 'active' FOR UPDATE");
        $query->execute([$userId]);
        $hash = $query->fetchColumn();
        if (!$hash || !password_verify($password, $hash)) {
            $pdo->rollBack();
            return false;
        }

        $pdo->prepare('DELETE FROM activity_logs WHERE user_id = ?')->execute([$userId]);
        $pdo->prepare('DELETE FROM mission_solves WHERE user_id = ?')->execute([$userId]);
        $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$userId]);
        $pdo->commit();
        return true;
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}

function adminProfileStats(): array
{
    return db()->query("SELECT
        (SELECT COUNT(*) FROM users WHERE role = 'user') AS agents,
        (SELECT COUNT(*) FROM users WHERE role = 'user' AND status = 'locked') AS locked,
        (SELECT COUNT(*) FROM missions WHERE archived_at IS NULL) AS missions")->fetch();
}

function profileStats(int $id, int $xp): array
{
    $query = db()->prepare("SELECT
        (SELECT COUNT(*) + 1 FROM users WHERE role = 'user' AND xp > ?) AS agent_rank,
        (SELECT COUNT(*) FROM missions WHERE archived_at IS NULL) AS total,
        (SELECT COUNT(*) FROM mission_solves s JOIN missions m ON m.id = s.mission_id
         WHERE s.user_id = ? AND m.archived_at IS NULL) AS solved");
    $query->execute([$xp, $id]);
    return $query->fetch();
}

function recentSolves(int $id): array
{
    $query = db()->prepare('SELECT m.code, m.title, m.category, s.xp_earned
                            FROM mission_solves s JOIN missions m ON m.id = s.mission_id
                            WHERE s.user_id = ? AND m.archived_at IS NULL
                            ORDER BY s.solved_at DESC, s.mission_id DESC LIMIT 3');
    $query->execute([$id]);
    return $query->fetchAll();
}

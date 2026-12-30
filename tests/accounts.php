<?php
if (PHP_SAPI !== 'cli') {
    exit;
}
require_once __DIR__ . '/../models/User.php';

function expectResult(bool $result, string $message): void
{
    if (!$result) {
        throw new RuntimeException($message);
    }
}

$code = 'Test' . bin2hex(random_bytes(4));
$email = $code . '@example.test';
db()->beginTransaction();
try {
    expectResult(registerUser($code, 'Test User', $email, 'TestPass1'), 'Registration failed');
    expectResult(!registerUser(strtolower($code), 'Other', 'other@example.test', 'TestPass2'), 'Duplicate codename');
    expectResult(!registerUser('OtherAgent', 'Other', $email, 'TestPass2'), 'Duplicate email');
    expectResult(checkLogin($code, 'Incorrect') === null, 'Wrong password accepted');
    $id = checkLogin(strtolower($code), 'TestPass1');
    expectResult($id !== null, 'Valid login rejected');
    expectResult(!changePassword($id, 'Incorrect', 'TestPass2'), 'Wrong current password accepted');
    expectResult(changePassword($id, 'TestPass1', 'TestPass2'), 'Password change failed');
    expectResult(checkLogin($code, 'TestPass1') === null, 'Old password still accepted');
    expectResult(checkLogin($code, 'TestPass2') === $id, 'New password rejected');
    $user = activeUserById($id);
    expectResult($user['role'] === 'user' && $user['xp'] === 0 && $user['coins'] === 100, 'Invalid defaults');
    expectResult(updateProfile($id, 'Edited Name', $email), 'Profile update failed');
    expectResult(activeUserById($id)['full_name'] === 'Edited Name', 'Profile change missing');
    expectResult(profileStats($id, 0)['solved'] === 0, 'New account has solves');
    expectResult(recentSolves($id) === [], 'New account has history');
    $rank = profileStats($id, 0)['agent_rank'];
    db()->exec("UPDATE users SET xp = 100 WHERE role = 'admin'");
    expectResult(profileStats($id, 0)['agent_rank'] === $rank, 'Admin XP changed agent rank');
    $lockedCount = adminProfileStats()['locked'];
    $lock = db()->prepare("UPDATE users SET status = 'locked' WHERE id = ?");
    $lock->execute([$id]);
    expectResult(adminProfileStats()['locked'] === $lockedCount + 1, 'Missing locked agent');
    expectResult(checkLogin($code, 'TestPass2') === null, 'Locked account accepted');
    expectResult(!changePassword($id, 'TestPass2', 'TestPass3'), 'Locked account changed password');
} finally {
    db()->rollBack();
}

// Deletion commits its own transaction. Use connection-local copies for this check.
db()->exec('CREATE TEMPORARY TABLE users AS SELECT * FROM users WHERE 1 = 0');
db()->exec('CREATE TEMPORARY TABLE mission_solves (user_id INT)');
db()->exec('CREATE TEMPORARY TABLE activity_logs (user_id INT)');
$insert = db()->prepare("INSERT INTO users (id, codename, full_name, email, password_hash, role, status)
                         VALUES (?, ?, 'Test', ?, ?, ?, 'active')");
$hash = password_hash('TestPass1', PASSWORD_DEFAULT);
$insert->execute([1, 'Admin', 'admin@example.test', $hash, 'admin']);
$insert->execute([2, 'Agent', 'agent@example.test', $hash, 'user']);
db()->exec('INSERT INTO mission_solves VALUES (1), (2)');
db()->exec('INSERT INTO activity_logs VALUES (1), (2)');
expectResult(!deleteOwnAccount(1, 'TestPass1'), 'Administrator deletion accepted');
expectResult(!deleteOwnAccount(2, 'wrong'), 'Deletion accepted a wrong password');
expectResult(deleteOwnAccount(2, 'TestPass1'), 'Self-deletion failed');
expectResult(activeUserById(2) === null && activeUserById(1) !== null, 'Wrong account deleted');
expectResult(db()->query('SELECT user_id FROM mission_solves')->fetchAll(PDO::FETCH_COLUMN) === [1], 'Wrong solves deleted');
expectResult(db()->query('SELECT user_id FROM activity_logs')->fetchAll(PDO::FETCH_COLUMN) === [1], 'Wrong logs deleted');
echo "Account checks passed.\n";

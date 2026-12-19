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
    $user = activeUserById($id);
    expectResult($user['role'] === 'user' && $user['xp'] === 0 && $user['coins'] === 100, 'Invalid defaults');
    expectResult(updateProfile($id, 'Edited Name', $email), 'Profile update failed');
    expectResult(activeUserById($id)['full_name'] === 'Edited Name', 'Profile change missing');
    expectResult(profileStats($id, 0)['solved'] === 0, 'New account has solves');
    expectResult(recentSolves($id) === [], 'New account has history');
    $lock = db()->prepare("UPDATE users SET status = 'locked' WHERE id = ?");
    $lock->execute([$id]);
    expectResult(checkLogin($code, 'TestPass1') === null, 'Locked account accepted');
} finally {
    db()->rollBack();
}
echo "Account checks passed.\n";

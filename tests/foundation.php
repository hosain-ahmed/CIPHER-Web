<?php
// Run from the command line after importing the demo data. No database writes.
if (PHP_SAPI !== 'cli') exit;
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../models/Mission.php';

function check(bool $ok, string $message): void
{
    if (!$ok) throw new RuntimeException($message);
}

check(currentUser() === null, 'Expected guest session');
check(!isAgent(currentUser()), 'Guest has agent permissions');
$token = csrfToken();
signIn(1);
check(requireAdmin()['codename'] === 'admin', 'Expected demo admin');
check(!isAgent(currentUser()), 'Admin has agent permissions');
check(csrfToken() !== $token, 'Sign-in must replace the guest token');
signIn(2);
check(requireUser()['role'] === 'user', 'Expected demo agent');
check(isAgent(currentUser()), 'Agent permissions missing');
signIn(3);
check(currentUser() === null && !isset($_SESSION['user_id']), 'Locked session was not cleared');
$missionModel = new Mission(db());
foreach ($missionModel->featuredMissions() as $mission) {
    check(!array_key_exists('answer', $mission), 'Answer exposed in featured missions');
}
echo "Foundation checks passed.\n";

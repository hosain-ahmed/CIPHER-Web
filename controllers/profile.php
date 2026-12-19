<?php
$user = currentUser();
if (!$user) {
    header('Location: login.php', true, 303);
    exit;
}

$name = $user['full_name'];
$email = $user['email'];
$error = '';
$saved = isset($_SESSION['profile_saved']);
unset($_SESSION['profile_saved']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $name = trim((string) filter_input(INPUT_POST, 'full_name'));
    $email = trim((string) filter_input(INPUT_POST, 'email'));

    if (!preg_match('/^.{1,100}$/u', $name)) {
        $error = 'Enter a full name of up to 100 characters.';
    } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (!updateProfile($user['id'], $name, $email)) {
        $error = 'That email is already in use.';
    } else {
        $_SESSION['profile_saved'] = true;
        header('Location: profile.php', true, 303);
        exit;
    }
}

$title = 'Agent Profile';
$stylesheet = 'profile';
$stats = profileStats($user['id'], $user['xp']);
$solves = recentSolves($user['id']);
require __DIR__ . '/../views/auth/profile.php';
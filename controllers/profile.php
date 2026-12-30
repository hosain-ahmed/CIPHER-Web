<?php
$user = currentUser();
if (!$user) {
    header('Location: login.php', true, 303);
    exit;
}

$name = $user['full_name'];
$email = $user['email'];
$isAdmin = $user['role'] === 'admin';
$error = '';
$deleteError = '';
$passwordError = '';
$passwordChanged = isset($_SESSION['password_changed']);
unset($_SESSION['password_changed']);
$saved = isset($_SESSION['profile_saved']);
unset($_SESSION['profile_saved']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    if (isset($_POST['delete_account'])) {
        if ($isAdmin) {
            http_response_code(403);
            exit('Administrator accounts cannot be deleted here.');
        }
        $password = filter_input(INPUT_POST, 'password');
        if ($_POST['delete_account'] !== 'yes' || filter_input(INPUT_POST, 'confirm_delete') !== 'yes') {
            $deleteError = 'Confirm that you want to permanently delete your account.';
        } elseif (!is_string($password) || !deleteOwnAccount($user['id'], $password)) {
            $deleteError = 'Could not delete your account. Check your current password.';
        } else {
            signOut();
            header('Location: login.php', true, 303);
            exit;
        }
    } elseif (isset($_POST['change_password'])) {
        $currentPassword = (string) filter_input(INPUT_POST, 'current_password');
        $newPassword = (string) filter_input(INPUT_POST, 'new_password');
        $confirmPassword = (string) filter_input(INPUT_POST, 'confirm_password');

        if ($currentPassword === '' || strlen($currentPassword) > 72 || str_contains($currentPassword, "\0")) {
            $passwordError = 'Enter your current password.';
        } elseif (strlen($newPassword) > 72 || str_contains($newPassword, "\0")) {
            $passwordError = 'Use a password of up to 72 bytes without null characters.';
        } elseif (!preg_match('/^.{8,}$/u', $newPassword) || !preg_match('/[0-9]/', $newPassword)) {
            $passwordError = 'Use at least 8 characters and one digit.';
        } elseif ($newPassword !== $confirmPassword) {
            $passwordError = 'New passwords do not match.';
        } elseif ($currentPassword === $newPassword) {
            $passwordError = 'Choose a different password.';
        } elseif (!changePassword($user['id'], $currentPassword, $newPassword)) {
            $passwordError = 'Could not change your password. Check your current password.';
        } else {
            signIn($user['id']);
            $_SESSION['password_changed'] = true;
            header('Location: profile.php#security', true, 303);
            exit;
        }
    } else {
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
}

$stylesheet = 'profile';
if ($isAdmin) {
    $title = 'Administrator Profile';
    $stats = adminProfileStats();
} else {
    $title = 'Agent Dashboard';
    $stats = profileStats($user['id'], $user['xp']);
    $solves = recentSolves($user['id']);
}
require __DIR__ . '/../views/auth/profile.php';

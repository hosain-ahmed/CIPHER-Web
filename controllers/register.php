<?php
if (currentUser()) {
    header('Location: index.php');
    exit;
}

$error = '';
$codename = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $codename = trim((string) filter_input(INPUT_POST, 'codename'));
    $name = trim((string) filter_input(INPUT_POST, 'full_name'));
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $password = (string) filter_input(INPUT_POST, 'password');
    $confirm = (string) filter_input(INPUT_POST, 'confirm_password');

    if (!preg_match('/^[a-zA-Z0-9_]{3,16}$/', $codename)) {
        $error = 'Use 3–16 letters, numbers or underscores for the codename.';
    } elseif (!preg_match('/^.{1,100}$/u', $name)) {
        $error = 'Enter a full name of up to 100 characters.';
    } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (!preg_match('/^.{8,}$/u', $password) || !preg_match('/[0-9]/', $password)) {
        $error = 'Use at least 8 characters and one digit.';
    } elseif (strlen($password) > 72 || str_contains($password, "\0")) {
        $error = 'Use a password of up to 72 bytes without null characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (!registerUser($codename, $name, $email, $password)) {
        $error = 'That codename or email is already in use.';
    } else {
        $_SESSION['registered'] = true;
        header('Location: login.php', true, 303);
        exit;
    }
}

require __DIR__ . '/../views/auth/register.php';

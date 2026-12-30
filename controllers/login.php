<?php
$user = currentUser();
$registered = isset($_SESSION['registered']);
unset($_SESSION['registered']);
$error = '';
$codename = '';

if (!$user && $_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $codename = trim((string) filter_input(INPUT_POST, 'codename'));
    $password = (string) filter_input(INPUT_POST, 'password');
    $userId = null;
    if (strlen($password) <= 72 && !str_contains($password, "\0")) {
        $userId = checkLogin($codename, $password);
    }
    if ($userId !== null) {
        signIn($userId);
        $user = currentUser();
    }
    if (!$user) {
        $error = 'Check your credentials or contact an administrator if your account is locked.';
    }
}

if ($user) {
    $destination = 'profile.php';
    if ($user['role'] === 'admin' && page('dashboard') === 'dashboard.php') {
        $destination = 'dashboard.php';
    }
    header('Location: ' . $destination, true, 303);
    exit;
}

require __DIR__ . '/../views/auth/login.php';

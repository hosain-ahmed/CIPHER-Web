<?php
if (currentUser()) {
    header('Location: index.php');
    exit;
}

$registered = isset($_SESSION['registered']);
unset($_SESSION['registered']);
$error = '';
$codename = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $codename = trim((string) filter_input(INPUT_POST, 'codename'));
    $password = (string) filter_input(INPUT_POST, 'password');
    $userId = null;
    if (strlen($password) <= 72 && !str_contains($password, "\0")) {
        $userId = checkLogin($codename, $password);
    }
    if ($userId !== null) {
        signIn($userId);
        header('Location: index.php', true, 303);
        exit;
    }
    $error = 'Check your credentials or contact an administrator if your account is locked.';
}

require __DIR__ . '/../views/auth/login.php';
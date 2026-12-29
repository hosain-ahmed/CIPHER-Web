<?php
require_once __DIR__ . '/../models/User.php';

session_name('cipher_session');
session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

// Call only after password_verify() and an active account check.
function signIn(int $userId): void
{
    session_regenerate_id(true);
    $_SESSION = ['user_id' => $userId];
}

function signOut(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

function currentUser(): ?array
{
    if (!isset($_SESSION['user_id'])) return null;
    $user = activeUserById($_SESSION['user_id']);
    if (!$user) signOut();
    return $user;
}

function isAgent(?array $user): bool
{
    return $user !== null && $user['role'] === 'user';
}

function requireUser(): array
{
    $user = currentUser();
    if (!$user) {
        http_response_code(401);
        exit('Sign in required.');
    }
    return $user;
}

function requireAdmin(): array
{
    $user = requireUser();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('Administrator access required.');
    }
    return $user;
}

function csrfToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function requirePost(bool $json = false): void
{
    $token = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        $message = 'POST required.';
    } elseif (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        $message = 'Invalid form token. Reload the page.';
    } else {
        return;
    }
    if ($json) {
        exit(json_encode(['status' => 'error', 'message' => $message]));
    }
    exit($message);
}

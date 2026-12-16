<?php
set_exception_handler(function (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    exit('Could not load CIPHER. Check the server log and database setup.');
});
require_once __DIR__ . '/auth.php';

function h(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// shortcut: use static previews until the corresponding PHP pages are ready.
function page(string $name): string
{
    return $name . (is_file(__DIR__ . "/../cipher/$name.php") ? '.php' : '.html');
}

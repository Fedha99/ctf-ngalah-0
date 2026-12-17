<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => false,
    ]);
    session_start();
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_admin(): bool
{
    return ($_SESSION['is_admin'] ?? false) === true;
}

function require_admin(): void
{
    if (!is_admin()) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        exit('AUTH_FAILED');
    }
}

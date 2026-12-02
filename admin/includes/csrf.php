<?php
declare(strict_types=1);

function admin_csrf_token(): string
{
    if (empty($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['admin_csrf'];
}

function admin_csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(admin_csrf_token()) . '">';
}

function admin_csrf_verify(?string $token): bool
{
    if ($token === null || empty($_SESSION['admin_csrf'])) {
        return false;
    }
    return hash_equals($_SESSION['admin_csrf'], $token);
}

function admin_require_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !admin_csrf_verify($token)) {
        http_response_code(403);
        exit('توکن امنیتی نامعتبر است. لطفاً بازگردید و دوباره تلاش کنید.');
    }
}

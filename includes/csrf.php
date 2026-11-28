<?php
declare(strict_types=1);

function store_csrf_token(): string
{
    if (empty($_SESSION['store_csrf'])) {
        $_SESSION['store_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['store_csrf'];
}

function store_csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(store_csrf_token()) . '">';
}

function store_csrf_verify(?string $token): bool
{
    if ($token === null || empty($_SESSION['store_csrf'])) {
        return false;
    }
    return hash_equals($_SESSION['store_csrf'], $token);
}

function store_require_csrf(): void
{
    $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!store_csrf_verify(is_string($token) ? $token : '')) {
        http_response_code(403);
        exit('درخواست نامعتبر است.');
    }
}

<?php
declare(strict_types=1);

function store_is_logged_in(): bool
{
    return !empty($_SESSION['user_id']) && !empty($_SESSION['user_phone']);
}

function store_current_user(): array
{
    return [
        'id' => (int) ($_SESSION['user_id'] ?? 0),
        'name' => (string) ($_SESSION['user_name'] ?? ''),
        'phone' => (string) ($_SESSION['user_phone'] ?? ''),
        'email' => (string) ($_SESSION['user_email'] ?? ''),
        'date' => (string) ($_SESSION['user_date'] ?? ''),
    ];
}

function store_user_id(): int
{
    return (int) ($_SESSION['user_id'] ?? 0);
}

/**
 * Migrate legacy cookie auth into session once, then prefer session.
 */
function store_bootstrap_auth(mysqli $db): void
{
    if (store_is_logged_in()) {
        store_sync_identity_cookies();
        return;
    }

    $cookieId = isset($_COOKIE['id']) ? (int) $_COOKIE['id'] : 0;
    $cookiePhone = isset($_COOKIE['phonenumber']) ? trim((string) $_COOKIE['phonenumber']) : '';
    if ($cookieId < 1 || strlen($cookiePhone) !== 11) {
        return;
    }

    $stmt = mysqli_prepare($db, 'SELECT id, name, email, phonenumber, date FROM users WHERE id = ? AND phonenumber = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'is', $cookieId, $cookiePhone);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if ($row) {
        store_login_user($row, false);
    }
}

function store_login_user(array $row, bool $regenerate = true): void
{
    if ($regenerate && !headers_sent()) {
        session_regenerate_id(true);
    }
    $_SESSION['user_id'] = (int) $row['id'];
    $_SESSION['user_name'] = (string) $row['name'];
    $_SESSION['user_phone'] = (string) $row['phonenumber'];
    $_SESSION['user_email'] = (string) ($row['email'] ?? '');
    $_SESSION['user_date'] = (string) ($row['date'] ?? '');
    store_sync_identity_cookies();
}

function store_sync_identity_cookies(): void
{
    if (headers_sent() || !store_is_logged_in()) {
        return;
    }
    $user = store_current_user();
    $expire = time() + (86400 * 30);
    setcookie('id', (string) $user['id'], $expire, '/', '', false, true);
    setcookie('phonenumber', $user['phone'], $expire, '/', '', false, true);
    setcookie('namefull', $user['name'], $expire, '/', '', false, true);
    setcookie('gmail', $user['email'], $expire, '/', '', false, true);
    setcookie('date', $user['date'], $expire, '/', '', false, true);
}

function store_logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], (bool) $p['secure'], (bool) $p['httponly']);
    }
    session_destroy();

    $past = time() - 3600;
    foreach (['id', 'phonenumber', 'namefull', 'gmail', 'date', 'shomare', 'final', 'price', 'takhfif'] as $name) {
        setcookie($name, '', $past, '/');
    }
}

function store_require_login(string $redirect = 'login.php'): void
{
    if (!store_is_logged_in()) {
        store_redirect($redirect);
    }
}

function store_attempt_login(mysqli $db, string $phone, string $code): bool
{
    $phone = trim($phone);
    $codeInt = (int) $code;
    $stmt = mysqli_prepare($db, 'SELECT id, name, email, phonenumber, date, pass FROM users WHERE phonenumber = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $phone);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!$row) {
        return false;
    }
    if ((int) $row['pass'] !== $codeInt) {
        return false;
    }
    store_login_user($row);
    return true;
}

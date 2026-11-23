<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function admin_is_logged_in(): bool
{
    return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_username']);
}

function admin_require_login(): void
{
    if (!admin_is_logged_in()) {
        admin_redirect('index.php');
    }
}

function admin_current_user(): array
{
    return [
        'id' => (int) ($_SESSION['admin_id'] ?? 0),
        'username' => (string) ($_SESSION['admin_username'] ?? ''),
        'mobile' => (string) ($_SESSION['admin_mobile'] ?? ''),
    ];
}

function admin_login_user(array $row): void
{
    if (!headers_sent()) {
        session_regenerate_id(true);
    }
    $_SESSION['admin_id'] = (int) $row['id'];
    $_SESSION['admin_username'] = (string) $row['username'];
    $_SESSION['admin_mobile'] = (string) $row['mobile'];

    // Keep legacy cookies for any leftover checks (not used as sole auth).
    if (!headers_sent()) {
        setcookie('mobile', (string) $row['mobile'], time() + (86400 * 30), '/');
        setcookie('namefull', (string) $row['username'], time() + (86400 * 30), '/');
    }
}

function admin_logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], (bool) $p['secure'], (bool) $p['httponly']);
    }
    session_destroy();
    setcookie('mobile', '', time() - 3600, '/');
    setcookie('namefull', '', time() - 3600, '/');
}

/**
 * Authenticate against admin table.
 * Passwords remain as stored historically (plaintext in DB) — compare safely.
 */
function admin_attempt_login(mysqli $db, string $username, string $password): bool
{
    $stmt = mysqli_prepare($db, 'SELECT id, username, mobile, pass FROM admin WHERE username = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!$row) {
        return false;
    }

    // Historical schema stores plaintext passwords.
    if (!hash_equals((string) $row['pass'], $password)) {
        return false;
    }

    admin_login_user($row);
    return true;
}

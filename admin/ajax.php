<?php
/**
 * Legacy login endpoint — POST only.
 * Prefer admin/index.php (session + CSRF).
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo '0';
    exit;
}

$user = trim((string) ($_POST['user'] ?? ''));
$pass = (string) ($_POST['pass'] ?? '');

if ($user === '' || $pass === '') {
    echo '0';
    exit;
}

echo admin_attempt_login($db, $user, $pass) ? '1' : '0';

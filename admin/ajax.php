<?php
/**
 * Legacy login endpoint retained for compatibility.
 * Prefer POST login via index.php (session + CSRF).
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim((string) ($_POST['user'] ?? ''));
    $pass = (string) ($_POST['pass'] ?? '');
} else {
    // Legacy GET support — discouraged
    $user = trim((string) ($_GET['user'] ?? ''));
    $pass = (string) ($_GET['pass'] ?? '');
}

if ($user === '' || $pass === '') {
    echo '0';
    exit;
}

echo admin_attempt_login($db, $user, $pass) ? '1' : '0';

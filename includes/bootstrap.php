<?php
/**
 * Storefront bootstrap: session, DB, helpers, auth.
 */
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
    session_start();
}

require_once __DIR__ . '/env.php';
date_default_timezone_set(store_env('APP_TIMEZONE', 'Asia/Tehran') ?? 'Asia/Tehran');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/categories.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/services/PaymentGateway.php';
require_once __DIR__ . '/services/SmsService.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/products.php';
require_once dirname(__DIR__) . '/product_options.php';
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/favorites.php';
require_once __DIR__ . '/orders.php';

try {
    store_ensure_schema($db);
} catch (Throwable $e) {
    error_log('[AmirAccessori] store_ensure_schema aborted: ' . $e->getMessage());
}
store_bootstrap_auth($db);

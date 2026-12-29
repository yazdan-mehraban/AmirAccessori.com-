<?php
/**
 * Admin bootstrap: session, database, helpers.
 * Keep product tables intact — storefront uses miz + table names.
 */
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
    session_start();
}

require_once dirname(__DIR__, 2) . '/includes/env.php';
date_default_timezone_set(store_env('APP_TIMEZONE', 'Asia/Tehran') ?? 'Asia/Tehran');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/categories.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';

// Keep ecommerce columns (stock / order fields / choice) in sync with storefront.
require_once dirname(__DIR__, 2) . '/includes/helpers.php';
if (function_exists('store_ensure_schema')) {
    store_ensure_schema($db);
}

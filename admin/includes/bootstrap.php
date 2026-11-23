<?php
/**
 * Admin bootstrap: session, database, helpers.
 * Keep product tables intact — storefront uses miz + table names.
 */
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

date_default_timezone_set('Asia/Tehran');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/categories.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';

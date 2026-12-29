<?php
declare(strict_types=1);

require_once __DIR__ . '/env.php';

/**
 * App flags from environment (.env / server vars). No database credentials here.
 */
if (!defined('STORE_APP_SECRET')) {
    define(
        'STORE_APP_SECRET',
        store_env('STORE_APP_SECRET', 'amiraccessori-local-dev-secret-change-me')
            ?? 'amiraccessori-local-dev-secret-change-me'
    );
}

if (!defined('STORE_PAYMENT_DRIVER')) {
    define('STORE_PAYMENT_DRIVER', store_env('STORE_PAYMENT_DRIVER', 'simulated') ?? 'simulated');
}

if (!defined('STORE_SMS_DRIVER')) {
    define('STORE_SMS_DRIVER', store_env('STORE_SMS_DRIVER', 'simulated') ?? 'simulated');
}

if (!defined('STORE_SMS_LOG')) {
    define('STORE_SMS_LOG', dirname(__DIR__) . '/storage/sms.log');
}

if (!defined('STORE_PAYMENT_LOG')) {
    define('STORE_PAYMENT_LOG', dirname(__DIR__) . '/storage/payments.log');
}

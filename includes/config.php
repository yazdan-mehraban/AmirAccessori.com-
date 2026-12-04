<?php
declare(strict_types=1);

/**
 * Local/dev configuration. Keep production credentials out of this file until deploy.
 * Switch payment/sms drivers without rewriting checkout or auth flows.
 */
if (!defined('STORE_APP_SECRET')) {
    // Local-only secret for signed cookies / tokens. Replace on production deploy.
    define('STORE_APP_SECRET', 'amiraccessori-local-dev-secret-change-me');
}

if (!defined('STORE_PAYMENT_DRIVER')) {
    // simulated | zarinpal (future)
    define('STORE_PAYMENT_DRIVER', 'simulated');
}

if (!defined('STORE_SMS_DRIVER')) {
    // simulated | kavenegar (future)
    define('STORE_SMS_DRIVER', 'simulated');
}

if (!defined('STORE_SMS_LOG')) {
    define('STORE_SMS_LOG', dirname(__DIR__) . '/storage/sms.log');
}

if (!defined('STORE_PAYMENT_LOG')) {
    define('STORE_PAYMENT_LOG', dirname(__DIR__) . '/storage/payments.log');
}

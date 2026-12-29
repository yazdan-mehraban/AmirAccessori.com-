<?php
declare(strict_types=1);

/**
 * Shared mysqli connection (storefront + admin).
 * Credentials: DB_* variables in .env / .env.local or server environment — never hardcode production secrets.
 */
require_once __DIR__ . '/env.php';

if (!function_exists('store_db_connect')) {
    /**
     * @return mysqli
     */
    function store_db_connect(): mysqli
    {
        $dbHost = store_env('DB_HOST', 'localhost') ?? 'localhost';
        $dbUser = store_env('DB_USER', 'root') ?? 'root';
        $dbPass = store_env('DB_PASSWORD', '') ?? '';
        $dbName = store_env('DB_NAME', 'amiraccessori') ?? 'amiraccessori';
        $charset = store_env('DB_CHARSET', 'utf8mb4') ?? 'utf8mb4';

        mysqli_report(MYSQLI_REPORT_OFF);
        $db = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        if ($db === false) {
            error_log('[AmirAccessori] Database connection failed for database "' . $dbName . '".');
            if (PHP_SAPI === 'cli') {
                fwrite(STDERR, "Database connection failed. Check DB_* settings in .env\n");
                exit(1);
            }
            if (!headers_sent()) {
                http_response_code(503);
            }
            echo 'سرویس موقتاً در دسترس نیست. لطفاً بعداً تلاش کنید.';
            exit(1);
        }

        if (!mysqli_set_charset($db, $charset)) {
            error_log('[AmirAccessori] Failed to set connection charset to ' . $charset);
        }

        return $db;
    }
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db = store_db_connect();
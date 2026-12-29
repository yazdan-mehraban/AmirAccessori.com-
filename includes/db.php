<?php
declare(strict_types=1);

/**
 * Shared mysqli connection (storefront + admin).
 * Credentials: DB_* variables in .env / .env.local or server environment — never hardcode production secrets.
 */
require_once __DIR__ . '/env.php';
require_once __DIR__ . '/config_error.php';

if (!function_exists('store_db_settings')) {
    /**
     * @return array{host:string,name:string,user:string,charset:string}
     */
    function store_db_settings(): array
    {
        return [
            'host' => store_env('DB_HOST', 'localhost') ?? 'localhost',
            'name' => store_env('DB_NAME', 'amiraccessori') ?? 'amiraccessori',
            'user' => store_env('DB_USER', 'root') ?? 'root',
            'charset' => store_env('DB_CHARSET', 'utf8mb4') ?? 'utf8mb4',
        ];
    }
}

if (!function_exists('store_db_connect')) {
    /**
     * @return mysqli
     */
    function store_db_connect(): mysqli
    {
        if (!store_allow_development_db_defaults()) {
            $missing = store_missing_production_db_env_keys();
            if ($missing !== []) {
                error_log('[AmirAccessori] Missing .env keys on production host: ' . implode(', ', $missing));
                if (PHP_SAPI === 'cli') {
                    fwrite(STDERR, "Missing .env configuration: " . implode(', ', $missing) . "\n");
                    exit(1);
                }
                store_render_db_setup_required($missing);
            }
            $placeholders = store_incomplete_production_env_keys();
            if ($placeholders !== []) {
                error_log('[AmirAccessori] .env still contains CHANGE_ME placeholders: ' . implode(', ', $placeholders));
                if (PHP_SAPI === 'cli') {
                    fwrite(STDERR, "Edit .env placeholders: " . implode(', ', $placeholders) . "\n");
                    exit(1);
                }
                store_render_db_setup_required($placeholders);
            }
        }

        $settings = store_db_settings();
        $dbHost = $settings['host'];
        $dbUser = $settings['user'];
        $dbPass = store_env('DB_PASSWORD', '') ?? '';
        $dbName = $settings['name'];
        $charset = $settings['charset'];

        mysqli_report(MYSQLI_REPORT_OFF);
        $db = @mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        if ($db === false) {
            $errno = mysqli_connect_errno();
            $errmsg = mysqli_connect_error();
            error_log(
                '[AmirAccessori] Database connection failed'
                . ' (errno ' . $errno . '): ' . $errmsg
                . ' — host=' . $dbHost
                . ' db=' . $dbName
                . ' user=' . $dbUser
                . '. On cPanel, create a `.env` in the site root with DB_NAME=amiracce_amirshop and panel credentials.'
            );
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
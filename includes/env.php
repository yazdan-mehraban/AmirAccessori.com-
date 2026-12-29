<?php
declare(strict_types=1);

/** PHP 7.4 polyfills (some cPanel hosts still run 7.4). */
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool
    {
        return $needle === '' || strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}
if (!function_exists('str_ends_with')) {
    function str_ends_with(string $haystack, string $needle): bool
    {
        if ($needle === '') {
            return true;
        }
        $len = strlen($needle);
        return $len <= strlen($haystack) && substr($haystack, -$len) === $needle;
    }
}
if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

/**
 * Load key/value environment from .env files (not committed).
 * Precedence: process env > STORE_ENV_FILE > .env.local > .env > .env.production (when APP_ENV=production)
 */
/** @var array<string, true> Keys present in a loaded .env file (not PHP defaults). */
$GLOBALS['store_env_from_file_keys'] = [];

function store_env_loaded_from_file(string $key): bool
{
    store_load_env();
    return !empty($GLOBALS['store_env_from_file_keys'][$key]);
}

function store_any_env_file_loaded(): bool
{
    store_load_env();
    return !empty($GLOBALS['store_env_from_file_keys']);
}

function store_allow_development_db_defaults(): bool
{
    if (store_env('STORE_DEV_MODE', '0') === '1') {
        return true;
    }
    if (PHP_SAPI === 'cli') {
        return true;
    }
    $httpHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    if ($httpHost === '') {
        return true;
    }
    return $httpHost === 'localhost'
        || str_starts_with($httpHost, 'localhost:')
        || $httpHost === '127.0.0.1'
        || str_starts_with($httpHost, '127.0.0.1:');
}

/**
 * @return list<string> Missing DB-related keys that must appear in .env on production hosts.
 */
function store_missing_production_db_env_keys(): array
{
    $required = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'];
    $missing = [];
    foreach ($required as $key) {
        if (!store_env_loaded_from_file($key)) {
            $missing[] = $key;
        }
    }
    return $missing;
}

function store_env_value_is_placeholder(?string $value): bool
{
    if ($value === null) {
        return true;
    }
    $trim = trim($value);
    if ($trim === '') {
        return true;
    }
    $upper = strtoupper($trim);
    $needles = [
        'CHANGE_ME',
        'YOUR_CPANEL',
        'YOUR_',
        'PASTE_',
        'REPLACE_ME',
        '<',
        '>',
    ];
    foreach ($needles as $needle) {
        if (strpos($upper, strtoupper($needle)) !== false) {
            return true;
        }
    }
    return false;
}

/**
 * Production .env keys that are still template placeholders (must be edited on the host).
 *
 * @return list<string>
 */
function store_incomplete_production_env_keys(): array
{
    $check = [
        'DB_HOST',
        'DB_NAME',
        'DB_USER',
        'DB_PASSWORD',
        'APP_TIMEZONE',
        'STORE_APP_SECRET',
    ];
    $incomplete = [];
    foreach ($check as $key) {
        $val = store_env($key, null);
        if (store_env_value_is_placeholder($val)) {
            $incomplete[] = $key;
        }
    }
    return $incomplete;
}

function store_load_env(?string $projectRoot = null): void
{
    static $loaded = false;
    if ($loaded) {
        return;
    }
    $loaded = true;

    $root = $projectRoot ?? dirname(__DIR__);
    $files = [];
    $productionEnv = $root . DIRECTORY_SEPARATOR . '.env.production';
    $baseEnv = $root . DIRECTORY_SEPARATOR . '.env';
    $appEnv = getenv('APP_ENV');
    if ($appEnv === false || $appEnv === '') {
        $appEnv = getenv('STORE_APP_ENV');
    }
    if ((string) $appEnv === 'production' && is_readable($productionEnv)) {
        $files[] = $productionEnv;
    } elseif (is_readable($baseEnv)) {
        $files[] = $baseEnv;
    }
    $local = $root . DIRECTORY_SEPARATOR . '.env.local';
    if (is_readable($local)) {
        array_unshift($files, $local);
    }

    $custom = getenv('STORE_ENV_FILE');
    if (is_string($custom) && $custom !== '' && is_readable($custom)) {
        array_unshift($files, $custom);
    }

    foreach ($files as $path) {
        if (!is_readable($path)) {
            continue;
        }
        $lines = file($path, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            continue;
        }
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (!str_contains($line, '=')) {
                continue;
            }
            [$name, $value] = explode('=', $line, 2);
            $name = trim($name);
            if ($name === '') {
                continue;
            }
            $value = trim($value);
            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"'))
                || (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }
            $GLOBALS['store_env_from_file_keys'][$name] = true;
            if (getenv($name) === false && !array_key_exists($name, $_ENV)) {
                putenv("{$name}={$value}");
                $_ENV[$name] = $value;
            }
        }
    }
}

function store_env(string $key, ?string $default = null): ?string
{
    store_load_env();
    $val = getenv($key);
    if ($val === false) {
        $val = $_ENV[$key] ?? null;
    }
    if ($val === null || $val === '') {
        return $default;
    }
    return (string) $val;
}

store_load_env();
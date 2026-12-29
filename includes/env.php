<?php
declare(strict_types=1);

/**
 * Load key/value environment from .env files (not committed).
 * Precedence: process env > .env.local > .env
 */
function store_load_env(?string $projectRoot = null): void
{
    static $loaded = false;
    if ($loaded) {
        return;
    }
    $loaded = true;

    $root = $projectRoot ?? dirname(__DIR__);
    $files = [$root . DIRECTORY_SEPARATOR . '.env'];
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
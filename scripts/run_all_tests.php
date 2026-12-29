<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "CLI only\n");
    exit(1);
}

$root = dirname(__DIR__);
$php = PHP_BINARY;
$scripts = [
    '_db_verify.php',
    '_schema_check.php',
    '_flow_test.php',
    '_smoke_test.php',
];

foreach ($scripts as $script) {
    echo "=== {$script} ===\n";
    passthru(escapeshellarg($php) . ' ' . escapeshellarg("{$root}/scripts/{$script}"), $code);
    if ($code !== 0) {
        fwrite(STDERR, "FAILED: {$script}\n");
        exit(1);
    }
    echo "\n";
}
echo "ALL_TESTS_PASSED\n";
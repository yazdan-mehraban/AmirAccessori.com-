<?php
/**
 * Export the local source-of-truth database for cPanel/phpMyAdmin import.
 * CLI only. Non-destructive read + write SQL file.
 *
 *   php scripts/export_production_database.php
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "CLI only\n");
    exit(1);
}

require_once dirname(__DIR__) . '/includes/env.php';

$dbName = store_env('DB_NAME', 'amiraccessori') ?? 'amiraccessori';
$dbUser = store_env('DB_USER', 'root') ?? 'root';
$dbPass = store_env('DB_PASSWORD', '') ?? '';
$dbHost = store_env('DB_HOST', 'localhost') ?? 'localhost';

$outDir = dirname(__DIR__) . '/deploy/database';
if (!is_dir($outDir) && !mkdir($outDir, 0755, true) && !is_dir($outDir)) {
    fwrite(STDERR, "Cannot create {$outDir}\n");
    exit(1);
}

$outFile = $outDir . '/amiraccessori_production.sql';
$stamp = date('Ymd_His');
$backupHint = $outDir . '/EXPORT_README.txt';

$xamppMysql = 'C:\\xampp\\mysql\\bin\\mysqldump.exe';
$dumpBin = is_executable($xamppMysql) ? $xamppMysql : 'mysqldump';

$cmd = sprintf(
    '%s --host=%s --user=%s %s --default-character-set=utf8mb4 --single-transaction --routines --triggers --add-drop-table --set-charset %s > %s',
    escapeshellarg($dumpBin),
    escapeshellarg($dbHost),
    escapeshellarg($dbUser),
    $dbPass !== '' ? '--password=' . escapeshellarg($dbPass) : '',
    escapeshellarg($dbName),
    escapeshellarg($outFile)
);

passthru($cmd, $code);
if ($code !== 0 || !is_readable($outFile) || filesize($outFile) < 1024) {
    fwrite(STDERR, "mysqldump failed (code {$code})\n");
    exit(1);
}

file_put_contents(
    $backupHint,
    "AmirAccessori production database export\n"
    . "Generated: {$stamp}\n"
    . "Source DB: {$dbName} @ {$dbHost}\n"
    . "Import file: amiraccessori_production.sql\n"
    . "Import via cPanel phpMyAdmin into your hosting database (e.g. prefix_amirshop).\n"
    . "See deploy/DEPLOY_CPANEL.md\n"
);

echo "OK exported to {$outFile} (" . filesize($outFile) . " bytes)\n";
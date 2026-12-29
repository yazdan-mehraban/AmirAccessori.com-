<?php
/**
 * Build amiraccessori-deploy.zip for cPanel upload (excludes dev-only paths).
 * Embeds a placeholder `.env` at the archive root (beside index.php).
 * CLI: php scripts/build_deploy_package.php
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$root = dirname(__DIR__);
$zipPath = $root . '/deploy/amiraccessori-deploy.zip';
$dotenvTemplate = $root . '/deploy/env.production.template';

if (!class_exists('ZipArchive')) {
    fwrite(STDERR, "ZipArchive extension required\n");
    exit(1);
}

if (!is_readable($dotenvTemplate)) {
    fwrite(STDERR, "Missing template: deploy/env.production.template\n");
    exit(1);
}

passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($root . '/scripts/export_production_database.php'), $ex);
if ($ex !== 0) {
    exit(1);
}

$dotenvBody = file_get_contents($dotenvTemplate);
if ($dotenvBody === false || $dotenvBody === '') {
    fwrite(STDERR, "Cannot read deploy env template\n");
    exit(1);
}

$excludeDirs = ['.git', 'node_modules', 'DataBase', 'storage/backups'];
$excludePatterns = [
    '.env',
    '.env.local',
    '.env.production',
    'storage/sms.log',
    'storage/payments.log',
    'v-5.zip',
    'deploy/amiraccessori-deploy.zip',
];

$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    fwrite(STDERR, "Cannot open zip\n");
    exit(1);
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

foreach ($iterator as $file) {
    /** @var SplFileInfo $file */
    $path = $file->getPathname();
    $rel = substr($path, strlen($root) + 1);
    $rel = str_replace('\\', '/', $rel);
    $skip = false;
    foreach ($excludeDirs as $dir) {
        if ($rel === $dir || strpos($rel, $dir . '/') === 0) {
            $skip = true;
            break;
        }
    }
    if (!$skip) {
        $base = basename($rel);
        foreach ($excludePatterns as $pat) {
            if ($base === $pat || $rel === $pat) {
                $skip = true;
                break;
            }
        }
    }
    if ($skip) {
        continue;
    }
    if ($file->isDir()) {
        $zip->addEmptyDir($rel);
    } else {
        $zip->addFile($path, $rel);
    }
}

if ($zip->addFromString('.env', $dotenvBody) === false) {
    fwrite(STDERR, "Failed to add .env to zip\n");
    exit(1);
}

$zip->close();
echo "OK package: {$zipPath} (" . filesize($zipPath) . " bytes)\n";
echo "OK embedded: .env at archive root (from deploy/env.production.template)\n";
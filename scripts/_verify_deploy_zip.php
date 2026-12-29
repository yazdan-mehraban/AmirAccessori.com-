<?php
declare(strict_types=1);
$zipPath = dirname(__DIR__) . '/deploy/amiraccessori-deploy.zip';
$z = new ZipArchive();
if ($z->open($zipPath) !== true) {
    fwrite(STDERR, "Cannot open zip\n");
    exit(1);
}
$names = ['.env', 'index.php', '.htaccess'];
foreach ($names as $name) {
    $idx = $z->locateName($name);
    if ($idx === false) {
        fwrite(STDERR, "MISSING in zip: {$name}\n");
        exit(1);
    }
    echo "OK  zip contains {$name}\n";
}
$env = $z->getFromName('.env');
if ($env === false || strpos($env, 'CHANGE_ME_DB_NAME') === false) {
    fwrite(STDERR, ".env missing CHANGE_ME placeholders\n");
    exit(1);
}
if (strpos($env, 'CHANGE_ME_DB_PASSWORD') === false || strpos($env, 'CHANGE_ME_STORE_APP_SECRET') === false) {
    fwrite(STDERR, ".env incomplete placeholders\n");
    exit(1);
}
echo "OK  .env has CHANGE_ME placeholders (no real secrets)\n";
$z->close();
echo "VERIFY_ZIP_DONE\n";
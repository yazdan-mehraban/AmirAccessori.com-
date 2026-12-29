<?php
declare(strict_types=1);

/**
 * Safe product-only migration from staged legacy DB → local amiraccessori.
 *
 * - Does NOT touch users, admin, sell, sabad, address, favorite, payment_transactions.
 * - Preserves legacy product IDs.
 * - Maps missing columns (stock, list, brand fields for juice).
 * - Generates an image reference report.
 *
 * Usage:
 *   C:\xampp\php\php.exe scripts\migrate_legacy_products.php
 *   C:\xampp\php\php.exe scripts\migrate_legacy_products.php --dry-run
 */

$dryRun = in_array('--dry-run', $argv ?? [], true);

require_once dirname(__DIR__) . '/includes/env.php';

$srcHost = store_env('DB_HOST', 'localhost') ?? 'localhost';
$srcUser = store_env('DB_USER', 'root') ?? 'root';
$srcPass = store_env('DB_PASSWORD', '') ?? '';
$srcDb = store_env('LEGACY_STAGE_DB', 'amiracce_legacy_stage') ?? 'amiracce_legacy_stage';
$dstDb = store_env('DB_NAME', 'amiraccessori') ?? 'amiraccessori';

$productTables = [
    'pods_products',
    'vape_products',
    'iqos_products',
    'salt_products',
    'juice_products',
    'coil_products',
    'podmod_products',
    'podekbar_products',
];

$tablesWithList = [
    'pods_products' => true,
    'iqos_products' => true,
    'salt_products' => true,
    'coil_products' => true,
];

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$src = mysqli_connect($srcHost, $srcUser, $srcPass, $srcDb);
mysqli_set_charset($src, 'utf8mb4');
$dst = mysqli_connect($srcHost, $srcUser, $srcPass, $dstDb);
mysqli_set_charset($dst, 'utf8mb4');

function col_exists(mysqli $db, string $table, string $col): bool
{
    $c = mysqli_query($db, "SHOW COLUMNS FROM `{$table}` LIKE '" . mysqli_real_escape_string($db, $col) . "'");
    return $c && mysqli_num_rows($c) > 0;
}

function normalize_image(?string $name): string
{
    $name = trim((string) $name);
    // Collapse accidental double spaces in filenames (keep single spaces — legacy uses them)
    $name = preg_replace('/\s+/u', ' ', $name) ?? $name;
    return $name;
}

function truncate(string $value, int $max): string
{
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $max);
    }
    return substr($value, 0, $max);
}

$report = [
    'dry_run' => $dryRun,
    'started_at' => date('c'),
    'tables' => [],
    'images' => [
        'unique_filenames' => [],
        'present' => [],
        'missing' => [],
        'empty_refs' => 0,
        'weird' => [],
    ],
    'skipped' => [],
    'preserved' => [
        'users' => true,
        'admin' => true,
        'sell' => true,
        'sabad' => true,
        'address' => true,
        'favorite' => true,
        'payment_transactions' => true,
        'price_audit_log' => true,
    ],
];

$imagesDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'products';
$existingFiles = [];
if (is_dir($imagesDir)) {
    foreach (scandir($imagesDir) ?: [] as $f) {
        if ($f === '.' || $f === '..') {
            continue;
        }
        $existingFiles[strtolower($f)] = $f;
    }
}

if (!$dryRun) {
    mysqli_begin_transaction($dst);
}

try {
    foreach ($productTables as $table) {
        $srcHas = mysqli_query($src, "SHOW TABLES LIKE '{$table}'");
        if (!$srcHas || mysqli_num_rows($srcHas) === 0) {
            $report['skipped'][] = ['table' => $table, 'reason' => 'missing in legacy dump'];
            continue;
        }

        $dstHasList = !empty($tablesWithList[$table]) && col_exists($dst, $table, 'list');
        $dstHasStock = col_exists($dst, $table, 'stock');
        $dstHasBrand = col_exists($dst, $table, 'brand');

        $rows = mysqli_query($src, "SELECT * FROM `{$table}` ORDER BY id ASC");
        $legacyRows = [];
        while ($row = mysqli_fetch_assoc($rows)) {
            $legacyRows[] = $row;
        }

        $beforeCount = (int) (mysqli_fetch_assoc(mysqli_query($dst, "SELECT COUNT(*) AS c FROM `{$table}`"))['c'] ?? 0);

        if (!$dryRun) {
            mysqli_query($dst, "DELETE FROM `{$table}`");
        }

        $inserted = 0;
        $active = 0;
        $deletedFlag = 0;

        foreach ($legacyRows as $row) {
            $id = (int) $row['id'];
            $title = truncate(trim((string) ($row['title'] ?? '')), 100);
            $brand = truncate(trim((string) ($row['brand'] ?? '')), 20);
            $model = truncate(trim((string) ($row['model'] ?? '')), 20);
            $wat = truncate(trim((string) ($row['wat'] ?? '')), 20);
            $makhzan = truncate(trim((string) ($row['makhzan'] ?? '')), $table === 'coil_products' ? 100 : 20);
            $price = (int) ($row['price'] ?? 0);
            $discount = (int) ($row['%'] ?? 0);
            $image = truncate(normalize_image($row['image'] ?? ''), 100);
            $image2 = truncate(normalize_image($row['image2'] ?? ''), 100);
            $del = (string) ($row['del'] ?? '0');
            if ($del === '') {
                $del = '0';
            }
            $stock = 100;
            $list = '';

            // Track images
            foreach ([$image, $image2] as $img) {
                if ($img === '') {
                    $report['images']['empty_refs']++;
                    continue;
                }
                $report['images']['unique_filenames'][$img] = true;
                if (preg_match('/\.(peg)$/i', $img) || !preg_match('/\.(jpe?g|png|webp|gif|avif)$/i', $img)) {
                    $report['images']['weird'][$img] = true;
                }
            }

            if ((string) $del === '0' || $del === 0) {
                $active++;
            } else {
                $deletedFlag++;
            }

            if ($dryRun) {
                $inserted++;
                continue;
            }

            if ($dstHasBrand && $dstHasList && $dstHasStock) {
                $sql = "INSERT INTO `{$table}`
                    (`id`,`title`,`brand`,`model`,`wat`,`makhzan`,`list`,`price`,`stock`,`%`,`image`,`image2`,`del`)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt = mysqli_prepare($dst, $sql);
                // id i, 6 strings, price/stock/discount iii, image/image2/del sss
                mysqli_stmt_bind_param(
                    $stmt,
                    'issssssiiisss',
                    $id,
                    $title,
                    $brand,
                    $model,
                    $wat,
                    $makhzan,
                    $list,
                    $price,
                    $stock,
                    $discount,
                    $image,
                    $image2,
                    $del
                );
            } elseif ($dstHasBrand && $dstHasStock) {
                $sql = "INSERT INTO `{$table}`
                    (`id`,`title`,`brand`,`model`,`wat`,`makhzan`,`price`,`stock`,`%`,`image`,`image2`,`del`)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt = mysqli_prepare($dst, $sql);
                // id i, 5 strings, price/stock/discount iii, image/image2/del sss
                mysqli_stmt_bind_param(
                    $stmt,
                    'isssssiiisss',
                    $id,
                    $title,
                    $brand,
                    $model,
                    $wat,
                    $makhzan,
                    $price,
                    $stock,
                    $discount,
                    $image,
                    $image2,
                    $del
                );
            } else {
                throw new RuntimeException("Unsupported destination schema for {$table}");
            }

            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $inserted++;
        }

        // Reset AUTO_INCREMENT above max id
        if (!$dryRun && $inserted > 0) {
            $maxId = (int) (mysqli_fetch_assoc(mysqli_query($dst, "SELECT MAX(id) AS m FROM `{$table}`"))['m'] ?? 0);
            mysqli_query($dst, "ALTER TABLE `{$table}` AUTO_INCREMENT = " . ($maxId + 1));
        }

        $report['tables'][$table] = [
            'legacy_rows' => count($legacyRows),
            'inserted' => $inserted,
            'active' => $active,
            'soft_deleted' => $deletedFlag,
            'previous_local_rows' => $beforeCount,
            'has_list_col' => $dstHasList,
            'stock_default' => 100,
        ];
    }

    if (!$dryRun) {
        mysqli_commit($dst);
    }
} catch (Throwable $e) {
    if (!$dryRun) {
        mysqli_rollback($dst);
    }
    fwrite(STDERR, 'MIGRATION FAILED: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

// Resolve image presence (case-insensitive match on disk)
foreach (array_keys($report['images']['unique_filenames']) as $name) {
    $name = (string) $name;
    $key = strtolower($name);
    if (isset($existingFiles[$key])) {
        $report['images']['present'][] = $name;
    } else {
        $report['images']['missing'][] = $name;
    }
}
sort($report['images']['present']);
sort($report['images']['missing']);
$report['images']['unique_count'] = count($report['images']['unique_filenames']);
$report['images']['present_count'] = count($report['images']['present']);
$report['images']['missing_count'] = count($report['images']['missing']);
$report['images']['weird'] = array_keys($report['images']['weird']);
unset($report['images']['unique_filenames']);

$report['finished_at'] = date('c');

// Post counts on destination
$report['destination_counts'] = [];
foreach ($productTables as $table) {
    $total = (int) (mysqli_fetch_assoc(mysqli_query($dst, "SELECT COUNT(*) AS c FROM `{$table}`"))['c'] ?? 0);
    $act = (int) (mysqli_fetch_assoc(mysqli_query($dst, "SELECT COUNT(*) AS c FROM `{$table}` WHERE del IN (0,'0')"))['c'] ?? 0);
    $report['destination_counts'][$table] = ['total' => $total, 'active' => $act];
}

$users = (int) (mysqli_fetch_assoc(mysqli_query($dst, 'SELECT COUNT(*) AS c FROM users'))['c'] ?? 0);
$sell = (int) (mysqli_fetch_assoc(mysqli_query($dst, 'SELECT COUNT(*) AS c FROM sell'))['c'] ?? 0);
$admin = (int) (mysqli_fetch_assoc(mysqli_query($dst, 'SELECT COUNT(*) AS c FROM admin'))['c'] ?? 0);
$report['non_product_intact'] = [
    'users' => $users,
    'sell' => $sell,
    'admin' => $admin,
];

$outDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'backups';
if (!is_dir($outDir)) {
    mkdir($outDir, 0775, true);
}
$jsonPath = $outDir . DIRECTORY_SEPARATOR . 'legacy_product_migration_report.json';
$mdPath = $outDir . DIRECTORY_SEPARATOR . 'legacy_product_image_report.md';

file_put_contents($jsonPath, json_encode($report, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

$md = "# Legacy product image report\n\n";
$md .= 'Generated: ' . $report['finished_at'] . "\n\n";
$md .= "Images are stored as **filenames only** in `image` / `image2`.\n";
$md .= "Storefront/admin resolve them from: `images/products/<filename>`\n\n";
$md .= "- Unique image filenames referenced: **{$report['images']['unique_count']}**\n";
$md .= "- Present on disk: **{$report['images']['present_count']}**\n";
$md .= "- Missing on disk: **{$report['images']['missing_count']}**\n";
$md .= "- Empty image fields encountered: **{$report['images']['empty_refs']}**\n\n";

if ($report['images']['weird']) {
    $md .= "## Odd / possibly mistyped filenames\n\n";
    foreach ($report['images']['weird'] as $w) {
        $md .= '- `' . $w . "`\n";
    }
    $md .= "\n";
}

$md .= "## Missing files (place these under `images/products/`)\n\n";
if (!$report['images']['missing']) {
    $md .= "_None — all referenced filenames exist locally._\n";
} else {
    foreach ($report['images']['missing'] as $m) {
        $md .= '- `' . $m . "`\n";
    }
}

$md .= "\n## Present files already matching references\n\n";
$md .= 'Count: ' . $report['images']['present_count'] . " (see JSON report for full present list if needed)\n";

file_put_contents($mdPath, $md);

echo $dryRun ? "DRY-RUN complete\n" : "MIGRATION complete\n";
echo "Report JSON: {$jsonPath}\n";
echo "Image MD: {$mdPath}\n";
echo 'Active products: ' . array_sum(array_column($report['destination_counts'], 'active')) . "\n";
echo 'Missing images: ' . $report['images']['missing_count'] . "\n";

<?php
declare(strict_types=1);

/**
 * Non-destructive DB connectivity + schema presence check (CLI).
 * Does not run store_ensure_schema — safe read-only introspection.
 *
 *   php scripts/_db_verify.php
 */
require_once dirname(__DIR__) . '/includes/env.php';
require_once dirname(__DIR__) . '/includes/db.php';

$requiredTables = [
    'address', 'admin', 'users', 'sell', 'sabad', 'favorite',
    'pods_products', 'vape_products', 'iqos_products', 'salt_products',
    'juice_products', 'coil_products', 'podmod_products', 'podekbar_products',
];

$optionalTables = ['payment_transactions', 'price_audit_log'];

$expectedSellCols = ['order_code', 'unit_price', 'line_total', 'shipping_cost', 'choice'];
$expectedSabadCols = ['choice'];
$productTables = [
    'pods_products', 'vape_products', 'iqos_products', 'salt_products',
    'juice_products', 'coil_products', 'podmod_products', 'podekbar_products',
];

$cfg = store_db_settings();
echo "Database: {$cfg['name']} @ {$cfg['host']} (user: {$cfg['user']})\n";
echo "Charset: " . mysqli_character_set_name($db) . "\n";
echo "Server: " . mysqli_get_server_info($db) . "\n\n";

$missing = [];
foreach ($requiredTables as $table) {
    $res = mysqli_query($db, "SHOW TABLES LIKE '{$table}'");
    if (!$res || mysqli_num_rows($res) === 0) {
        $missing[] = $table;
    }
}
if ($missing !== []) {
    echo "MISSING required tables: " . implode(', ', $missing) . "\n";
} else {
    echo "OK: all required tables present.\n";
}

foreach ($optionalTables as $table) {
    $res = mysqli_query($db, "SHOW TABLES LIKE '{$table}'");
    $ok = $res && mysqli_num_rows($res) > 0;
    echo ($ok ? 'OK' : 'WARN') . ": optional table `{$table}` " . ($ok ? 'exists' : 'missing (bootstrap can create payment_transactions)') . "\n";
}

// users.pass vs users.password (legacy production dump)
$usersCols = [];
$uc = mysqli_query($db, 'SHOW COLUMNS FROM `users`');
if ($uc) {
    while ($row = mysqli_fetch_assoc($uc)) {
        $usersCols[] = $row['Field'];
    }
}
if (in_array('pass', $usersCols, true)) {
    echo "OK: users.pass column (app expectation).\n";
} elseif (in_array('password', $usersCols, true)) {
    echo "WARN: users.password only — store_ensure_schema should add `pass` on first request (cPanel user needs ALTER privilege).\n";
} else {
    echo "WARN: users table missing both pass and password columns.\n";
}

foreach ($productTables as $table) {
    $check = mysqli_query($db, "SHOW COLUMNS FROM `{$table}` LIKE 'stock'");
    if ($check && mysqli_num_rows($check) === 0) {
        echo "WARN: `{$table}` missing `stock` (store_ensure_schema adds on first web request).\n";
    }
}

$sellPresent = [];
$sc = mysqli_query($db, 'SHOW COLUMNS FROM `sell`');
if ($sc) {
    while ($row = mysqli_fetch_assoc($sc)) {
        $sellPresent[] = $row['Field'];
    }
}
$sellMissing = array_diff($expectedSellCols, $sellPresent);
if ($sellMissing !== []) {
    echo 'WARN: sell missing columns: ' . implode(', ', $sellMissing) . " (additive bootstrap).\n";
} else {
    echo "OK: sell ecommerce columns present.\n";
}
if (in_array('sell_date', $sellPresent, true)) {
    echo "OK: sell.sell_date column (app expectation).\n";
} elseif (in_array('date', $sellPresent, true)) {
    echo "WARN: sell.date only — first web request or scripts/_schema_check.php should add sell_date via store_ensure_schema (needs ALTER privilege on cPanel).\n";
}

$sabadPresent = [];
$bc = mysqli_query($db, 'SHOW COLUMNS FROM `sabad`');
if ($bc) {
    while ($row = mysqli_fetch_assoc($bc)) {
        $sabadPresent[] = $row['Field'];
    }
}
$sabadMissing = array_diff($expectedSabadCols, $sabadPresent);
if ($sabadMissing !== []) {
    echo 'WARN: sabad missing columns: ' . implode(', ', $sabadMissing) . " (additive bootstrap).\n";
} else {
    echo "OK: sabad choice column present.\n";
}

echo "\nDone (read-only).\n";
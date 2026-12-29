<?php
declare(strict_types=1);

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

function store_redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function store_format_price(int $price): string
{
    return number_format($price) . ' تومان';
}

function store_active_del_sql(): string
{
    return "(del = 0 OR del = '0')";
}

function store_product_unit_price(int $price, int $discountPercent): int
{
    $discountPercent = max(0, min(100, $discountPercent));
    return (int) round($price * (1 - ($discountPercent / 100)));
}

function store_shipping_cost(string $method): int
{
    switch ($method) {
        case 'pishtaz':
            return 70000;
        case 'defult':
            return 60000;
        case 'snap':
            // Snapp Box — paid by customer outside checkout
            return 0;
        default:
            return 0;
    }
}

function store_shipping_label(string $method): string
{
    switch ($method) {
        case 'snap':
            return 'اسنپ باکس';
        case 'pishtaz':
            return 'پست پیشتاز';
        case 'defult':
        default:
            return 'پست معمولی';
    }
}

function store_flash(string $type, string $message): void
{
    $_SESSION['store_flash'] = ['type' => $type, 'message' => $message];
}

function store_get_flash(): ?array
{
    if (empty($_SESSION['store_flash'])) {
        return null;
    }
    $flash = $_SESSION['store_flash'];
    unset($_SESSION['store_flash']);
    return $flash;
}

function store_table_exists(mysqli $db, string $table): bool
{
    static $cache = [];
    if (isset($cache[$table])) {
        return $cache[$table];
    }
    $safe = mysqli_real_escape_string($db, $table);
    $res = mysqli_query($db, "SHOW TABLES LIKE '{$safe}'");
    return $cache[$table] = ($res && mysqli_num_rows($res) > 0);
}

function store_column_exists(mysqli $db, string $table, string $column): bool
{
    static $cache = [];
    $key = $table . '.' . $column;
    if (isset($cache[$key]) && $cache[$key]) {
        return true;
    }
    if (!store_table_exists($db, $table)) {
        return false;
    }
    $safe = mysqli_real_escape_string($db, $column);
    $res = mysqli_query($db, "SHOW COLUMNS FROM `{$table}` LIKE '{$safe}'");
    $exists = ($res && mysqli_num_rows($res) > 0);
    if ($exists) {
        $cache[$key] = true;
    }
    return $exists;
}

/**
 * SQL fragment for selecting the customer password column as alias `pass`.
 */
function store_users_pass_select_sql(): string
{
    return 'pass';
}

/**
 * Physical column used when inserting/updating customer credentials.
 */
function store_users_pass_column(): string
{
    return 'pass';
}

/**
 * Order date column on `sell` (legacy hosted DB used `date`).
 */
function store_sell_date_column(mysqli $db): string
{
    static $col = null;
    if ($col !== null) {
        return $col;
    }
    if (store_column_exists($db, 'sell', 'sell_date')) {
        return $col = 'sell_date';
    }
    if (store_column_exists($db, 'sell', 'date')) {
        return $col = 'date';
    }
    return $col = 'sell_date';
}

function store_schema_run(mysqli $db, string $label, callable $action): void
{
    try {
        $action();
    } catch (Throwable $e) {
        error_log('[AmirAccessori] Schema step failed (' . $label . '): ' . $e->getMessage());
    }
}

function store_ensure_schema(mysqli $db): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    $tables = [
        'pods_products', 'vape_products', 'iqos_products', 'salt_products',
        'juice_products', 'coil_products', 'podmod_products', 'podekbar_products',
    ];
    foreach ($tables as $table) {
        store_schema_run($db, 'stock:' . $table, static function () use ($db, $table): void {
            if (!store_table_exists($db, $table)) {
                return;
            }
            if (!store_column_exists($db, $table, 'stock')) {
                mysqli_query($db, "ALTER TABLE `{$table}` ADD COLUMN `stock` INT(11) NOT NULL DEFAULT 100 AFTER `price`");
            }
        });
    }

    store_schema_run($db, 'users.pass', static function () use ($db): void {
        if (!store_table_exists($db, 'users')) {
            return;
        }
        $hasPass = store_column_exists($db, 'users', 'pass');
        $hasPassword = store_column_exists($db, 'users', 'password');
        if (!$hasPass && $hasPassword) {
            mysqli_query($db, "ALTER TABLE `users` ADD COLUMN `pass` VARCHAR(100) NOT NULL DEFAULT '' AFTER `email`");
            mysqli_query($db, 'UPDATE `users` SET `pass` = `password` WHERE `pass` = \'\' OR `pass` IS NULL');
        }
    });

    store_schema_run($db, 'sell.columns', static function () use ($db): void {
        if (!store_table_exists($db, 'sell')) {
            return;
        }
        $sellCols = [
            'order_code' => "ALTER TABLE `sell` ADD COLUMN `order_code` VARCHAR(40) NOT NULL DEFAULT '' AFTER `sell_id`",
            'unit_price' => "ALTER TABLE `sell` ADD COLUMN `unit_price` INT(11) NOT NULL DEFAULT 0 AFTER `tedad`",
            'line_total' => "ALTER TABLE `sell` ADD COLUMN `line_total` INT(11) NOT NULL DEFAULT 0 AFTER `unit_price`",
            'shipping_cost' => "ALTER TABLE `sell` ADD COLUMN `shipping_cost` INT(11) NOT NULL DEFAULT 0 AFTER `post`",
            'choice' => "ALTER TABLE `sell` ADD COLUMN `choice` VARCHAR(100) NOT NULL DEFAULT '' AFTER `vazeyat`",
            'sell_date' => "ALTER TABLE `sell` ADD COLUMN `sell_date` VARCHAR(30) NOT NULL DEFAULT '' AFTER `vazeyat`",
        ];
        foreach ($sellCols as $col => $sql) {
            if (!store_column_exists($db, 'sell', $col)) {
                mysqli_query($db, $sql);
            }
        }
        if (store_column_exists($db, 'sell', 'sell_date') && store_column_exists($db, 'sell', 'date')) {
            mysqli_query($db, "UPDATE `sell` SET `sell_date` = `date` WHERE (`sell_date` = '' OR `sell_date` IS NULL) AND `date` <> ''");
        }
    });

    store_schema_run($db, 'sabad.choice', static function () use ($db): void {
        if (!store_table_exists($db, 'sabad')) {
            return;
        }
        if (!store_column_exists($db, 'sabad', 'choice')) {
            mysqli_query($db, "ALTER TABLE `sabad` ADD COLUMN `choice` VARCHAR(100) NOT NULL DEFAULT '' AFTER `tedad`");
        }
    });

    store_schema_run($db, 'sabad.index', static function () use ($db): void {
        if (!store_table_exists($db, 'sabad')) {
            return;
        }
        $idxCheck = mysqli_query($db, "SHOW INDEX FROM `sabad` WHERE Key_name = 'idx_sabad_user'");
        if ($idxCheck && mysqli_num_rows($idxCheck) === 0) {
            mysqli_query($db, 'ALTER TABLE `sabad` ADD INDEX `idx_sabad_user` (`user_id`)');
        }
    });

    store_schema_run($db, 'sell.index', static function () use ($db): void {
        if (!store_table_exists($db, 'sell')) {
            return;
        }
        $idxSell = mysqli_query($db, "SHOW INDEX FROM `sell` WHERE Key_name = 'idx_sell_user_status'");
        if ($idxSell && mysqli_num_rows($idxSell) === 0) {
            mysqli_query($db, 'ALTER TABLE `sell` ADD INDEX `idx_sell_user_status` (`user_id`, `vazeyat`)');
        }
        $idxOrder = mysqli_query($db, "SHOW INDEX FROM `sell` WHERE Key_name = 'idx_sell_order_code'");
        if ($idxOrder && mysqli_num_rows($idxOrder) === 0) {
            mysqli_query($db, 'ALTER TABLE `sell` ADD INDEX `idx_sell_order_code` (`order_code`)');
        }
    });

    store_schema_run($db, 'payment_transactions', static function () use ($db): void {
        mysqli_query(
            $db,
            "CREATE TABLE IF NOT EXISTS `payment_transactions` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `order_code` VARCHAR(40) NOT NULL DEFAULT '',
                `user_id` INT(11) NOT NULL DEFAULT 0,
                `amount` INT(11) NOT NULL DEFAULT 0,
                `provider` VARCHAR(40) NOT NULL DEFAULT 'simulated',
                `provider_ref` VARCHAR(64) NOT NULL DEFAULT '',
                `status` VARCHAR(20) NOT NULL DEFAULT 'initiated',
                `created_at` VARCHAR(30) NOT NULL DEFAULT '',
                `verified_at` VARCHAR(30) NOT NULL DEFAULT '',
                PRIMARY KEY (`id`),
                KEY `idx_pay_ref` (`provider_ref`),
                KEY `idx_pay_order` (`order_code`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    });
}

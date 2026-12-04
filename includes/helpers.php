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
        $check = mysqli_query($db, "SHOW COLUMNS FROM `{$table}` LIKE 'stock'");
        if ($check && mysqli_num_rows($check) === 0) {
            mysqli_query($db, "ALTER TABLE `{$table}` ADD COLUMN `stock` INT(11) NOT NULL DEFAULT 100 AFTER `price`");
        }
    }

    $sellCols = [
        'order_code' => "ALTER TABLE `sell` ADD COLUMN `order_code` VARCHAR(40) NOT NULL DEFAULT '' AFTER `sell_id`",
        'unit_price' => "ALTER TABLE `sell` ADD COLUMN `unit_price` INT(11) NOT NULL DEFAULT 0 AFTER `tedad`",
        'line_total' => "ALTER TABLE `sell` ADD COLUMN `line_total` INT(11) NOT NULL DEFAULT 0 AFTER `unit_price`",
        'shipping_cost' => "ALTER TABLE `sell` ADD COLUMN `shipping_cost` INT(11) NOT NULL DEFAULT 0 AFTER `post`",
        'choice' => "ALTER TABLE `sell` ADD COLUMN `choice` VARCHAR(100) NOT NULL DEFAULT '' AFTER `vazeyat`",
    ];
    foreach ($sellCols as $col => $sql) {
        $check = mysqli_query($db, "SHOW COLUMNS FROM `sell` LIKE '{$col}'");
        if ($check && mysqli_num_rows($check) === 0) {
            mysqli_query($db, $sql);
        }
    }

    $sabadChoice = mysqli_query($db, "SHOW COLUMNS FROM `sabad` LIKE 'choice'");
    if ($sabadChoice && mysqli_num_rows($sabadChoice) === 0) {
        mysqli_query($db, "ALTER TABLE `sabad` ADD COLUMN `choice` VARCHAR(100) NOT NULL DEFAULT '' AFTER `tedad`");
    }

    $idxCheck = mysqli_query($db, "SHOW INDEX FROM `sabad` WHERE Key_name = 'idx_sabad_user'");
    if ($idxCheck && mysqli_num_rows($idxCheck) === 0) {
        mysqli_query($db, 'ALTER TABLE `sabad` ADD INDEX `idx_sabad_user` (`user_id`)');
    }
    $idxSell = mysqli_query($db, "SHOW INDEX FROM `sell` WHERE Key_name = 'idx_sell_user_status'");
    if ($idxSell && mysqli_num_rows($idxSell) === 0) {
        mysqli_query($db, 'ALTER TABLE `sell` ADD INDEX `idx_sell_user_status` (`user_id`, `vazeyat`)');
    }
    $idxOrder = mysqli_query($db, "SHOW INDEX FROM `sell` WHERE Key_name = 'idx_sell_order_code'");
    if ($idxOrder && mysqli_num_rows($idxOrder) === 0) {
        mysqli_query($db, 'ALTER TABLE `sell` ADD INDEX `idx_sell_order_code` (`order_code`)');
    }

    // Payment adapter persistence (simulated + future real gateways)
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
}

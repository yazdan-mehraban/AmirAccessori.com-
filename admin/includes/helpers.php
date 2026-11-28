<?php
declare(strict_types=1);

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

function admin_redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function admin_flash(string $type, string $message): void
{
    $_SESSION['admin_flash'] = ['type' => $type, 'message' => $message];
}

function admin_get_flash(): ?array
{
    if (empty($_SESSION['admin_flash'])) {
        return null;
    }
    $flash = $_SESSION['admin_flash'];
    unset($_SESSION['admin_flash']);
    return $flash;
}

function admin_format_price($price): string
{
    return number_format((int) $price) . ' تومان';
}

function admin_product_image_url(?string $filename): string
{
    $filename = trim((string) $filename);
    if ($filename === '') {
        return '';
    }
    // Stored as filename only; public path is /images/products/
    if (strpos($filename, 'http') === 0 || strpos($filename, '/') === 0 || strpos($filename, '../') === 0) {
        return $filename;
    }
    return '../images/products/' . rawurlencode($filename);
}

function admin_product_image_src(?string $filename): string
{
    $url = admin_product_image_url($filename);
    return $url !== '' ? $url : 'assets/img/placeholder.svg';
}

/**
 * Soft-delete check that works for both varchar and int del columns.
 */
function admin_active_del_sql(): string
{
    return "(del = 0 OR del = '0')";
}

function admin_count_active_products(mysqli $db): array
{
    $counts = [];
    $total = 0;
    foreach (admin_product_categories() as $table => $meta) {
        $sql = "SELECT COUNT(*) AS c FROM `{$table}` WHERE " . admin_active_del_sql();
        $res = mysqli_query($db, $sql);
        $row = mysqli_fetch_assoc($res);
        $c = (int) ($row['c'] ?? 0);
        $counts[$table] = $c;
        $total += $c;
    }
    return ['total' => $total, 'by_category' => $counts];
}

function admin_distinct_brands(mysqli $db, ?string $table = null): array
{
    $brands = [];
    $tables = $table && admin_is_valid_product_table($table)
        ? [$table]
        : array_keys(admin_product_categories());

    foreach ($tables as $t) {
        $sql = "SELECT DISTINCT brand FROM `{$t}` WHERE " . admin_active_del_sql() . " AND brand <> '' ORDER BY brand";
        $res = mysqli_query($db, $sql);
        while ($row = mysqli_fetch_assoc($res)) {
            $b = trim((string) $row['brand']);
            if ($b !== '') {
                $brands[$b] = true;
            }
        }
    }
    $list = array_keys($brands);
    natcasesort($list);
    return array_values($list);
}

/**
 * Fetch products across one or all categories with optional brand filter.
 *
 * @return list<array<string,mixed>>
 */
function admin_fetch_products(mysqli $db, ?string $table = null, ?string $brand = null, bool $includeDeleted = false): array
{
    $out = [];
    $tables = $table && admin_is_valid_product_table($table)
        ? [$table]
        : array_keys(admin_product_categories());

    foreach ($tables as $t) {
        $hasList = admin_category($t)['has_list'];
        $where = $includeDeleted ? '1=1' : admin_active_del_sql();
        $params = [];
        $types = '';
        if ($brand !== null && $brand !== '') {
            $where .= ' AND brand = ?';
            $types .= 's';
            $params[] = $brand;
        }
        $listCol = $hasList ? ', `list`' : ', NULL AS `list`';
        $sql = "SELECT id, title, brand, model, wat, makhzan{$listCol}, price, `%` AS discount, image, image2, del,
                       COALESCE(stock, 100) AS stock
                FROM `{$t}` WHERE {$where} ORDER BY id DESC";
        $stmt = mysqli_prepare($db, $sql);
        if ($types !== '') {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($res)) {
            $row['table'] = $t;
            $row['category_label'] = admin_category_label($t);
            $row['has_list'] = $hasList;
            $out[] = $row;
        }
        mysqli_stmt_close($stmt);
    }
    return $out;
}

function admin_get_product(mysqli $db, string $table, int $id): ?array
{
    if (!admin_is_valid_product_table($table)) {
        return null;
    }
    $hasList = admin_category($table)['has_list'];
    $listCol = $hasList ? ', `list`' : ', NULL AS `list`';
    $sql = "SELECT id, title, brand, model, wat, makhzan{$listCol}, price, `%` AS discount, image, image2, del,
                   COALESCE(stock, 100) AS stock
            FROM `{$table}` WHERE id = ? LIMIT 1";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
    if (!$row) {
        return null;
    }
    $row['table'] = $table;
    $row['category_label'] = admin_category_label($table);
    $row['has_list'] = $hasList;
    return $row;
}

function admin_ensure_price_audit_table(mysqli $db): void
{
    $sql = "CREATE TABLE IF NOT EXISTS `price_audit_log` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `operation_id` VARCHAR(36) NOT NULL,
        `admin_username` VARCHAR(100) NOT NULL DEFAULT '',
        `product_table` VARCHAR(40) NOT NULL,
        `product_id` INT(11) NOT NULL,
        `product_title` VARCHAR(100) NOT NULL DEFAULT '',
        `brand` VARCHAR(40) NOT NULL DEFAULT '',
        `old_price` INT(11) NOT NULL,
        `new_price` INT(11) NOT NULL,
        `operation_type` VARCHAR(40) NOT NULL,
        `adjustment_value` DECIMAL(12,2) NOT NULL DEFAULT 0,
        `created_at` DATETIME NOT NULL,
        PRIMARY KEY (`id`),
        KEY `idx_operation` (`operation_id`),
        KEY `idx_product` (`product_table`, `product_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    mysqli_query($db, $sql);
}

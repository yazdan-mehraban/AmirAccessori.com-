<?php
declare(strict_types=1);

function store_get_product(mysqli $db, string $table, int $id, bool $activeOnly = true): ?array
{
    if (!store_is_valid_product_table($table) || $id < 1) {
        return null;
    }
    $cat = store_category($table);
    $listCol = !empty($cat['has_list']) ? ', `list`' : ', NULL AS `list`';
    $stockCol = store_has_stock_column($db, $table) ? ', `stock`' : ', 100 AS `stock`';
    $where = 'id = ?';
    if ($activeOnly) {
        $where .= ' AND ' . store_active_del_sql();
    }
    $sql = "SELECT id, title, brand, model, wat, makhzan{$listCol}, price, `%` AS discount, image, image2, del{$stockCol}
            FROM `{$table}` WHERE {$where} LIMIT 1";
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
    $row['type'] = store_table_to_type($table);
    $row['category_label'] = store_category_label($table);
    $row['unit_price'] = store_product_unit_price((int) $row['price'], (int) $row['discount']);
    return $row;
}

function store_has_stock_column(mysqli $db, string $table): bool
{
    static $cache = [];
    if (isset($cache[$table])) {
        return $cache[$table];
    }
    if (!store_is_valid_product_table($table)) {
        return $cache[$table] = false;
    }
    $check = mysqli_query($db, "SHOW COLUMNS FROM `{$table}` LIKE 'stock'");
    return $cache[$table] = ($check && mysqli_num_rows($check) > 0);
}

/**
 * @return list<array<string,mixed>>
 */
function store_search_products(mysqli $db, string $query, int $limitPerTable = 6): array
{
    $query = trim($query);
    if ($query === '' || mb_strlen($query) < 2) {
        return [];
    }
    $like = '%' . $query . '%';
    $out = [];
    foreach (store_product_categories() as $table => $meta) {
        $sql = "SELECT id, title, brand, price, `%` AS discount, image
                FROM `{$table}`
                WHERE " . store_active_del_sql() . " AND (title LIKE ? OR brand LIKE ?)
                ORDER BY id DESC LIMIT ?";
        $stmt = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param($stmt, 'ssi', $like, $like, $limitPerTable);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($res)) {
            $row['table'] = $table;
            $row['type'] = $meta['type'];
            $row['category_label'] = $meta['label'];
            $row['unit_price'] = store_product_unit_price((int) $row['price'], (int) $row['discount']);
            $out[] = $row;
        }
        mysqli_stmt_close($stmt);
    }
    return $out;
}

/**
 * Shop listing with brand / sort / optional price range.
 *
 * @return array{items: list<array>, total: int}
 */
function store_list_products(
    mysqli $db,
    string $table,
    ?string $brand = null,
    string $sort = 'newest',
    ?int $minPrice = null,
    ?int $maxPrice = null,
    int $page = 1,
    int $perPage = 24
): array {
    if (!store_is_valid_product_table($table)) {
        return ['items' => [], 'total' => 0];
    }

    $where = [store_active_del_sql()];
    $types = '';
    $params = [];

    if ($brand !== null && $brand !== '') {
        $where[] = 'brand = ?';
        $types .= 's';
        $params[] = $brand;
    }
    if ($minPrice !== null && $minPrice > 0) {
        $where[] = 'price >= ?';
        $types .= 'i';
        $params[] = $minPrice;
    }
    if ($maxPrice !== null && $maxPrice > 0) {
        $where[] = 'price <= ?';
        $types .= 'i';
        $params[] = $maxPrice;
    }

    $whereSql = implode(' AND ', $where);
    switch ($sort) {
        case 'price_asc':
            $order = 'price ASC, id DESC';
            break;
        case 'price_desc':
            $order = 'price DESC, id DESC';
            break;
        case 'discount':
            $order = '`%` DESC, id DESC';
            break;
        case 'newest':
        default:
            $order = 'id DESC';
            break;
    }

    $countSql = "SELECT COUNT(*) AS c FROM `{$table}` WHERE {$whereSql}";
    $countStmt = mysqli_prepare($db, $countSql);
    if ($types !== '') {
        mysqli_stmt_bind_param($countStmt, $types, ...$params);
    }
    mysqli_stmt_execute($countStmt);
    $countRes = mysqli_stmt_get_result($countStmt);
    $total = (int) (mysqli_fetch_assoc($countRes)['c'] ?? 0);
    mysqli_stmt_close($countStmt);

    $page = max(1, $page);
    $perPage = max(1, min(60, $perPage));
    $offset = ($page - 1) * $perPage;

    $cat = store_category($table);
    $listCol = !empty($cat['has_list']) ? ', `list`' : ', NULL AS `list`';
    $stockCol = store_has_stock_column($db, $table) ? ', `stock`' : ', 100 AS `stock`';
    $sql = "SELECT id, title, brand, model, wat, makhzan{$listCol}, price, `%` AS discount, image, image2{$stockCol}
            FROM `{$table}` WHERE {$whereSql} ORDER BY {$order} LIMIT ? OFFSET ?";
    $types2 = $types . 'ii';
    $params2 = array_merge($params, [$perPage, $offset]);
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, $types2, ...$params2);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $items = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $row['table'] = $table;
        $row['type'] = store_table_to_type($table);
        $row['unit_price'] = store_product_unit_price((int) $row['price'], (int) $row['discount']);
        $items[] = $row;
    }
    mysqli_stmt_close($stmt);

    return ['items' => $items, 'total' => $total];
}

function store_decrement_stock(mysqli $db, string $table, int $productId, int $qty): void
{
    if (!store_has_stock_column($db, $table) || $qty < 1) {
        return;
    }
    $stmt = mysqli_prepare($db, "UPDATE `{$table}` SET stock = GREATEST(0, stock - ?) WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'ii', $qty, $productId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function store_increment_stock(mysqli $db, string $table, int $productId, int $qty): void
{
    if (!store_has_stock_column($db, $table) || $qty < 1) {
        return;
    }
    $stmt = mysqli_prepare($db, "UPDATE `{$table}` SET stock = stock + ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'ii', $qty, $productId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function store_status_consumes_stock(string $status): bool
{
    return in_array($status, ['پرداخت شده', 'در حال ارسال', 'تحویل شده'], true);
}

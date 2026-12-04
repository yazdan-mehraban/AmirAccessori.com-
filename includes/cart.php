<?php
declare(strict_types=1);

/**
 * Load cart lines for a user with live product pricing.
 *
 * @return array{items: list<array>, count: int, subtotal: int, discount_total: int, payable: int}
 */
function store_cart_totals(mysqli $db, int $userId): array
{
    $empty = [
        'items' => [],
        'count' => 0,
        'subtotal' => 0,
        'discount_total' => 0,
        'payable' => 0,
    ];
    if ($userId < 1) {
        return $empty;
    }

    $stmt = mysqli_prepare($db, 'SELECT sabad_id, user_id, product_id, tedad, miz, choice FROM sabad WHERE user_id = ? ORDER BY sabad_id DESC');
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $rows = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $rows[] = $row;
    }
    mysqli_stmt_close($stmt);

    $items = [];
    $subtotal = 0;
    $payable = 0;

    foreach ($rows as $row) {
        $table = (string) $row['miz'];
        if (!store_is_valid_product_table($table)) {
            continue;
        }
        $productId = (int) $row['product_id'];
        $qty = max(1, min(20, (int) $row['tedad']));
        $product = store_get_product($db, $table, $productId, true);
        if (!$product) {
            continue;
        }

        $listPrice = (int) $product['price'];
        $discount = (int) $product['discount'];
        $unit = store_product_unit_price($listPrice, $discount);
        $lineList = $listPrice * $qty;
        $lineFinal = $unit * $qty;
        $stock = isset($product['stock']) ? (int) $product['stock'] : 100;

        $items[] = [
            'sabad_id' => (int) $row['sabad_id'],
            'product_id' => $productId,
            'miz' => $table,
            'type' => store_table_to_type($table),
            'title' => (string) $product['title'],
            'image' => (string) $product['image'],
            'brand' => (string) $product['brand'],
            'choice' => (string) ($row['choice'] ?? ''),
            'tedad' => $qty,
            'list_price' => $listPrice,
            'unit_price' => $unit,
            'discount_percent' => $discount,
            'line_list' => $lineList,
            'line_final' => $lineFinal,
            'stock' => $stock,
            'available' => $stock >= $qty,
        ];

        $subtotal += $lineList;
        $payable += $lineFinal;
    }

    return [
        'items' => $items,
        'count' => count($items),
        'subtotal' => $subtotal,
        'discount_total' => max(0, $subtotal - $payable),
        'payable' => $payable,
    ];
}

function store_cart_update_qty(mysqli $db, int $userId, int $sabadId, int $qty): bool
{
    if ($userId < 1 || $sabadId < 1) {
        return false;
    }
    if ($qty < 1) {
        return store_cart_remove_item($db, $userId, $sabadId);
    }
    $qty = min(20, $qty);

    $stmt = mysqli_prepare($db, 'SELECT sabad_id, product_id, miz, tedad FROM sabad WHERE sabad_id = ? AND user_id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'ii', $sabadId, $userId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
    if (!$row) {
        return false;
    }

    $table = (string) $row['miz'];
    $product = store_get_product($db, $table, (int) $row['product_id'], true);
    if ($product && isset($product['stock'])) {
        $qty = min($qty, max(0, (int) $product['stock']));
        if ($qty < 1) {
            return store_cart_remove_item($db, $userId, $sabadId);
        }
    }

    $upd = mysqli_prepare($db, 'UPDATE sabad SET tedad = ? WHERE sabad_id = ? AND user_id = ?');
    mysqli_stmt_bind_param($upd, 'iii', $qty, $sabadId, $userId);
    $ok = mysqli_stmt_execute($upd);
    mysqli_stmt_close($upd);
    return $ok;
}

/**
 * Relative cart quantity change (+1 / -1). Reads current DB qty to avoid stale client races.
 */
function store_cart_adjust_qty(mysqli $db, int $userId, int $sabadId, int $delta): bool
{
    if ($userId < 1 || $sabadId < 1 || $delta === 0) {
        return false;
    }
    $delta = $delta > 0 ? 1 : -1;

    $stmt = mysqli_prepare($db, 'SELECT tedad FROM sabad WHERE sabad_id = ? AND user_id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'ii', $sabadId, $userId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
    if (!$row) {
        return false;
    }

    $next = (int) $row['tedad'] + $delta;
    return store_cart_update_qty($db, $userId, $sabadId, $next);
}

function store_cart_remove_item(mysqli $db, int $userId, int $sabadId): bool
{
    $stmt = mysqli_prepare($db, 'DELETE FROM sabad WHERE sabad_id = ? AND user_id = ?');
    mysqli_stmt_bind_param($stmt, 'ii', $sabadId, $userId);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function store_cart_clear(mysqli $db, int $userId): bool
{
    $stmt = mysqli_prepare($db, 'DELETE FROM sabad WHERE user_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

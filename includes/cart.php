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

/**
 * Add (or merge quantity into) a cart line. Single source of truth for sell.php + AJAX.
 *
 * @return array{ok:bool,error:?string,message:string,needs_option:bool,count:int,payable:int}
 */
function store_cart_add_item(
    mysqli $db,
    int $userId,
    int $productId,
    string $type,
    int $tedad = 1,
    string $choiceRaw = ''
): array {
    $emptyTotals = ['count' => 0, 'payable' => 0];
    $fail = static function (string $error, string $message, bool $needsOption = false) use ($emptyTotals): array {
        return [
            'ok' => false,
            'error' => $error,
            'message' => $message,
            'needs_option' => $needsOption,
            'count' => $emptyTotals['count'],
            'payable' => $emptyTotals['payable'],
        ];
    };

    if ($userId < 1) {
        return $fail('login', 'برای افزودن به سبد خرید ابتدا وارد شوید.');
    }

    $tedad = max(1, min(20, $tedad));
    $table = store_type_to_table($type);
    if ($table === '' || $productId < 1) {
        return $fail('invalid', 'محصول نامعتبر است.');
    }

    $product = store_get_product($db, $table, $productId, true);
    if (!$product) {
        return $fail('not_found', 'محصول یافت نشد.');
    }

    $stock = (int) ($product['stock'] ?? 100);
    if ($stock < 1) {
        return $fail('stock', 'این محصول موجود نیست.');
    }

    $choice = '';
    if (product_requires_option($table)) {
        $validation = product_validate_choice($db, $table, $productId, $choiceRaw);
        if (!$validation['ok']) {
            $options = product_parse_option_list((string) ($product['list'] ?? ''));
            $needsOption = count($options) > 0;
            return $fail('option', (string) $validation['error'], $needsOption);
        }
        $choice = (string) $validation['choice'];
    }

    $existingStmt = mysqli_prepare(
        $db,
        'SELECT sabad_id, tedad FROM sabad WHERE user_id = ? AND product_id = ? AND miz = ? AND choice = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($existingStmt, 'iiss', $userId, $productId, $table, $choice);
    mysqli_stmt_execute($existingStmt);
    $existingRes = mysqli_stmt_get_result($existingStmt);
    $existing = mysqli_fetch_assoc($existingRes);
    mysqli_stmt_close($existingStmt);

    if ($existing) {
        $newTedad = (int) $existing['tedad'] + $tedad;
        if ($newTedad > 20) {
            $newTedad = 20;
        }
        if ($newTedad > $stock) {
            $newTedad = $stock;
        }
        $sabadId = (int) $existing['sabad_id'];
        $updateStmt = mysqli_prepare($db, 'UPDATE sabad SET tedad = ? WHERE sabad_id = ? AND user_id = ?');
        mysqli_stmt_bind_param($updateStmt, 'iii', $newTedad, $sabadId, $userId);
        $ok = mysqli_stmt_execute($updateStmt);
        mysqli_stmt_close($updateStmt);
        if (!$ok) {
            return $fail('db', 'به‌روزرسانی سبد خرید ناموفق بود.');
        }
    } else {
        if ($tedad > $stock) {
            $tedad = $stock;
        }
        $insertStmt = mysqli_prepare(
            $db,
            'INSERT INTO sabad (user_id, product_id, tedad, miz, choice) VALUES (?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($insertStmt, 'iiiss', $userId, $productId, $tedad, $table, $choice);
        $ok = mysqli_stmt_execute($insertStmt);
        mysqli_stmt_close($insertStmt);
        if (!$ok) {
            return $fail('db', 'افزودن به سبد خرید ناموفق بود.');
        }
    }

    $totals = store_cart_totals($db, $userId);
    return [
        'ok' => true,
        'error' => null,
        'message' => 'محصول به سبد خرید اضافه شد.',
        'needs_option' => false,
        'count' => (int) $totals['count'],
        'payable' => (int) $totals['payable'],
    ];
}

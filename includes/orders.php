<?php
declare(strict_types=1);

function store_generate_order_code(): string
{
    return 'AA-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

/**
 * Create pending order lines from cart. Returns order_code or null.
 */
function store_create_order_from_cart(
    mysqli $db,
    int $userId,
    int $addressId,
    string $postMethod,
    string $sellDate
): ?string {
    $cart = store_cart_totals($db, $userId);
    if ($cart['count'] < 1) {
        return null;
    }

    foreach ($cart['items'] as $item) {
        if (!$item['available']) {
            return null;
        }
    }

    $shipping = store_shipping_cost($postMethod);
    $orderCode = store_generate_order_code();
    $status = 'در انتظار پرداخت';
    $uid = (string) $userId;
    $aid = (string) $addressId;

    mysqli_begin_transaction($db);
    try {
        // Remove previous unpaid lines for this user that match cart (avoid duplicates)
        $del = mysqli_prepare($db, "DELETE FROM sell WHERE user_id = ? AND vazeyat = 'در انتظار پرداخت'");
        mysqli_stmt_bind_param($del, 's', $uid);
        mysqli_stmt_execute($del);
        mysqli_stmt_close($del);

        $sellDateCol = store_sell_date_column($db);
        $insert = mysqli_prepare(
            $db,
            'INSERT INTO sell (order_code, user_id, product_id, miz, address_id, tedad, unit_price, line_total, post, shipping_cost, vazeyat, `'
            . $sellDateCol
            . '`, choice)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );

        foreach ($cart['items'] as $item) {
            $productId = (string) $item['product_id'];
            $miz = $item['miz'];
            $tedad = (int) $item['tedad'];
            $unit = (int) $item['unit_price'];
            $line = (int) $item['line_final'];
            $choice = (string) $item['choice'];
            mysqli_stmt_bind_param(
                $insert,
                'sssssiiisisss',
                $orderCode,
                $uid,
                $productId,
                $miz,
                $aid,
                $tedad,
                $unit,
                $line,
                $postMethod,
                $shipping,
                $status,
                $sellDate,
                $choice
            );
            if (!mysqli_stmt_execute($insert)) {
                throw new RuntimeException('order insert failed');
            }
        }
        mysqli_stmt_close($insert);
        mysqli_commit($db);
    } catch (Throwable $e) {
        mysqli_rollback($db);
        return null;
    }

    return $orderCode;
}

/**
 * Confirm order (manual payment / bank transfer path):
 * mark paid, decrement stock once, clear cart.
 */
function store_confirm_order(mysqli $db, int $userId, string $orderCode): bool
{
    $uid = (string) $userId;
    $stmt = mysqli_prepare(
        $db,
        "SELECT sell_id, product_id, miz, tedad FROM sell WHERE user_id = ? AND order_code = ? AND vazeyat = 'در انتظار پرداخت'"
    );
    mysqli_stmt_bind_param($stmt, 'ss', $uid, $orderCode);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $lines = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $lines[] = $row;
    }
    mysqli_stmt_close($stmt);

    if (!$lines) {
        return false;
    }

    $paid = 'پرداخت شده';
    mysqli_begin_transaction($db);
    try {
        $update = mysqli_prepare(
            $db,
            "UPDATE sell SET vazeyat = ? WHERE user_id = ? AND order_code = ? AND vazeyat = 'در انتظار پرداخت'"
        );
        mysqli_stmt_bind_param($update, 'sss', $paid, $uid, $orderCode);
        mysqli_stmt_execute($update);
        $affected = mysqli_stmt_affected_rows($update);
        mysqli_stmt_close($update);

        if ($affected < 1) {
            throw new RuntimeException('order already confirmed');
        }

        foreach ($lines as $line) {
            store_decrement_stock($db, (string) $line['miz'], (int) $line['product_id'], (int) $line['tedad']);
        }

        store_cart_clear($db, $userId);
        mysqli_commit($db);
    } catch (Throwable $e) {
        mysqli_rollback($db);
        return false;
    }

    $_SESSION['last_order_code'] = $orderCode;
    return true;
}

/**
 * @return list<array>
 */
function store_pending_order_lines(mysqli $db, int $userId): array
{
    $uid = (string) $userId;
    $stmt = mysqli_prepare(
        $db,
        "SELECT * FROM sell WHERE user_id = ? AND vazeyat = 'در انتظار پرداخت' ORDER BY sell_id DESC"
    );
    mysqli_stmt_bind_param($stmt, 's', $uid);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $rows = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $rows[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $rows;
}

function store_order_summary_from_lines(mysqli $db, array $lines): array
{
    $items = [];
    $payable = 0;
    $subtotal = 0;
    $shipping = 0;
    $orderCode = '';
    $post = '';

    foreach ($lines as $line) {
        $table = (string) $line['miz'];
        $product = store_get_product($db, $table, (int) $line['product_id'], false);
        $unit = (int) ($line['unit_price'] ?? 0);
        if ($unit < 1 && $product) {
            $unit = (int) $product['unit_price'];
        }
        $qty = (int) $line['tedad'];
        $lineTotal = (int) ($line['line_total'] ?? ($unit * $qty));
        $listPrice = $product ? (int) $product['price'] : $unit;
        $items[] = [
            'title' => $product ? (string) $product['title'] : 'محصول',
            'image' => $product ? (string) $product['image'] : '',
            'tedad' => $qty,
            'choice' => (string) ($line['choice'] ?? ''),
            'unit_price' => $unit,
            'line_total' => $lineTotal,
            'list_price' => $listPrice,
        ];
        $payable += $lineTotal;
        $subtotal += $listPrice * $qty;
        if ($orderCode === '' && !empty($line['order_code'])) {
            $orderCode = (string) $line['order_code'];
        }
        if ($post === '' && !empty($line['post'])) {
            $post = (string) $line['post'];
        }
        if ($shipping < 1 && isset($line['shipping_cost'])) {
            $shipping = (int) $line['shipping_cost'];
        }
    }

    if ($shipping < 1 && $post !== '') {
        $shipping = store_shipping_cost($post);
    }

    return [
        'items' => $items,
        'count' => count($items),
        'subtotal' => $subtotal,
        'discount_total' => max(0, $subtotal - $payable),
        'shipping' => $shipping,
        'payable' => $payable + $shipping,
        'goods_payable' => $payable,
        'order_code' => $orderCode,
        'post' => $post,
    ];
}

function store_allowed_order_statuses(): array
{
    return [
        'در انتظار پرداخت',
        'پرداخت شده',
        'در حال ارسال',
        'تحویل شده',
        'لغو شده',
    ];
}

/**
 * Adjust inventory when order status transitions between stock-consuming states.
 *
 * @param list<array{miz:string,product_id:int|string,tedad:int|string}> $lines
 */
function store_adjust_stock_for_status_change(mysqli $db, array $lines, string $fromStatus, string $toStatus): void
{
    $fromConsumes = store_status_consumes_stock($fromStatus);
    $toConsumes = store_status_consumes_stock($toStatus);
    if ($fromConsumes === $toConsumes) {
        return;
    }

    foreach ($lines as $line) {
        $table = (string) $line['miz'];
        $productId = (int) $line['product_id'];
        $qty = (int) $line['tedad'];
        if ($fromConsumes && !$toConsumes) {
            store_increment_stock($db, $table, $productId, $qty);
        } elseif (!$fromConsumes && $toConsumes) {
            store_decrement_stock($db, $table, $productId, $qty);
        }
    }
}

function store_update_order_status(mysqli $db, int $sellId, string $status): bool
{
    if ($sellId < 1 || !in_array($status, store_allowed_order_statuses(), true)) {
        return false;
    }

    $select = mysqli_prepare($db, 'SELECT sell_id, product_id, miz, tedad, vazeyat FROM sell WHERE sell_id = ? LIMIT 1');
    mysqli_stmt_bind_param($select, 'i', $sellId);
    mysqli_stmt_execute($select);
    $res = mysqli_stmt_get_result($select);
    $line = mysqli_fetch_assoc($res);
    mysqli_stmt_close($select);
    if (!$line) {
        return false;
    }

    $fromStatus = (string) $line['vazeyat'];
    if ($fromStatus === $status) {
        return true;
    }

    mysqli_begin_transaction($db);
    try {
        $stmt = mysqli_prepare($db, 'UPDATE sell SET vazeyat = ? WHERE sell_id = ?');
        mysqli_stmt_bind_param($stmt, 'si', $status, $sellId);
        mysqli_stmt_execute($stmt);
        $affected = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);
        if ($affected < 1) {
            throw new RuntimeException('status update failed');
        }
        store_adjust_stock_for_status_change($db, [$line], $fromStatus, $status);
        mysqli_commit($db);
        return true;
    } catch (Throwable $e) {
        mysqli_rollback($db);
        return false;
    }
}

function store_update_order_status_by_code(mysqli $db, string $orderCode, string $status): bool
{
    if ($orderCode === '' || !in_array($status, store_allowed_order_statuses(), true)) {
        return false;
    }

    $select = mysqli_prepare($db, 'SELECT sell_id, product_id, miz, tedad, vazeyat FROM sell WHERE order_code = ?');
    mysqli_stmt_bind_param($select, 's', $orderCode);
    mysqli_stmt_execute($select);
    $res = mysqli_stmt_get_result($select);
    $lines = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $lines[] = $row;
    }
    mysqli_stmt_close($select);
    if (!$lines) {
        return false;
    }

    $fromStatus = (string) $lines[0]['vazeyat'];
    if ($fromStatus === $status) {
        return true;
    }

    mysqli_begin_transaction($db);
    try {
        $stmt = mysqli_prepare($db, 'UPDATE sell SET vazeyat = ? WHERE order_code = ?');
        mysqli_stmt_bind_param($stmt, 'ss', $status, $orderCode);
        mysqli_stmt_execute($stmt);
        $affected = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);
        if ($affected < 1) {
            throw new RuntimeException('group status update failed');
        }
        store_adjust_stock_for_status_change($db, $lines, $fromStatus, $status);
        mysqli_commit($db);
        return true;
    } catch (Throwable $e) {
        mysqli_rollback($db);
        return false;
    }
}

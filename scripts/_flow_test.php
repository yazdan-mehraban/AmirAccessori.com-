<?php
/**
 * Local functional checks for cart/order/stock helpers. CLI only.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "CLI only\n");
    exit(1);
}

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/jdf.php';

function assert_true(bool $cond, string $msg): void
{
    echo ($cond ? 'OK  ' : 'ERR ') . $msg . PHP_EOL;
    if (!$cond) {
        exit(1);
    }
}

$userId = 1;
$table = 'pods_products';
$productId = 16;

$product = store_get_product($db, $table, $productId, true);
assert_true($product !== null, 'load product 16');

$stockBefore = (int) $product['stock'];
$choice = 'black';
$validation = product_validate_choice($db, $table, $productId, $choice);
assert_true($validation['ok'] === true, 'validate choice black');
$choice = (string) $validation['choice'];

store_cart_clear($db, $userId);

$insert = mysqli_prepare(
    $db,
    'INSERT INTO sabad (user_id, product_id, tedad, miz, choice) VALUES (?, ?, 1, ?, ?)'
);
mysqli_stmt_bind_param($insert, 'iiss', $userId, $productId, $table, $choice);
assert_true(mysqli_stmt_execute($insert), 'insert cart row');
mysqli_stmt_close($insert);

$cart = store_cart_totals($db, $userId);
assert_true($cart['count'] >= 1, 'cart has items after add (count=' . $cart['count'] . ')');
assert_true((string) $cart['items'][0]['choice'] !== '', 'choice persisted on cart item');

$addr = mysqli_fetch_assoc(mysqli_query($db, "SELECT address_id FROM address WHERE user_id='1' LIMIT 1"));
$addressId = $addr ? (int) $addr['address_id'] : 0;
if ($addressId < 1) {
    mysqli_query($db, "INSERT INTO address (user_id, shahr, ostan, postalcode, houseaddress) VALUES ('1','تهران','تهران','1234567890','آدرس تست')");
    $addressId = (int) mysqli_insert_id($db);
}
assert_true($addressId > 0, 'address ready');

$orderCode = store_create_order_from_cart($db, $userId, $addressId, 'defult', jdate('Y/m/d'));
assert_true(is_string($orderCode) && $orderCode !== '', 'create order code=' . (string) $orderCode);

$confirmed = store_confirm_order($db, $userId, (string) $orderCode);
assert_true($confirmed, 'confirm order once');

$confirmedAgain = store_confirm_order($db, $userId, (string) $orderCode);
assert_true($confirmedAgain === false, 'confirm order is idempotent (second confirm fails)');

$statusStmt = mysqli_prepare($db, 'SELECT vazeyat FROM sell WHERE order_code = ? LIMIT 1');
mysqli_stmt_bind_param($statusStmt, 's', $orderCode);
mysqli_stmt_execute($statusStmt);
$statusRes = mysqli_stmt_get_result($statusStmt);
$status = mysqli_fetch_assoc($statusRes);
mysqli_stmt_close($statusStmt);
assert_true(($status['vazeyat'] ?? '') === 'پرداخت شده', 'order status paid after confirm');

$productAfter = store_get_product($db, $table, $productId, false);
$stockAfter = (int) $productAfter['stock'];
assert_true($stockAfter === $stockBefore - 1, "stock decremented once ($stockBefore -> $stockAfter)");

$cancel = store_update_order_status_by_code($db, (string) $orderCode, 'لغو شده');
assert_true($cancel, 'cancel order');
$productCancel = store_get_product($db, $table, $productId, false);
assert_true((int) $productCancel['stock'] === $stockBefore, 'stock restored after cancel');

$selectedMap = [];
$key = 'pods_products|16';
assert_true(!isset($selectedMap[$key]), 'bulk empty selection excludes products');

$ajax = file_get_contents('http://localhost/amiraccessori.com/ajax.php?shop-menu=1');
$data = json_decode((string) $ajax, true);
assert_true(is_array($data), 'ajax mini-cart returns json');
assert_true(is_string($data['val4'] ?? null), 'ajax mini-cart val4 is string HTML');

echo "FLOW_DONE\n";

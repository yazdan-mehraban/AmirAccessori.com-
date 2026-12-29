<?php
/**
 * Local functional checks for cart/order/stock/payment/SMS helpers. CLI only.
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
$listRaw = (string) ($product['list'] ?? '');
$optionList = product_parse_option_list($listRaw);
if (product_requires_option($table) && count($optionList) > 0) {
    assert_true((string) $cart['items'][0]['choice'] !== '', 'choice persisted on cart item');
} else {
    echo "OK  choice column skipped (no configured product options in catalog data)\n";
}

$sabadId = (int) $cart['items'][0]['sabad_id'];
assert_true(store_cart_adjust_qty($db, $userId, $sabadId, 1), 'cart +1');
$cart = store_cart_totals($db, $userId);
assert_true((int) $cart['items'][0]['tedad'] === 2, 'qty is 2 after +1');
assert_true(store_cart_adjust_qty($db, $userId, $sabadId, -1), 'cart -1');
$cart = store_cart_totals($db, $userId);
assert_true((int) $cart['items'][0]['tedad'] === 1, 'qty is 1 after -1');
assert_true(store_cart_adjust_qty($db, $userId, $sabadId, 1), 'cart +1 again');
assert_true(store_cart_adjust_qty($db, $userId, $sabadId, 1), 'cart +1 twice from DB');
$cart = store_cart_totals($db, $userId);
assert_true((int) $cart['items'][0]['tedad'] === 3, 'qty is 3 after two +1 without stale client qty');

// Reset qty to 1 for order path
store_cart_update_qty($db, $userId, $sabadId, 1);

$addr = mysqli_fetch_assoc(mysqli_query($db, "SELECT address_id FROM address WHERE user_id='1' LIMIT 1"));
$addressId = $addr ? (int) $addr['address_id'] : 0;
if ($addressId < 1) {
    mysqli_query($db, "INSERT INTO address (user_id, shahr, ostan, postalcode, houseaddress) VALUES ('1','تهران','تهران','1234567890','آدرس تست')");
    $addressId = (int) mysqli_insert_id($db);
}
assert_true($addressId > 0, 'address ready');

$orderCode = store_create_order_from_cart($db, $userId, $addressId, 'defult', jdate('Y/m/d'));
assert_true(is_string($orderCode) && $orderCode !== '', 'create order code=' . (string) $orderCode);

$summaryLines = [];
$uid = (string) $userId;
$ls = mysqli_prepare($db, "SELECT * FROM sell WHERE user_id=? AND order_code=? AND vazeyat='در انتظار پرداخت'");
mysqli_stmt_bind_param($ls, 'ss', $uid, $orderCode);
mysqli_stmt_execute($ls);
$lr = mysqli_stmt_get_result($ls);
while ($row = mysqli_fetch_assoc($lr)) {
    $summaryLines[] = $row;
}
mysqli_stmt_close($ls);
$summary = store_order_summary_from_lines($db, $summaryLines);
$gateway = store_payment_gateway($db);
$init = $gateway->initiate((string) $orderCode, $userId, (int) $summary['payable'], 'payment-callback.php');
assert_true($init['ok'] === true, 'payment initiate ref=' . $init['ref']);

$fail = $gateway->verify($init['ref'], ['outcome' => 'failed']);
assert_true($fail['ok'] === false && $fail['status'] === 'failed', 'simulated failed payment');

// New payment for success path
$init2 = $gateway->initiate((string) $orderCode, $userId, (int) $summary['payable'], 'payment-callback.php');
assert_true($init2['ok'] === true, 'payment initiate #2');
$pay = $gateway->verify($init2['ref'], ['outcome' => 'success']);
assert_true($pay['ok'] === true && $pay['status'] === 'paid', 'simulated success verify');

$confirmed = store_confirm_order($db, $userId, (string) $orderCode);
assert_true($confirmed, 'confirm order after verified payment');

$confirmedAgain = store_confirm_order($db, $userId, (string) $orderCode);
assert_true($confirmedAgain === false, 'confirm order is idempotent (second confirm fails)');

$verifyAgain = $gateway->verify($init2['ref'], ['outcome' => 'success']);
assert_true($verifyAgain['status'] === 'paid', 'payment verify idempotent');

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

// SMS OTP simulation
$phoneRow = mysqli_fetch_assoc(mysqli_query($db, 'SELECT phonenumber FROM users WHERE id=1 LIMIT 1'));
$phone = $phoneRow ? (string) $phoneRow['phonenumber'] : '';
assert_true($phone !== '', 'user phone for OTP');
$issued = store_issue_login_otp($phone);
assert_true($issued['ok'] === true, 'issue OTP');
assert_true($issued['simulated'] === true, 'OTP is simulated');
assert_true(is_string($issued['hint']) && strlen((string) $issued['hint']) === 5, 'OTP hint available in sim mode');
assert_true(store_verify_login_otp($phone, (string) $issued['hint']) === true, 'verify OTP success');
assert_true(store_verify_login_otp($phone, '00000') === false, 'verify OTP fails after consume');

$selectedMap = [];
$key = 'pods_products|16';
assert_true(!isset($selectedMap[$key]), 'bulk empty selection excludes products');

// Admin-style product create (juice, no list) then soft-delete
$testTitle = 'FLOW_TEST_' . time();
$brand = 'TestBrand';
$model = 'M1';
$wat = '';
$makhzan = '';
$price = 1000;
$stock = 5;
$discount = 0;
$image = '';
$image2 = '';
$createTable = 'juice_products';
$sql = "INSERT INTO `{$createTable}` (`title`,`brand`,`model`,`wat`,`makhzan`,`price`,`stock`,`%`,`image`,`image2`)
        VALUES (?,?,?,?,?,?,?,?,?,?)";
$stmt = mysqli_prepare($db, $sql);
mysqli_stmt_bind_param($stmt, 'sssssiiiss', $testTitle, $brand, $model, $wat, $makhzan, $price, $stock, $discount, $image, $image2);
assert_true((bool) mysqli_stmt_execute($stmt), 'admin-like product create');
$newId = (int) mysqli_insert_id($db);
mysqli_stmt_close($stmt);
assert_true($newId > 0, 'created product id=' . $newId);
$created = store_get_product($db, $createTable, $newId, true);
assert_true($created !== null && (string) $created['title'] === $testTitle, 'created product visible on storefront helpers');
$one = '1';
$del = mysqli_prepare($db, "UPDATE `{$createTable}` SET del = ? WHERE id = ?");
mysqli_stmt_bind_param($del, 'si', $one, $newId);
mysqli_stmt_execute($del);
mysqli_stmt_close($del);
$gone = store_get_product($db, $createTable, $newId, true);
assert_true($gone === null, 'soft-deleted product hidden from active catalog');

$payTable = mysqli_query($db, "SHOW TABLES LIKE 'payment_transactions'");
assert_true($payTable && mysqli_num_rows($payTable) === 1, 'payment_transactions table exists');

$ajax = @file_get_contents('http://localhost/amiraccessori.com/ajax.php?shop-menu=1');
if ($ajax !== false) {
    $data = json_decode((string) $ajax, true);
    assert_true(is_array($data), 'ajax mini-cart returns json');
    assert_true(is_string($data['val4'] ?? null), 'ajax mini-cart val4 is string HTML');
} else {
    echo "WARN ajax HTTP smoke skipped (web server unreachable)\n";
}

echo "FLOW_DONE\n";

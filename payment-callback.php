<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

store_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    store_redirect('shopping-cart.php');
}

store_require_csrf();

$ref = trim((string) ($_POST['ref'] ?? ''));
$outcome = trim((string) ($_POST['outcome'] ?? ''));
$user = store_current_user();

$gateway = store_payment_gateway($db);
$result = $gateway->verify($ref, ['outcome' => $outcome]);

if ($result['ok'] && $result['status'] === 'paid') {
    $orderCode = (string) $result['order_code'];
    // Confirm only after gateway verification — never from success URL alone.
    if ($orderCode !== '' && store_confirm_order($db, $user['id'], $orderCode)) {
        unset($_SESSION['pending_order_code'], $_SESSION['pending_payment_ref']);
        store_redirect('successful-payment.php?order=' . urlencode($orderCode) . '&ref=' . urlencode($ref));
    }
    store_flash('error', 'تایید سفارش پس از پرداخت ممکن نشد.');
    store_redirect('failed-payment.php?order=' . urlencode($orderCode) . '&reason=confirm');
}

$orderCode = (string) ($result['order_code'] ?? '');
store_redirect(
    'failed-payment.php?order=' . urlencode($orderCode)
    . '&ref=' . urlencode($ref)
    . '&reason=' . urlencode((string) $result['status'])
);

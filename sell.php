<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$src = $isPost ? $_POST : $_GET;

if (!isset($src['product_id'])) {
    echo 'chizi nayumade';
    exit;
}

store_require_login();

if ($isPost) {
    store_require_csrf();
}

$productId = (int) $src['product_id'];
$tedad = isset($src['tedad']) ? (int) $src['tedad'] : 1;
$type = isset($src['type']) ? (string) $src['type'] : '';
$choiceRaw = isset($src['choice']) ? trim((string) $src['choice']) : '';

$result = store_cart_add_item($db, store_user_id(), $productId, $type, $tedad, $choiceRaw);

$redirect = 'product-details.php?id=' . $productId . '&type=' . urlencode($type);
if (!$result['ok']) {
    if ($result['error'] === 'not_found' || $result['error'] === 'invalid') {
        store_redirect('404.php');
    }
    store_redirect($redirect . '&option_error=' . urlencode($result['message']));
}

store_flash('success', $result['message']);
store_redirect($redirect);

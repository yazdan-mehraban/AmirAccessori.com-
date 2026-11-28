<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (!isset($_GET['product_id'])) {
    echo 'chizi nayumade';
    exit;
}

store_require_login();

$userId = store_user_id();
$productId = (int) $_GET['product_id'];
$tedad = isset($_GET['tedad']) ? (int) $_GET['tedad'] : 1;
$type = isset($_GET['type']) ? (string) $_GET['type'] : '';
$choiceRaw = isset($_GET['choice']) ? trim((string) $_GET['choice']) : '';

if ($tedad < 1) {
    $tedad = 1;
}
if ($tedad > 20) {
    $tedad = 20;
}

$table = store_type_to_table($type);
if ($table === '' || $productId < 1) {
    store_redirect('404.php');
}

$redirect = 'product-details.php?id=' . $productId . '&type=' . urlencode($type);

$product = store_get_product($db, $table, $productId, true);
if (!$product) {
    store_redirect('404.php');
}

$stock = (int) ($product['stock'] ?? 100);
if ($stock < 1) {
    store_redirect($redirect . '&option_error=' . urlencode('این محصول موجود نیست'));
}

$choice = '';
if (product_requires_option($table)) {
    $validation = product_validate_choice($db, $table, $productId, $choiceRaw);
    if (!$validation['ok']) {
        store_redirect($redirect . '&option_error=' . urlencode($validation['error']));
    }
    $choice = $validation['choice'];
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
    mysqli_stmt_execute($updateStmt);
    mysqli_stmt_close($updateStmt);
} else {
    if ($tedad > $stock) {
        $tedad = $stock;
    }
    $insertStmt = mysqli_prepare(
        $db,
        'INSERT INTO sabad (user_id, product_id, tedad, miz, choice) VALUES (?, ?, ?, ?, ?)'
    );
    mysqli_stmt_bind_param($insertStmt, 'iiiss', $userId, $productId, $tedad, $table, $choice);
    mysqli_stmt_execute($insertStmt);
    mysqli_stmt_close($insertStmt);
}

store_redirect($redirect);

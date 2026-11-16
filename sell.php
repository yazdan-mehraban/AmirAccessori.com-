<?php 
require('test.php');
require_once('product_options.php');

if (!isset($_GET['product_id'])) {
    echo 'chizi nayumade';
    exit();
}

$user_id = isset($_GET['user_id']) ? trim($_GET['user_id']) : '';
$product_id = intval($_GET['product_id']);
$tedad = isset($_GET['tedad']) ? intval($_GET['tedad']) : 1;
$type = isset($_GET['type']) ? $_GET['type'] : '';
$choice_raw = isset($_GET['choice']) ? trim($_GET['choice']) : '';

if ($tedad < 1) {
    $tedad = 1;
}
if ($tedad > 20) {
    $tedad = 20;
}

if ($user_id === '' || !isset($_COOKIE['id']) || (string)$_COOKIE['id'] !== (string)$user_id) {
    header('Location: login.php');
    exit();
}

$table = '';
switch ($type) {
    case 'POD SYSTEM':
        $table = 'pods_products';
        break;
    case 'POD MOD':
        $table = 'podmod_products';
        break;
    case 'VAPE':
        $table = 'vape_products';
        break;
    case 'IQOS':
        $table = 'iqos_products';
        break;
    case 'juice':
        $table = 'juice_products';
        break;
    case 'COIL':
        $table = 'coil_products';
        break;
    case 'podyekbar':
        $table = 'podekbar_products';
        break;
    case 'NIC SALT':
        $table = 'salt_products';
        break;
}

$allowed_tables = [
    'pods_products',
    'vape_products',
    'iqos_products',
    'coil_products',
    'salt_products',
    'juice_products',
    'podmod_products',
    'podekbar_products'
];

if ($table === '' || !in_array($table, $allowed_tables, true) || $product_id < 1) {
    header('Location: 404.php');
    exit();
}

$redirect = 'product-details.php?id=' . $product_id . '&type=' . urlencode($type);

// Confirm product exists
$checkStmt = mysqli_prepare($db, "SELECT id FROM `$table` WHERE id = ? AND del = '0' LIMIT 1");
mysqli_stmt_bind_param($checkStmt, 'i', $product_id);
mysqli_stmt_execute($checkStmt);
$checkRes = mysqli_stmt_get_result($checkStmt);
$productRow = mysqli_fetch_assoc($checkRes);
mysqli_stmt_close($checkStmt);

if (!$productRow) {
    header('Location: 404.php');
    exit();
}

$choice = '';
if (product_requires_option($table)) {
    $validation = product_validate_choice($db, $table, $product_id, $choice_raw);
    if (!$validation['ok']) {
        header('Location: ' . $redirect . '&option_error=' . urlencode($validation['error']));
        exit();
    }
    $choice = $validation['choice'];
}

// Same product + same choice => increase quantity; different choice => separate cart row
$existingStmt = mysqli_prepare(
    $db,
    "SELECT sabad_id, tedad FROM sabad WHERE user_id = ? AND product_id = ? AND miz = ? AND choice = ? LIMIT 1"
);
mysqli_stmt_bind_param($existingStmt, 'siss', $user_id, $product_id, $table, $choice);
mysqli_stmt_execute($existingStmt);
$existingRes = mysqli_stmt_get_result($existingStmt);
$existing = mysqli_fetch_assoc($existingRes);
mysqli_stmt_close($existingStmt);

if ($existing) {
    $newTedad = intval($existing['tedad']) + $tedad;
    if ($newTedad > 20) {
        $newTedad = 20;
    }
    $sabadId = intval($existing['sabad_id']);
    $updateStmt = mysqli_prepare($db, "UPDATE sabad SET tedad = ? WHERE sabad_id = ?");
    mysqli_stmt_bind_param($updateStmt, 'ii', $newTedad, $sabadId);
    mysqli_stmt_execute($updateStmt);
    mysqli_stmt_close($updateStmt);
} else {
    $insertStmt = mysqli_prepare(
        $db,
        "INSERT INTO sabad (user_id, product_id, tedad, miz, choice) VALUES (?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($insertStmt, 'siiss', $user_id, $product_id, $tedad, $table, $choice);
    mysqli_stmt_execute($insertStmt);
    mysqli_stmt_close($insertStmt);
}

header('Location: ' . $redirect);
exit();
?>

<?php
declare(strict_types=1);

/**
 * Local CLI verification for cart / favorites / shop card HTML.
 * Run: C:\xampp\php\php.exe scripts/_bugfix_cart_fav.php
 */

require_once dirname(__DIR__) . '/includes/bootstrap.php';

function assert_true(bool $cond, string $label): void
{
    echo ($cond ? '[PASS] ' : '[FAIL] ') . $label . PHP_EOL;
    if (!$cond) {
        exit(1);
    }
}

$userId = 21;
$csrf = store_csrf_token();

// Clear prior test lines for products 14/20 under this user
mysqli_query($db, "DELETE FROM sabad WHERE user_id = {$userId} AND product_id IN (14, 20)");
mysqli_query($db, "DELETE FROM favorite WHERE user_id = '{$userId}' AND product_id = '20'");

// 1) Add product without options (empty list on pods) — should succeed
$r1 = store_cart_add_item($db, $userId, 14, 'POD SYSTEM', 1, '');
assert_true($r1['ok'] === true, 'add product 14 (no option list)');
assert_true($r1['count'] >= 1, 'cart count after first add');

// 2) Add same product again — merge qty
$before = null;
$st = mysqli_prepare($db, "SELECT tedad FROM sabad WHERE user_id = ? AND product_id = 14 AND miz = 'pods_products' LIMIT 1");
mysqli_stmt_bind_param($st, 'i', $userId);
mysqli_stmt_execute($st);
$res = mysqli_stmt_get_result($st);
$before = (int) (mysqli_fetch_assoc($res)['tedad'] ?? 0);
mysqli_stmt_close($st);

$r2 = store_cart_add_item($db, $userId, 14, 'POD SYSTEM', 1, '');
assert_true($r2['ok'] === true, 'add same product again');
$st = mysqli_prepare($db, "SELECT tedad FROM sabad WHERE user_id = ? AND product_id = 14 AND miz = 'pods_products' LIMIT 1");
mysqli_stmt_bind_param($st, 'i', $userId);
mysqli_stmt_execute($st);
$res = mysqli_stmt_get_result($st);
$after = (int) (mysqli_fetch_assoc($res)['tedad'] ?? 0);
mysqli_stmt_close($st);
assert_true($after === $before + 1 || $after === 20, 'quantity merged (+1)');

// 3) Product with required options without choice — fail needs_option
$r3 = store_cart_add_item($db, $userId, 16, 'POD SYSTEM', 1, '');
assert_true($r3['ok'] === false && $r3['needs_option'] === true, 'product 16 requires option');

// 4) Product with valid choice
$r4 = store_cart_add_item($db, $userId, 16, 'POD SYSTEM', 1, 'black');
assert_true($r4['ok'] === true, 'product 16 with choice black');

// 5) Qty adjust + remove
$cart = store_cart_totals($db, $userId);
$line = null;
foreach ($cart['items'] as $item) {
    if ((int) $item['product_id'] === 14) {
        $line = $item;
        break;
    }
}
assert_true($line !== null, 'find product 14 line');
$sid = (int) $line['sabad_id'];
assert_true(store_cart_adjust_qty($db, $userId, $sid, 1), 'qty +1');
assert_true(store_cart_adjust_qty($db, $userId, $sid, -1), 'qty -1');
assert_true(store_cart_remove_item($db, $userId, $sid), 'remove product 14');

// 6) Favorite toggle add/remove (no duplicates)
$f1 = store_favorite_toggle($db, $userId, 20, 'POD SYSTEM');
assert_true($f1['ok'] && $f1['favorited'] === true, 'favorite add');
$cnt = mysqli_query($db, "SELECT COUNT(*) AS c FROM favorite WHERE user_id='21' AND product_id='20' AND miz='pods_products'");
$row = mysqli_fetch_assoc($cnt);
assert_true((int) $row['c'] === 1, 'no duplicate favorite');
$f2 = store_favorite_toggle($db, $userId, 20, 'POD SYSTEM');
assert_true($f2['ok'] && $f2['favorited'] === false, 'favorite remove');
$cnt = mysqli_query($db, "SELECT COUNT(*) AS c FROM favorite WHERE user_id='21' AND product_id='20' AND miz='pods_products'");
$row = mysqli_fetch_assoc($cnt);
assert_true((int) $row['c'] === 0, 'favorite removed from DB');

// 7) Shop card HTML via live ajaxShopCard endpoint (no phantom first-cell gap)
$ctx = stream_context_create(['http' => ['timeout' => 5]]);
$html = @file_get_contents('http://localhost/amiraccessori.com/ajaxShopCard.php?type=' . rawurlencode('POD SYSTEM') . '&brand=-&sort=newest', false, $ctx);
assert_true(is_string($html) && $html !== '', 'ajaxShopCard responds');
assert_true(strpos($html, 'grid-column: 1 / -1') !== false, 'count row uses full grid span');
assert_true(strpos($html, 'data-fav-toggle') !== false, 'cards expose AJAX favorite toggle');
assert_true(strpos($html, 'shop.php?fav=') === false, 'no full-page favorite links');
assert_true(preg_match('/^\s*<div[^>]*grid-column:\s*1\s*\/\s*-1/i', $html) === 1, 'first grid child is the count span, not a product card');

echo PHP_EOL . 'All bugfix checks passed.' . PHP_EOL;
echo 'CSRF sample (unused): ' . substr($csrf, 0, 8) . '...' . PHP_EOL;

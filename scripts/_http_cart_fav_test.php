<?php
declare(strict_types=1);

/**
 * HTTP-level test of AJAX cart add + favorite toggle with a real session.
 * Run: C:\xampp\php\php.exe scripts/_http_cart_fav_test.php
 */

$base = 'http://localhost/amiraccessori.com';
$cookie = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'aa_http_test_cookies.txt';
@unlink($cookie);

function req(string $url, string $cookie, array $opts = []): array
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
    curl_setopt($ch, CURLOPT_HEADER, true);
    if (!empty($opts['post'])) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $opts['post']);
    }
    $raw = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);
    return [
        'code' => $code,
        'headers' => substr((string) $raw, 0, $headerSize),
        'body' => substr((string) $raw, $headerSize),
    ];
}

function assert_true(bool $cond, string $label): void
{
    echo ($cond ? '[PASS] ' : '[FAIL] ') . $label . PHP_EOL;
    if (!$cond) {
        exit(1);
    }
}

// Seed session by hitting login flow: bootstrap auth via temporary PHP endpoint is heavy;
// instead issue a one-shot login script through CLI-generated session cookie.
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$stmt = mysqli_prepare($db, 'SELECT id, name, email, phonenumber, date, pass FROM users WHERE id = 21 LIMIT 1');
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
assert_true(!!$user, 'test user 21 exists');

// Create authenticated session file Apache can read is hard from CLI.
// Use an in-process login shim page.
$shim = dirname(__DIR__) . '/scripts/_tmp_login_shim.php';
register_shutdown_function(static function () use ($shim, $cookie): void {
    if (is_file($shim)) {
        @unlink($shim);
    }
    if (is_file($cookie)) {
        @unlink($cookie);
    }
});
file_put_contents($shim, '<?php
require_once __DIR__ . "/../includes/bootstrap.php";
$stmt = mysqli_prepare($db, "SELECT id, name, email, phonenumber, date, pass FROM users WHERE id = 21 LIMIT 1");
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
store_login_user($row, false);
header("Content-Type: application/json");
echo json_encode(["ok"=>true,"csrf"=>store_csrf_token(),"uid"=>store_user_id()], JSON_UNESCAPED_UNICODE);
');

$login = req($base . '/scripts/_tmp_login_shim.php', $cookie);
assert_true($login['code'] === 200, 'login shim HTTP 200');
$loginJson = json_decode($login['body'], true);
assert_true(!empty($loginJson['ok']) && !empty($loginJson['csrf']), 'login shim returns csrf');
$csrf = $loginJson['csrf'];

// Clear product 14 from cart first via DB for clean assert
mysqli_query($db, "DELETE FROM sabad WHERE user_id = 21 AND product_id = 14");

$add = req($base . '/ajax.php', $cookie, [
    'post' => http_build_query([
        'cart_add' => '1',
        'product_id' => 14,
        'type' => 'POD SYSTEM',
        'tedad' => 1,
        'choice' => '',
        'csrf_token' => $csrf,
    ]),
]);
$addJson = json_decode($add['body'], true);
assert_true($add['code'] === 200 && !empty($addJson['ok']), 'HTTP cart_add product 14');
assert_true(($addJson['count'] ?? 0) >= 1, 'HTTP cart count >= 1');

$addAgain = req($base . '/ajax.php', $cookie, [
    'post' => http_build_query([
        'cart_add' => '1',
        'product_id' => 14,
        'type' => 'POD SYSTEM',
        'tedad' => 1,
        'choice' => '',
        'csrf_token' => $csrf,
    ]),
]);
$addAgainJson = json_decode($addAgain['body'], true);
assert_true(!empty($addAgainJson['ok']), 'HTTP cart_add same product again');

$needOpt = req($base . '/ajax.php', $cookie, [
    'post' => http_build_query([
        'cart_add' => '1',
        'product_id' => 16,
        'type' => 'POD SYSTEM',
        'tedad' => 1,
        'choice' => '',
        'csrf_token' => $csrf,
    ]),
]);
$needOptJson = json_decode($needOpt['body'], true);
assert_true(empty($needOptJson['ok']) && !empty($needOptJson['needs_option']), 'HTTP cart_add requires option');

mysqli_query($db, "DELETE FROM favorite WHERE user_id = '21' AND product_id = '20'");
$fav1 = req($base . '/ajax.php', $cookie, [
    'post' => http_build_query([
        'favorite_toggle' => '1',
        'product_id' => 20,
        'type' => 'POD SYSTEM',
        'csrf_token' => $csrf,
    ]),
]);
$fav1Json = json_decode($fav1['body'], true);
assert_true(!empty($fav1Json['ok']) && !empty($fav1Json['favorited']), 'HTTP favorite add');

$fav2 = req($base . '/ajax.php', $cookie, [
    'post' => http_build_query([
        'favorite_toggle' => '1',
        'product_id' => 20,
        'type' => 'POD SYSTEM',
        'csrf_token' => $csrf,
    ]),
]);
$fav2Json = json_decode($fav2['body'], true);
assert_true(!empty($fav2Json['ok']) && empty($fav2Json['favorited']), 'HTTP favorite remove');

$menu = req($base . '/ajax.php?shop-menu=1', $cookie);
$menuJson = json_decode($menu['body'], true);
assert_true(($menuJson['login'] ?? 0) === 1, 'header mini-cart authenticated');
assert_true(strpos((string) ($menuJson['val4'] ?? ''), 'product') !== false || strpos((string) ($menuJson['val4'] ?? ''), 'عنوان') !== false || strpos((string) ($menuJson['val4'] ?? ''), 'grid') !== false, 'mini-cart has product markup');
assert_true(preg_match('/\d+/', strip_tags((string) ($menuJson['val3'] ?? ''))) === 1, 'badge count present');

@unlink($shim);
@unlink($cookie);
echo PHP_EOL . 'HTTP cart/favorite checks passed.' . PHP_EOL;

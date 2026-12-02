<?php
/**
 * Local smoke test — CLI only. Do not expose via web.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "CLI only\n");
    exit(1);
}

$base = 'http://localhost/amiraccessori.com';
$cookieJar = tempnam(sys_get_temp_dir(), 'aa_cookie_');
$errPat = '/Fatal error|Parse error|Warning:|Notice:|Deprecated:|Undefined variable|Undefined index|Uncaught/u';

function http_req(string $url, string $cookieJar, array $opts = []): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_COOKIEJAR => $cookieJar,
        CURLOPT_COOKIEFILE => $cookieJar,
        CURLOPT_HEADER => true,
        CURLOPT_TIMEOUT => 30,
    ]);
    if (!empty($opts['post'])) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $opts['post']);
    }
    $raw = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($raw === false) {
        return ['code' => 0, 'body' => '', 'headers' => '', 'error' => $err];
    }
    $parts = explode("\r\n\r\n", $raw, 2);
    if (count($parts) === 1) {
        $parts = explode("\n\n", $raw, 2);
    }
    return [
        'code' => $code,
        'headers' => $parts[0] ?? '',
        'body' => $parts[1] ?? '',
        'error' => '',
    ];
}

function report(string $label, array $res, string $errPat): void
{
    $hits = [];
    if (preg_match_all($errPat, $res['body'], $m)) {
        $hits = array_values(array_unique($m[0]));
    }
    $status = $hits ? 'ERR' : 'OK';
    echo sprintf(
        "%s  %-40s status=%d len=%d%s%s\n",
        $status,
        $label,
        $res['code'],
        strlen($res['body']),
        $hits ? ' hits=' . implode(',', $hits) : '',
        $res['error'] !== '' ? ' curl=' . $res['error'] : ''
    );
}

// --- Product detail / related pages ---
$pages = [
    'product-details pods' => "$base/product-details.php?id=14&type=" . urlencode('POD SYSTEM'),
    'product-details variant' => "$base/product-details.php?id=16&type=" . urlencode('POD SYSTEM'),
    'shop juice' => "$base/shop.php?type=juice",
    'shop coil' => "$base/shop.php?type=COIL",
    'podyekbar' => "$base/podyekbar.php",
    'dashboard-messages' => "$base/dashboard-messages.php",
    'sell.php public' => "$base/sell.php",
];
foreach ($pages as $label => $url) {
    report($label, http_req($url, $cookieJar), $errPat);
}

// --- Admin login ---
$loginPage = http_req("$base/admin/index.php", $cookieJar);
if (!preg_match('/name="csrf_token" value="([^"]+)"/', $loginPage['body'], $csrfMatch)) {
    echo "ERR  admin csrf token missing\n";
    exit(1);
}
$csrf = $csrfMatch[1];
$pass = getenv('AA_ADMIN_PASS') ?: '';
if ($pass === '') {
    // Local-only bootstrap: read from DB via includes
    require_once dirname(__DIR__) . '/includes/db.php';
    $row = mysqli_fetch_assoc(mysqli_query($db, 'SELECT pass FROM admin WHERE username = \'yazdan\' LIMIT 1'));
    $pass = (string) ($row['pass'] ?? '');
}
$login = http_req("$base/admin/index.php", $cookieJar, [
    'post' => http_build_query([
        'csrf_token' => $csrf,
        'username' => 'yazdan',
        'password' => $pass,
    ]),
]);
echo sprintf("OK  admin login response status=%d location_hint=%s\n", $login['code'], (strpos($login['headers'], 'home.php') !== false ? 'home.php' : 'none'));

$adminPages = [
    'admin home' => "$base/admin/home.php",
    'admin products' => "$base/admin/products.php",
    'admin product-form' => "$base/admin/product-form.php?table=juice_products",
    'admin sell' => "$base/admin/sell.php",
    'admin customers' => "$base/admin/customers.php",
    'admin bulk-prices' => "$base/admin/bulk-prices.php",
    'admin uploads' => "$base/admin/uploads.php",
];
foreach ($adminPages as $label => $url) {
    $res = http_req($url, $cookieJar);
    // follow one redirect if needed
    if ($res['code'] >= 300 && $res['code'] < 400 && preg_match('/Location:\s*(.+)/i', $res['headers'], $lm)) {
        $loc = trim($lm[1]);
        if (strpos($loc, 'http') !== 0) {
            $loc = rtrim($base, '/') . '/admin/' . ltrim($loc, '/');
        }
        $res = http_req($loc, $cookieJar);
    }
    report($label, $res, $errPat);
}

// --- Storefront user session via cookie migration ---
$userJar = tempnam(sys_get_temp_dir(), 'aa_user_');
// Seed legacy cookies that bootstrap_auth accepts
file_put_contents($userJar, "# Netscape HTTP Cookie File\nlocalhost\tFALSE\t/\tFALSE\t0\tid\t1\nlocalhost\tFALSE\t/\tFALSE\t0\tphonenumber\t09120494740\nlocalhost\tFALSE\t/\tFALSE\t0\tnamefull\tyazdan\n");

$userPages = [
    'user dashboard' => "$base/dashboard.php",
    'user favorites' => "$base/dashboard-favorite.php",
    'user address' => "$base/dashboard-address.php",
    'user orders' => "$base/dashboard-orders.php",
    'user account' => "$base/dashboard-account.php",
    'user cart' => "$base/shopping-cart.php",
    'user checkout' => "$base/checkout.php",
    'user ajax menu' => "$base/ajax.php?shop-menu=1",
];
foreach ($userPages as $label => $url) {
    $res = http_req($url, $userJar);
    if ($res['code'] >= 300 && $res['code'] < 400 && preg_match('/Location:\s*(.+)/i', $res['headers'], $lm)) {
        echo sprintf("REDIR %-40s status=%d to=%s\n", $label, $res['code'], trim($lm[1]));
        continue;
    }
    report($label, $res, $errPat);
}

@unlink($cookieJar);
@unlink($userJar);
echo "SMOKE_DONE\n";

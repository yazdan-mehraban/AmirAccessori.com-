<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

store_require_login();

$orderCode = trim((string) ($_GET['order'] ?? ($_SESSION['last_order_code'] ?? '')));
$ref = trim((string) ($_GET['ref'] ?? ''));
$paid = false;

if ($orderCode !== '') {
    $uid = (string) store_user_id();
    $stmt = mysqli_prepare(
        $db,
        "SELECT sell_id FROM sell WHERE user_id = ? AND order_code = ? AND vazeyat = 'پرداخت شده' LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, 'ss', $uid, $orderCode);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $paid = (bool) mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
}

if (!$paid) {
    store_redirect('failed-payment.php?order=' . urlencode($orderCode) . '&reason=unverified');
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>پرداخت موفق | امیر اکسسوری</title>
    <link rel="stylesheet" href="./styles/app.css">
    <link rel="stylesheet" href="./styles/site.css">
    <link rel="stylesheet" href="./swiper/swiper.css">
    <script>
        if (localStorage.theme === "dark" || (!("theme" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
            document.documentElement.classList.add("dark");
        } else {
            document.documentElement.classList.remove("dark");
        }
    </script>
</head>
<body>
<?php include('icons.php'); ?>
<?php include('header.php'); ?>
<?php include('mobile.php'); ?>
</header>

<main class="container h-screen lg:h-auto">
    <section class="flex flex-col items-center justify-center text-center gap-y-4 mt-16 mb-20">
        <svg class="size-16 text-green-500"><use href="#check-badge"></use></svg>
        <h1 class="font-DanaDemiBold text-2xl text-gray-800 dark:text-gray-100">پرداخت با موفقیت تایید شد</h1>
        <p class="text-gray-500">کد سفارش: <strong class="text-blue-600"><?= e($orderCode) ?></strong></p>
        <?php if ($ref !== ''): ?>
            <p class="text-sm text-gray-400">شناسه تراکنش: <?= e($ref) ?></p>
        <?php endif; ?>
        <p class="text-gray-500 max-w-lg">وضعیت سفارش «پرداخت شده» است و موجودی انبار به‌روز شد.</p>
        <div class="flex flex-wrap gap-3 justify-center mt-4">
            <a href="dashboard-orders.php" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">پیگیری سفارش</a>
            <a href="index.php" class="px-5 py-2 border border-gray-300 dark:border-white/20 rounded-lg">بازگشت به فروشگاه</a>
        </div>
    </section>
</main>

<?php include('footer.php'); ?>
<div class="overlay"></div>
<div class="search-overlay"></div>
<script src="./scripts/app.js"></script>
</body>
</html>

<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/jdf.php';

store_require_login();

$user = store_current_user();
$shamsy = jdate('l j F Y');
$orderCode = trim((string) ($_GET['order'] ?? ($_SESSION['pending_order_code'] ?? '')));

// Start simulated (or future real) payment — never marks order paid here.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['start_payment'])) {
    store_require_csrf();
    $code = trim((string) ($_POST['order_code'] ?? ''));
    $uid = (string) $user['id'];
    $stmt = mysqli_prepare(
        $db,
        "SELECT * FROM sell WHERE user_id = ? AND order_code = ? AND vazeyat = 'در انتظار پرداخت' ORDER BY sell_id ASC"
    );
    mysqli_stmt_bind_param($stmt, 'ss', $uid, $code);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $lines = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $lines[] = $row;
    }
    mysqli_stmt_close($stmt);

    if (!$lines) {
        store_flash('error', 'سفارش قابل پرداخت یافت نشد.');
        store_redirect('payment.php?order=' . urlencode($code));
    }

    $summary = store_order_summary_from_lines($db, $lines);
    $callback = 'payment-callback.php';
    $gateway = store_payment_gateway($db);
    $init = $gateway->initiate($code, $user['id'], (int) $summary['payable'], $callback);
    if (!$init['ok']) {
        store_flash('error', 'شروع پرداخت ممکن نشد.');
        store_redirect('payment.php?order=' . urlencode($code));
    }
    $_SESSION['pending_payment_ref'] = $init['ref'];
    store_redirect($init['redirect_url']);
}

$lines = [];
if ($orderCode !== '') {
    $uid = (string) $user['id'];
    $stmt = mysqli_prepare(
        $db,
        "SELECT * FROM sell WHERE user_id = ? AND order_code = ? AND vazeyat = 'در انتظار پرداخت' ORDER BY sell_id ASC"
    );
    mysqli_stmt_bind_param($stmt, 'ss', $uid, $orderCode);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $lines[] = $row;
    }
    mysqli_stmt_close($stmt);
}

if (!$lines) {
    $lines = store_pending_order_lines($db, $user['id']);
    if ($lines && $orderCode === '' && !empty($lines[0]['order_code'])) {
        $orderCode = (string) $lines[0]['order_code'];
    }
}

if (!$lines) {
    store_redirect('shopping-cart.php');
}

$summary = store_order_summary_from_lines($db, $lines);
$orderCode = $summary['order_code'] !== '' ? $summary['order_code'] : $orderCode;
$flash = store_get_flash();
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>پرداخت سفارش | امیر اکسسوری</title>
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

<main class="container">
    <nav class="flex mt-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li><a href="index.php" class="text-sm text-gray-700 dark:text-gray-400">صفحه اصلی</a></li>
            <li><a href="shopping-cart.php" class="ms-2 text-sm text-gray-700 dark:text-gray-400">سبد خرید</a></li>
            <li><span class="ms-2 text-sm text-gray-500">پرداخت</span></li>
        </ol>
    </nav>

    <?php if ($flash): ?>
        <p class="mt-4 text-red-500"><?= e($flash['message']) ?></p>
    <?php endif; ?>

    <section class="flex flex-col lg:flex-row justify-between items-start gap-4 mt-5">
        <div class="w-full lg:w-3/4 rounded-lg bg-white dark:bg-gray-800 shadow p-4 flex flex-col gap-y-6">
            <div>
                <h1 class="font-DanaDemiBold text-lg">خلاصه سفارش</h1>
                <p class="text-sm text-gray-500 mt-1">کد سفارش: <strong><?= e($orderCode) ?></strong></p>
                <p class="text-sm text-gray-500"><?= e($shamsy) ?></p>
                <p class="text-sm text-gray-500 mt-1">ارسال: <?= e(store_shipping_label($summary['post'])) ?></p>
            </div>

            <?php foreach ($summary['items'] as $item): ?>
                <div class="flex flex-col sm:flex-row gap-4 border-b border-gray-100 dark:border-white/10 pb-4">
                    <?php if ($item['image'] !== ''): ?>
                        <img src="./images/products/<?= e($item['image']) ?>" class="w-36 h-20 object-cover rounded" alt="<?= e($item['title']) ?>">
                    <?php endif; ?>
                    <ul class="font-DanaMedium text-gray-600 dark:text-gray-200 space-y-1">
                        <li><?= e($item['title']) ?></li>
                        <li>تعداد: <?= (int) $item['tedad'] ?></li>
                        <?php if ($item['choice'] !== ''): ?>
                            <li>گزینه: <?= e($item['choice']) ?></li>
                        <?php endif; ?>
                        <li>مبلغ: <?= number_format($item['line_total']) ?> تومان</li>
                    </ul>
                </div>
            <?php endforeach; ?>

            <div class="rounded-lg bg-slate-50 dark:bg-gray-900 p-4 text-sm text-gray-600 dark:text-gray-300">
                <p class="font-DanaMedium text-gray-800 dark:text-gray-100 mb-2">درگاه پرداخت</p>
                <p>پرداخت از طریق درگاه شبیه‌سازی‌شده انجام می‌شود. سفارش فقط پس از تایید موفق تراکنش به «پرداخت شده» تغییر می‌کند — باز کردن صفحه موفقیت به‌تنهایی کافی نیست.</p>
            </div>
        </div>

        <div class="w-full lg:w-1/4 lg:sticky top-5 flex flex-col gap-y-4 rounded-lg bg-white dark:bg-gray-800 shadow p-4">
            <ul class="space-y-6">
                <li class="flex justify-between"><span>قیمت کالاها (<?= (int) $summary['count'] ?>)</span><span><?= number_format($summary['subtotal']) ?> تومان</span></li>
                <li class="flex justify-between text-red-500"><span>تخفیف</span><span><?= number_format($summary['discount_total']) ?> تومان</span></li>
                <li class="flex justify-between"><span>هزینه ارسال</span><span><?= number_format($summary['shipping']) ?> تومان</span></li>
                <li class="flex justify-between border-t-2 border-dashed border-gray-400 pt-6 font-DanaDemiBold">
                    <span>مبلغ نهایی</span>
                    <span><?= number_format($summary['payable']) ?> تومان</span>
                </li>
            </ul>

            <form method="post" action="payment.php">
                <?= store_csrf_field() ?>
                <input type="hidden" name="order_code" value="<?= e($orderCode) ?>">
                <input type="hidden" name="start_payment" value="1">
                <button type="submit"
                    class="w-full mt-2 flex items-center gap-x-1 justify-center bg-blue-500 text-white hover:bg-blue-600 transition-all rounded-lg shadow py-2">
                    ورود به درگاه پرداخت
                    <svg class="w-5 h-5"><use href="#shopping-bag"></use></svg>
                </button>
            </form>
            <a href="checkout.php" class="text-center text-sm text-gray-500 hover:text-blue-500">بازگشت و ویرایش آدرس</a>
        </div>
    </section>
</main>

<?php include('footer.php'); ?>
<div class="overlay"></div>
<div class="search-overlay"></div>
<script src="./scripts/app.js"></script>
</body>
</html>

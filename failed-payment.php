<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$orderCode = trim((string) ($_GET['order'] ?? ''));
$ref = trim((string) ($_GET['ref'] ?? ''));
$reason = trim((string) ($_GET['reason'] ?? 'failed'));

switch ($reason) {
    case 'cancelled':
        $reasonLabel = 'پرداخت توسط شما لغو شد.';
        break;
    case 'failed':
        $reasonLabel = 'پرداخت ناموفق بود.';
        break;
    case 'unverified':
        $reasonLabel = 'تراکنش تایید نشده است.';
        break;
    case 'confirm':
        $reasonLabel = 'پرداخت ثبت شد اما تایید سفارش با خطا مواجه شد.';
        break;
    default:
        $reasonLabel = 'پرداخت تکمیل نشد.';
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>پرداخت ناموفق | امیر اکسسوری</title>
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
    <section class="flex flex-col items-center justify-center text-center gap-y-4 mt-16 mb-20">
        <svg class="size-16 text-red-500"><use href="#x-mark"></use></svg>
        <h1 class="font-DanaDemiBold text-2xl text-gray-800 dark:text-gray-100">پرداخت انجام نشد</h1>
        <p class="text-gray-500"><?= e($reasonLabel) ?></p>
        <?php if ($orderCode !== ''): ?>
            <p class="text-sm text-gray-400">کد سفارش: <?= e($orderCode) ?></p>
        <?php endif; ?>
        <?php if ($ref !== ''): ?>
            <p class="text-sm text-gray-400">شناسه تراکنش: <?= e($ref) ?></p>
        <?php endif; ?>
        <div class="flex flex-wrap gap-3 justify-center mt-4">
            <?php if ($orderCode !== ''): ?>
                <a href="payment.php?order=<?= e(urlencode($orderCode)) ?>" class="px-5 py-2 bg-blue-600 text-white rounded-lg">تلاش مجدد</a>
            <?php endif; ?>
            <a href="shopping-cart.php" class="px-5 py-2 border border-gray-300 dark:border-white/20 rounded-lg">سبد خرید</a>
        </div>
    </section>
</main>

<?php include('footer.php'); ?>
<div class="overlay"></div>
<div class="search-overlay"></div>
<script src="./scripts/app.js"></script>
</body>
</html>

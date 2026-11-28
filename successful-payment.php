<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$orderCode = trim((string) ($_GET['order'] ?? ($_SESSION['last_order_code'] ?? '')));
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ثبت موفق سفارش | امیر اکسسوری</title>
    <link rel="stylesheet" href="./styles/app.css">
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
        <svg class="size-16 text-green-500"><use href="#check-circle"></use></svg>
        <h1 class="font-DanaDemiBold text-2xl text-gray-800 dark:text-gray-100">سفارش شما با موفقیت ثبت شد</h1>
        <?php if ($orderCode !== ''): ?>
            <p class="text-gray-500">کد سفارش: <strong class="text-blue-600"><?= e($orderCode) ?></strong></p>
        <?php endif; ?>
        <p class="text-gray-500 max-w-lg">سفارش در وضعیت «در انتظار پرداخت» است. پس از تایید پرداخت توسط فروشگاه، پردازش و ارسال انجام می‌شود.</p>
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

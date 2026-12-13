<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

store_require_login();

$ref = trim((string) ($_GET['ref'] ?? ''));
$callback = trim((string) ($_GET['callback'] ?? 'payment-callback.php'));
if ($ref === '') {
    store_redirect('shopping-cart.php');
}

$stmt = mysqli_prepare(
    $db,
    'SELECT order_code, amount, status FROM payment_transactions WHERE provider_ref = ? AND user_id = ? LIMIT 1'
);
$userId = store_user_id();
mysqli_stmt_bind_param($stmt, 'si', $ref, $userId);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$txn = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$txn) {
    store_flash('error', 'تراکنش یافت نشد.');
    store_redirect('shopping-cart.php');
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>درگاه شبیه‌سازی‌شده | امیر اکسسوری</title>
    <link rel="stylesheet" href="./styles/app.css">
    <link rel="stylesheet" href="./styles/site.css">
    <script>
        if (localStorage.theme === "dark" || (!("theme" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
            document.documentElement.classList.add("dark");
        } else {
            document.documentElement.classList.remove("dark");
        }
    </script>
</head>
<body class="bg-slate-100 dark:bg-gray-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-xl shadow p-6 space-y-4">
        <p class="text-xs uppercase tracking-wide text-amber-600">SIMULATED PAYMENT GATEWAY</p>
        <h1 class="font-DanaDemiBold text-xl text-gray-800 dark:text-gray-100">پرداخت آزمایشی</h1>
        <p class="text-sm text-gray-500">کد سفارش: <strong><?= e((string) $txn['order_code']) ?></strong></p>
        <p class="text-sm text-gray-500">مبلغ: <strong><?= number_format((int) $txn['amount']) ?> تومان</strong></p>
        <p class="text-sm text-gray-500">شناسه تراکنش: <code><?= e($ref) ?></code></p>
        <p class="text-xs text-gray-400">این صفحه جایگزین درگاه واقعی است. نتیجه فقط از طریق callback و verify ثبت می‌شود.</p>

        <form method="post" action="<?= e($callback) ?>" class="space-y-2 pt-2">
            <?= store_csrf_field() ?>
            <input type="hidden" name="ref" value="<?= e($ref) ?>">
            <button name="outcome" value="success" class="w-full py-2 rounded-lg bg-green-600 text-white">پرداخت موفق</button>
            <button name="outcome" value="failed" class="w-full py-2 rounded-lg bg-red-600 text-white">پرداخت ناموفق</button>
            <button name="outcome" value="cancelled" class="w-full py-2 rounded-lg bg-gray-500 text-white">انصراف</button>
        </form>
    </div>
</body>
</html>

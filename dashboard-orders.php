<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
store_require_login();

$userId = store_user_id();
$uid = (string) $userId;

$stmt = mysqli_prepare($db, 'SELECT * FROM sell WHERE user_id = ? ORDER BY sell_id DESC');
mysqli_stmt_bind_param($stmt, 's', $uid);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$orders = [];
while ($row = mysqli_fetch_assoc($res)) {
    $table = (string) $row['miz'];
    $product = store_is_valid_product_table($table)
        ? store_get_product($db, $table, (int) $row['product_id'], false)
        : null;
    $unit = (int) ($row['unit_price'] ?? 0);
    if ($unit < 1 && $product) {
        $unit = (int) $product['unit_price'];
    }
    $orders[] = [
        'title' => $product ? (string) $product['title'] : 'محصول',
        'image' => $product ? (string) $product['image'] : '',
        'date' => (string) ($row['sell_date'] ?? $row['date'] ?? ''),
        'price' => $unit,
        'tedad' => (int) $row['tedad'],
        'situation' => (string) $row['vazeyat'],
        'choice' => (string) ($row['choice'] ?? ''),
        'order_code' => (string) ($row['order_code'] ?? ''),
        'line_total' => (int) ($row['line_total'] ?? ($unit * (int) $row['tedad'])),
    ];
}
mysqli_stmt_close($stmt);
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>سفارش‌های من | امیر اکسسوری</title>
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
<?php include('sidemenu.php'); ?>

<div class="flex flex-col shadow rounded-lg p-4 dark:bg-gray-800 bg-white mt-5 lg:mt-0">
    <span class="flex items-center gap-x-2">
        <img src="./images/svg/status-delivered.svg" class="w-10" alt="">
        <h2 class="font-DanaMedium text-lg">سفارش‌های من</h2>
    </span>
    <div class="relative mt-5 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
        <table class="w-full text-sm text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 bg-gray-100 dark:bg-gray-900 dark:text-gray-200">
                <tr>
                    <th class="px-6 py-3.5">نام محصول</th>
                    <th class="px-6 py-3.5">کد سفارش</th>
                    <th class="px-6 py-3.5">تاریخ</th>
                    <th class="px-6 py-3.5">مبلغ</th>
                    <th class="px-6 py-3.5">تعداد</th>
                    <th class="px-6 py-3.5">وضعیت</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$orders): ?>
                <tr><td colspan="6" class="px-6 py-8 text-center">هنوز سفارشی ثبت نشده است.</td></tr>
            <?php else: ?>
                <?php foreach ($orders as $item):
                    $situation = $item['situation'];
                    if ($situation === 'در انتظار پرداخت') {
                        $class = 'px-6 py-5 text-yellow-500 font-DanaDemiBold';
                    } elseif ($situation === 'لغو شده') {
                        $class = 'px-6 py-5 text-red-500 font-DanaDemiBold';
                    } elseif ($situation === 'پرداخت شده' || $situation === 'تحویل شده') {
                        $class = 'px-6 py-5 text-green-500 font-DanaDemiBold';
                    } else {
                        $class = 'px-6 py-5 text-blue-500 font-DanaDemiBold';
                    }
                    $choiceHtml = $item['choice'] !== ''
                        ? '<span class="block text-xs text-gray-400 mt-1">گزینه: ' . e($item['choice']) . '</span>'
                        : '';
                ?>
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4 font-DanaMedium text-gray-800 dark:text-gray-100">
                            <div class="flex items-center gap-x-3">
                                <?php if ($item['image'] !== ''): ?>
                                    <img src="./images/products/<?= e($item['image']) ?>" class="w-12 h-12 object-cover rounded" alt="">
                                <?php endif; ?>
                                <span><?= e($item['title']) ?><?= $choiceHtml ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4"><?= e($item['order_code']) ?></td>
                        <td class="px-6 py-4"><?= e($item['date']) ?></td>
                        <td class="px-6 py-4"><?= number_format($item['line_total']) ?> تومان</td>
                        <td class="px-6 py-4"><?= (int) $item['tedad'] ?></td>
                        <td class="<?= $class ?>"><?= e($situation) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('footer.php'); ?>
<div class="overlay"></div>
<div class="search-overlay"></div>
<script src="./scripts/app.js"></script>
</body>
</html>

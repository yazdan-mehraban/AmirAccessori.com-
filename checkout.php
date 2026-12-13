<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/jdf.php';

store_require_login();

$date = jdate('Y/m/d');
$shamsy = jdate('l j F Y');
$user = store_current_user();
$cart = store_cart_totals($db, $user['id']);

if ($cart['count'] < 1) {
    store_redirect('shopping-cart.php');
}

$message = '<p class="text-gray-500 dark:text-gray-400 font-DanaMedium mt-4 mb-8 text-sm lg:text-base">لطفاً اطلاعات خود را به‌درستی وارد کنید.</p>';
$selectedPost = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    store_require_csrf();

    $namefull = trim((string) ($_POST['namefull'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $postalcode = trim((string) ($_POST['postalcode'] ?? ''));
    $shahr = trim((string) ($_POST['shahr'] ?? ''));
    $ostan = trim((string) ($_POST['ostan'] ?? ''));
    $address = trim((string) ($_POST['address'] ?? ''));
    $post = trim((string) ($_POST['post'] ?? ''));
    $selectedPost = $post;

    if ($namefull === '' || $phone === '' || $postalcode === '' || $shahr === '' || $ostan === '' || $address === '' || $post === '') {
        $message = '<p class="text-red-500 font-DanaMedium mt-4 mb-8 text-sm">تمام موارد الزامی باید پر شوند.</p>';
    } elseif ($namefull !== $user['name']) {
        $message = '<p class="text-red-500 font-DanaMedium mt-4 mb-8 text-sm">نام واردشده با حساب کاربری شما یکسان نیست.</p>';
    } elseif ($phone !== $user['phone']) {
        $message = '<p class="text-red-500 font-DanaMedium mt-4 mb-8 text-sm">شماره موبایل با حساب کاربری شما یکسان نیست.</p>';
    } elseif (!in_array($post, ['snap', 'pishtaz', 'defult'], true)) {
        $message = '<p class="text-red-500 font-DanaMedium mt-4 mb-8 text-sm">نوع ارسال نامعتبر است.</p>';
    } else {
        $unavailable = false;
        foreach ($cart['items'] as $item) {
            if (!$item['available']) {
                $unavailable = true;
                break;
            }
        }
        if ($unavailable) {
            $message = '<p class="text-red-500 font-DanaMedium mt-4 mb-8 text-sm">برخی کالاها موجودی کافی ندارند. سبد خرید را بررسی کنید.</p>';
        } else {
            $uid = (string) $user['id'];
            $addressId = 0;

            $find = mysqli_prepare(
                $db,
                'SELECT address_id FROM address WHERE user_id = ? AND shahr = ? AND ostan = ? AND postalcode = ? AND houseaddress = ? LIMIT 1'
            );
            mysqli_stmt_bind_param($find, 'sssss', $uid, $shahr, $ostan, $postalcode, $address);
            mysqli_stmt_execute($find);
            $ares = mysqli_stmt_get_result($find);
            if ($arow = mysqli_fetch_assoc($ares)) {
                $addressId = (int) $arow['address_id'];
            }
            mysqli_stmt_close($find);

            if ($addressId < 1) {
                $ins = mysqli_prepare(
                    $db,
                    'INSERT INTO address (user_id, shahr, ostan, postalcode, houseaddress) VALUES (?, ?, ?, ?, ?)'
                );
                mysqli_stmt_bind_param($ins, 'sssss', $uid, $shahr, $ostan, $postalcode, $address);
                mysqli_stmt_execute($ins);
                $addressId = (int) mysqli_insert_id($db);
                mysqli_stmt_close($ins);
            }

            $orderCode = store_create_order_from_cart($db, $user['id'], $addressId, $post, $date);
            if ($orderCode) {
                $_SESSION['pending_order_code'] = $orderCode;
                store_redirect('payment.php?order=' . urlencode($orderCode));
            }
            $message = '<p class="text-red-500 font-DanaMedium mt-4 mb-8 text-sm">ثبت سفارش ممکن نشد. دوباره تلاش کنید.</p>';
        }
    }
}

$shippingPreview = $selectedPost !== '' ? store_shipping_cost($selectedPost) : 0;
$i = $cart['count'];
$total_price = $cart['subtotal'];
$total_takhfif = $cart['discount_total'];
$total_final = $cart['payable'] + $shippingPreview;
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>تکمیل سفارش | امیر اکسسوری</title>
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
            <li><a href="index.php" class="inline-flex items-center text-sm gap-x-1 text-gray-700 hover:text-blue-600 dark:text-gray-400">صفحه اصلی</a></li>
            <li><a href="shopping-cart.php" class="ms-2 text-sm text-gray-700 hover:text-blue-600 dark:text-gray-400">سبد خرید</a></li>
            <li><span class="ms-2 text-sm text-gray-500 dark:text-gray-400">آدرس و زمان ارسال</span></li>
        </ol>
    </nav>

    <section class="flex flex-col lg:flex-row justify-between items-start gap-4 mt-5">
        <div class="w-full lg:w-3/4 flex flex-col gap-y-4 child:rounded-lg child:bg-white child:dark:bg-gray-800 child:shadow child:p-4">
            <div class="w-full flex flex-col">
                <span class="flex items-center gap-x-2">
                    <a href="shopping-cart.php"><svg class="size-5"><use href="#arrow-right"></use></svg></a>
                    <p class="font-DanaDemiBold text-lg">آدرس و زمان ارسال</p>
                </span>
                <?= $message ?>
                <form class="w-full grid grid-cols-12 gap-4" action="checkout.php" method="post">
                    <?= store_csrf_field() ?>
                    <input type="text" name="namefull" required value="<?= e($user['name']) ?>" placeholder="نام و نام خانوادگی*"
                        class="col-span-6 block w-full py-1.5 px-3 text-base dark:bg-gray-900 bg-slate-100 rounded-md h-11">
                    <input type="text" name="ostan" required placeholder="استان*"
                        class="col-span-6 block w-full py-1.5 px-3 text-base dark:bg-gray-900 bg-slate-100 rounded-md h-11">
                    <input type="text" name="shahr" required placeholder="شهر*"
                        class="col-span-6 block w-full py-1.5 px-3 text-base dark:bg-gray-900 bg-slate-100 rounded-md h-11">
                    <input type="text" name="address" required placeholder="آدرس*"
                        class="col-span-12 block w-full py-1.5 px-3 text-base dark:bg-gray-900 bg-slate-100 rounded-md h-11">
                    <input type="text" name="phone" required value="<?= e($user['phone']) ?>" placeholder="تلفن*"
                        class="col-span-6 block w-full py-1.5 px-3 text-base dark:bg-gray-900 bg-slate-100 rounded-md h-11">
                    <input type="text" name="postalcode" required placeholder="کد پستی*"
                        class="col-span-6 block w-full py-1.5 px-3 text-base dark:bg-gray-900 bg-slate-100 rounded-md h-11">
                    <input type="text" name="detail" placeholder="توضیحات (اختیاری)"
                        class="col-span-12 block w-full py-1.5 px-3 text-base dark:bg-gray-900 bg-slate-100 rounded-md h-11">

                    <div class="col-span-12 mt-2">
                        <h1 class="font-DanaDemiBold">نوع ارسال</h1>
                        <div class="grid grid-cols-12 gap-2 mt-4">
                            <label class="col-span-12 flex items-center gap-x-2 rounded-lg p-3 border border-gray-300 dark:border-white/20">
                                <input type="radio" name="post" value="snap" <?= $selectedPost === 'snap' ? 'checked' : '' ?> required>
                                ارسال به تهران (پیک اسنپ / بر عهده خریدار)
                            </label>
                            <label class="col-span-12 flex items-center gap-x-2 rounded-lg p-3 border border-gray-300 dark:border-white/20">
                                <input type="radio" name="post" value="pishtaz" <?= $selectedPost === 'pishtaz' ? 'checked' : '' ?>>
                                پست پیشتاز: ۷۰,۰۰۰ تومان
                            </label>
                            <label class="col-span-12 flex items-center gap-x-2 rounded-lg p-3 border border-gray-300 dark:border-white/20">
                                <input type="radio" name="post" value="defult" <?= $selectedPost === 'defult' ? 'checked' : '' ?>>
                                پست معمولی: ۶۰,۰۰۰ تومان
                            </label>
                        </div>
                    </div>

                    <div class="col-span-12 mt-4">
                        <h1 class="font-DanaDemiBold text-lg">خلاصه سفارش</h1>
                        <p class="text-sm text-gray-500 mt-2"><?= e($shamsy) ?></p>
                        <?php foreach ($cart['items'] as $item): ?>
                            <div class="flex flex-col mt-6 gap-x-4">
                                <img src="./images/products/<?= e($item['image']) ?>" class="w-36 h-20 object-cover rounded" alt="<?= e($item['title']) ?>">
                                <ul class="flex flex-col items-start gap-y-2 font-DanaMedium text-gray-600 dark:text-gray-200 mt-3">
                                    <li><?= e($item['title']) ?></li>
                                    <li>تعداد: <?= (int) $item['tedad'] ?></li>
                                    <?php if ($item['choice'] !== ''): ?>
                                        <li>گزینه: <?= e($item['choice']) ?></li>
                                    <?php endif; ?>
                                    <li>مبلغ: <?= number_format($item['line_final']) ?> تومان</li>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="col-span-12 lg:hidden mt-4">
                        <ul class="space-y-4 text-sm">
                            <li class="flex justify-between"><span>قیمت کالاها (<?= (int) $i ?>)</span><span><?= number_format($total_price) ?> تومان</span></li>
                            <li class="flex justify-between text-red-500"><span>تخفیف</span><span><?= number_format($total_takhfif) ?> تومان</span></li>
                            <li class="flex justify-between font-DanaDemiBold border-t pt-4"><span>مبلغ کالاها</span><span><?= number_format($cart['payable']) ?> تومان</span></li>
                        </ul>
                        <button type="submit" class="w-full mt-4 bg-blue-500 text-white hover:bg-blue-600 rounded-lg py-2">تایید و ادامه</button>
                    </div>

                    <div class="col-span-12 hidden lg:block mt-4">
                        <div class="rounded-lg bg-slate-50 dark:bg-gray-900/40 border border-gray-200 dark:border-white/10 p-4">
                            <ul class="child:flex child:items-center child:justify-between space-y-6">
                                <li>
                                    <p>قیمت کالاها (<?= (int) $i ?>)</p>
                                    <p><?= number_format($total_price) ?> تومان</p>
                                </li>
                                <li class="text-red-500">
                                    <p>تخفیف</p>
                                    <p><?= number_format($total_takhfif) ?> تومان</p>
                                </li>
                                <li class="border-t-2 border-dashed border-gray-400 pt-6">
                                    <p>مبلغ کالاها</p>
                                    <p><?= number_format($cart['payable']) ?> تومان</p>
                                </li>
                            </ul>
                            <p class="text-xs text-gray-500 mt-4">هزینه ارسال در مرحله بعد بر اساس روش انتخابی اضافه می‌شود.</p>
                            <button type="submit" class="w-full mt-4 flex items-center gap-x-1 justify-center bg-blue-500 text-white hover:bg-blue-600 transition-all rounded-lg shadow py-2">
                                تایید و ادامه
                                <svg class="w-5 h-5"><use href="#shopping-bag"></use></svg>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<?php include('footer.php'); ?>
<div class="overlay"></div>
<div class="search-overlay"></div>
<script src="./scripts/app.js"></script>
</body>
</html>

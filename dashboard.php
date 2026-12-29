<?php
require_once __DIR__ . '/includes/bootstrap.php';
include('jdf.php');
store_require_login();
$user = store_current_user();
$user_id = (string) $user['id'];
$shamsy = jdate('l j F Y');
$date = jdate('Y/m/d');
?>
<!doctype html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>امیراکسسوری
    </title>
    <link rel="stylesheet" href="./styles/app.css">
    <link rel="stylesheet" href="./styles/site.css">
    <!-- link -->
    <link rel="stylesheet" href="./swiper/swiper.css">
    <!-- ==========================  DARK MODE SCRIPT ============================= -->
    <script type="text/javascript">
        if (
            localStorage.theme === "dark" ||
            (!("theme" in localStorage) &&
                window.matchMedia("(prefers-color-scheme: dark)").matches)
        ) {
            document.documentElement.classList.add("dark");
        } else {
            document.documentElement.classList.remove("dark");
        }
    </script>
</head>

<body>
    <!-- ALL ICONS  -->
<?php include('icons.php'); ?>
    <!-- Header -->
<?php include('header.php'); ?>
        <!-- Mobile -->
<?php include('mobile.php'); ?>
    </header>
<?php include('sidemenu.php'); ?>
<?php
$orderCountStmt = mysqli_prepare($db, 'SELECT COUNT(*) AS c FROM sell WHERE user_id = ?');
mysqli_stmt_bind_param($orderCountStmt, 's', $user_id);
mysqli_stmt_execute($orderCountStmt);
$orderCountRes = mysqli_stmt_get_result($orderCountStmt);
$i = (int) (mysqli_fetch_assoc($orderCountRes)['c'] ?? 0);
mysqli_stmt_close($orderCountStmt);
$class = ' ';
?>
               <div class="grid grid-cols-12 child:col-span-12 mt-5 lg:mt-0 md:child:col-span-4 gap-4 child:rounded-lg child:bg-white child:dark:bg-gray-800 child:w-full child:flex
               child:shadow child:p-4">
                   <div class="flex items-center gap-x-4">
                        <svg class="size-9 text-blue-500">
                             <use href="#wallet" />
                        </svg>
                        <div class="flex flex-col gap-y-1">
                            <h2 class="font-DanaDemiBold">کیف‌ پول</h2>
                            <p class="text-gray-500">موجودی : <span>0 تومان</span></p>
                     </div>
                   </div>
                   <div class="flex items-center gap-x-4">
                        <svg class="size-9 text-blue-500">
                             <use href="#shopping-bag" />
                        </svg>
                        <div class="flex flex-col gap-y-1">
                            <h2 class="font-DanaDemiBold">سفارش‌ها</h2>
                            <p class="text-gray-500"><?php echo $i; ?> سفارش</p>
                     </div>
                   </div>
                   <div class="flex items-center gap-x-4">
                        <svg class="size-9 text-blue-500">
                             <use href="#ticket" />
                        </svg>
                        <div class="flex flex-col gap-y-1">
                            <h2 class="font-DanaDemiBold">تیکت‌ها</h2>
                            <p class="text-gray-500">5 تیکت</p>
                     </div>
                   </div>
               </div>
               <div class="flex flex-col shadow rounded-lg p-4 dark:bg-gray-800 bg-white mt-5">
                <span class="flex items-center gap-x-2">
                    <img src="./images/svg/status-delivered.svg" class="w-10" alt="">
                    <h2 class="font-DanaMedium text-lg">سفارش های اخیر :</h2>
                </span>
                <div class="relative mt-5 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                    <table class="w-full text-sm text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700  bg-gray-100 dark:bg-gray-900 dark:text-gray-200">
                              <tr>
                                    <th scope="col" class="px-6 py-3.5">
                                            نام محصول
                                    </th>
                                     <th scope="col" class="px-6 py-3.5">
                                            تاریخ
                                    </th>
                                    <th scope="col" class="px-6 py-3.5">
                                            قیمت
                                    </th>
                                    <th scope="col" class="px-6 py-3.5">
                                            قیمت
                                    </th>
                                    <th scope="col" class="px-6 py-3.5">
                                            وضعیت
                                    </th>
                              </tr>
                        </thead>
                            <tbody>
                                <?php
                                $recentStmt = mysqli_prepare(
                                    $db,
                                    'SELECT sell_id, product_id, miz, tedad, unit_price, line_total, vazeyat, sell_date, choice
                                     FROM sell WHERE user_id = ? ORDER BY sell_id DESC LIMIT 6'
                                );
                                mysqli_stmt_bind_param($recentStmt, 's', $user_id);
                                mysqli_stmt_execute($recentStmt);
                                $recentRes = mysqli_stmt_get_result($recentStmt);
                                while ($item = mysqli_fetch_assoc($recentRes)) {
                                    $table = (string) $item['miz'];
                                    if (!store_is_valid_product_table($table)) {
                                        continue;
                                    }
                                    $product = store_get_product($db, $table, (int) $item['product_id'], false);
                                    $title = $product ? (string) $product['title'] : 'محصول';
                                    $img = $product ? (string) $product['image'] : '';
                                    $pdate = (string) ($item['sell_date'] ?? $item['date'] ?? '');
                                    $tedad = (int) $item['tedad'];
                                    $situation = (string) $item['vazeyat'];
                                    $final_price = (int) ($item['line_total'] ?? 0);
                                    if ($final_price < 1) {
                                        $unit = (int) ($item['unit_price'] ?? 0);
                                        if ($unit < 1 && $product) {
                                            $unit = (int) $product['unit_price'];
                                        }
                                        $final_price = $unit * $tedad;
                                    }
                                    if ($situation === 'در انتظار پرداخت') {
                                        $class = 'px-6 py-5 text-yellow-500 font-DanaDemiBold';
                                    } elseif ($situation === 'لغو شده') {
                                        $class = 'px-6 py-5 text-red-500 font-DanaDemiBold';
                                    } elseif ($situation === 'پرداخت شده' || $situation === 'تحویل شده' || $situation === 'در حال ارسال') {
                                        $class = 'px-6 py-5 text-green-500 font-DanaDemiBold';
                                    } else {
                                        $class = 'px-6 py-5';
                                    }
                                    echo '
                                        <tr class="bg-white border-b cursor-pointer dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
                                    <th scope="row"
                                        class="px-6 py-5 font-medium text-gray-900 whitespace-nowrap dark:text-white flex items-center gap-x-2">
                                            <img class="w-10 object-cover" src="./images/products/' . e($img) . '" alt="">
                                        ' . e($title) . '
                                        </th>
                                    <td class="px-6 py-5">
                                               ' . e($pdate) . '
                                    </td>
                                    <td class="px-6 py-5">
                                        ' . number_format($final_price) . '
                                    </td>
                                    <td class="px-6 py-5">
                                        ' . $tedad . ' عدد
                                    </td>
                                    <td class="' . e($class) . '">
                                                ' . e($situation) . '
                                    </td>
                                </tr>
                                        ';
                                }
                                mysqli_stmt_close($recentStmt);
                                ?>
                                
                                
                            </tbody>
                    </table>
                </div>
               </div>
               <div class="w-full flex flex-col shadow rounded-lg p-4 dark:bg-gray-800 bg-white mt-5 mb-8">
                 <div class="flex items-center justify-between">
                 <span class="flex items-center gap-x-2">
                    <img src="./images/svg/map.png" class="w-8" alt="">
                    <h2 class="font-DanaMedium text-lg"> آدرس های من:</h2>
                </span>
                 <a href="#" class="flex items-center gap-x-1 text-blue-500">
                        <svg class="size-5  ">
                            <use href="#plus"></use>
                        </svg>
                        <h2 class="font-DanaMedium">آدرس جدید</h2>
                    </a>
                </div>
                <ul class="mt-5 space-y-3">
                    <?php
                    $addrStmt = mysqli_prepare($db, 'SELECT shahr, ostan, postalcode, houseaddress FROM address WHERE user_id = ? LIMIT 2');
                    mysqli_stmt_bind_param($addrStmt, 's', $user_id);
                    mysqli_stmt_execute($addrStmt);
                    $addrRes = mysqli_stmt_get_result($addrStmt);
                    while ($rows = mysqli_fetch_assoc($addrRes)) {
                        $shahr = (string) $rows['shahr'];
                        $ostan = (string) $rows['ostan'];
                        $postalcode = (string) $rows['postalcode'];
                        $address = (string) $rows['houseaddress'];
                        echo '
                            <li class="relative w-full border border-blue-300 dark:border-blue-400 p-4 rounded-lg">
                                <span href="#" class="flex items-center gap-x-1 text-blue-500 dark:text-blue-400">
                                    <svg class="size-6">
                                    <use href="#map"></use>
                                    </svg>
                                    <h2 class="font-DanaMedium">نام آدرس</h2>
                                </span>
                                <div class="space-y-1.5 text-gray-600 dark:text-gray-300 mt-3 mr-2">
                                <p> استان: ' . e($ostan) . ' شهر : ' . e($shahr) . '</p>
                                    <p>' . e($address) . '</p>
                                <p>کد پستی: ' . e($postalcode) . '</p>
                                <p>گیرنده: ' . e($user['name']) . '</p>
                                </div>
                                <span class="absolute left-4 bottom-3 flex items-center gap-x-4 child:cursor-pointer">
                                    <svg class="size-6 text-blue-500">
                                        <use href="#edit"></use>
                                    </svg>
                                    <svg class="size-6 text-red-500">
                                        <use href="#trash"></use>
                                    </svg>
                                </span>
                            </li>
                        ';
                    }
                    mysqli_stmt_close($addrStmt);
                ?>
                </ul>
               </div>
            </div>
        </div>
    </main>



    <!-- Overlay -->
    <div class="overlay"></div>
    <div class="search-overlay"></div>

    <script src="./scripts/app.js"></script>
    <script src="./scripts/dashboard.js"></script>
</body>

</html>
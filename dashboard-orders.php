<!doctype html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>امیراکسسوری</title>
    <link rel="stylesheet" href="./styles/app.css">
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
               <div class="flex flex-col shadow rounded-lg p-4 dark:bg-gray-800 bg-white mt-5 lg:mt-0">
               <span class="flex items-center justify-between">
                 <span class="flex items-center gap-x-2">
                    <img src="./images/svg/status-delivered.svg" class="w-10" alt="">
                    <h2 class="font-DanaMedium text-lg">سفارش های من :</h2>
                </span>
                 <a href="#" class="flex items-center gap-x-1 text-blue-500">
                        <svg class="size-5  ">
                            <use href="#document"></use>
                        </svg>
                        <h2 class="font-DanaMedium">مشاهده فاکتور</h2>
                    </a>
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
                                            تعداد
                                    </th>
                                    <th scope="col" class="px-6 py-3.5">
                                            وضعیت
                                    </th>
                              </tr>
                        </thead>
                            <tbody>
                                <?php
                                $sql2 = mysqli_query($db," SELECT * FROM sell GROUP BY miz ");
                                while($miz=mysqli_fetch_assoc($sql2)){
                                    $table=$miz['miz'];
                                    $sql3 = mysqli_query($db," SELECT * FROM `sell` LEFT JOIN `$table` ON `sell`.product_id=`$table`.id WHERE miz='$table' AND user_id='$user_id'");
                                    while($item=mysqli_fetch_assoc($sql3)){
                                        $title = $item['title'];
                                        $pdate = isset($item['sell_date']) ? $item['sell_date'] : (isset($item['date']) ? $item['date'] : '');
                                        $price = $item['price'];
                                        $darsad = $item['%'];
                                        $tedad = $item['tedad'];
                                        $situation = $item['vazeyat'];
                                        $img = $item['image'];
                                        $choice = isset($item['choice']) ? trim($item['choice']) : '';
                                        $choiceHtml = $choice !== '' ? '<span class="block text-xs text-gray-400 mt-1">گزینه: '.htmlspecialchars($choice, ENT_QUOTES, 'UTF-8').'</span>' : '';
                                        $final_price = $price * (1-($darsad/100));
                                        if($situation=="در انتظار پرداخت"){
                                            $class= "px-6 py-5 text-yellow-500 font-DanaDemiBold";
                                        }elseif($situation=="لغو شده"){
                                            $class= "px-6 py-5 text-red-500 font-DanaDemiBold";
                                        }elseif($situation=="پرداخت شده"){
                                            $class= "px-6 py-5 text-green-500 font-DanaDemiBold";
                                        }
                                        echo '
                                        <tr class="bg-white border-b cursor-pointer dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
                                    <th scope="row"
                                        class="px-6 py-5 font-medium text-gray-900 whitespace-nowrap dark:text-white flex items-center gap-x-2">
                                            <img class="w-10 object-cover" src="./images/products/'.$img.'" alt="">
                                        <span>'.$title.$choiceHtml.'</span>
                                        </th>
                                    <td class="px-6 py-5">
                                               '.$pdate.' 
                                    </td>
                                    <td class="px-6 py-5">
                                        '.number_format($final_price).'
                                    </td>
                                    <td class="px-6 py-5">
                                        '.$tedad.' عدد
                                    </td>
                                    <td class="'.$class.'">
                                                '.$situation.'
                                    </td>
                                </tr>
                                        ';
                                    }
                                }

                                ?>
                            </tbody>
                    </table>
                </div>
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
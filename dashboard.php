<?php
require('test.php');
include('jdf.php');
$shamsy = jdate('l j F Y');
date_default_timezone_set("Asia/Tehran");
$date = jdate("Y/m/d");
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
$user_id=$_COOKIE['id'];
$sql = mysqli_query($db, " SELECT * FROM sell WHERE user_id='$user_id' ");
$i = 0;
while($order=mysqli_fetch_assoc($sql)){
    $i++;
}
$class=" ";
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
                                $sql2 = mysqli_query($db," SELECT * FROM sell GROUP BY miz ");
                                while($miz=mysqli_fetch_assoc($sql2)){
                                    $table=$miz['miz'];
                                    $sql3 = mysqli_query($db," SELECT * FROM `sell` LEFT JOIN `$table` ON `sell`.product_id=`$table`.id WHERE miz='$table' AND user_id='$user_id'  LIMIT 3  ");
                                    while($item=mysqli_fetch_assoc($sql3)){
                                        $title = $item['title'];
                                        $pdate = $item['date'];
                                        $price = $item['price'];
                                        $darsad = $item['%'];
                                        $tedad = $item['tedad'];
                                        $situation = $item['vazeyat'];
                                        $img = $item['image'];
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
                                        '.$title.'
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
                    $user_id=$_COOKIE['id'];
                    $sql = mysqli_query($db," SELECT * FROM `address` WHERE user_id='$user_id' LIMIT 2");
                    while($rows=mysqli_fetch_assoc($sql)){
                        $shahr =$rows['shahr'];
                        $ostan =$rows['ostan'];
                        $postalcode =$rows['postalcode'];
                        $address =$rows['houseaddress'];
                        echo '
                            <li class="relative w-full border border-blue-300 dark:border-blue-400 p-4 rounded-lg">
                                <span href="#" class="flex items-center gap-x-1 text-blue-500 dark:text-blue-400">
                                    <svg class="size-6">
                                    <use href="#map"></use>
                                    </svg>
                                    <h2 class="font-DanaMedium">نام آدرس</h2>
                                </span>
                                <div class="space-y-1.5 text-gray-600 dark:text-gray-300 mt-3 mr-2">
                                <p> استان: '.$ostan.' شهر : '.$shahr.'</p>
                                    <p>'.$address.'</p>
                                <p>کد پستی: '.$postalcode.'</p>
                                <p>گیرنده: '.$_COOKIE['namefull'].'</p>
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
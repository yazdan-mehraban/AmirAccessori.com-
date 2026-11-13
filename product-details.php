<?php
require 'test.php';
// we have to make new feture for this php file tomorow...
// بررسی وجود پارامترها
if (!isset($_GET['id']) || !isset($_GET['type'])) {
    header("Location: 404.php");
    exit();
}
// we are going to make new UI/UX pattern for product-details page 
// another comment 
// importin claude code to project 
// using claude code needs money yuhoooooooooooooooo
// my life is so such a woow 
// maybe today we are goinig to make thid UI
$id = intval($_GET['id']);
$type = $_GET['type'];
switch($type){
    case 'POD SYSTEM';
        $dul = 'pods_products';
        break;
    case 'POD MOD';
        $dul = 'podmod_products';
        break;
    case 'VAPE';
        $dul = 'vape_products';
        break;
    case 'IQOS';
        $dul = 'iqos_products';
        break;
    case 'juice';
        $dul = 'juice_products';
        break;
    case 'podyekbar';
        $dul = 'podekbar_products';
        break;
    case 'NIC SALT';
        $dul = 'salt_products';
        break;
    case 'COIL';
        $dul = 'coil_products';
        break;
}
// ahh 
// لیست جدول‌های مجاز
$allowed_tables = [
    'pods_products',
    'vape_products',
    'iqos_products',
    'coil_products',
    'salt_products',
    'juice_products',
    'podmod_products',
    'podekbar_products'
];

if (!in_array($dul, $allowed_tables)) {
    header("Location: 404.php");
    exit();
}

// گرفتن محصول
$stmt = mysqli_query($db, "SELECT * FROM $dul WHERE id='$id' AND del='0' LIMIT 1");

if (mysqli_num_rows($stmt) == 0) {
    header("Location: 404.php");
    exit();
}



//--------
if (isset($_COOKIE['id'])){
    $user_id = $_COOKIE['id'];
}

?>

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
<?php
$mahsul = mysqli_fetch_assoc($stmt);
$final_price = round($mahsul['price'] * (1 - $mahsul['%'] / 100)) ; 
$titr = $mahsul['title'];
$aks = $mahsul['image'];
$aks2 = $mahsul['image2'];
$brand = $mahsul['brand'];
$one = $mahsul['wat'];
$two = $mahsul['makhzan'];
$model = $mahsul['model'];
?>
    <main class="container">
        <!-- Breadcrumb -->
        <nav class="flex mt-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                <li class="inline-flex items-center">
                    <a href="index.php"
                        class="inline-flex items-center text-sm gap-x-1  text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                        <svg class="size-4 mb-0.5">
                            <use href="#home" />
                        </svg>
                        صفحه اصلی
                    </a>
                </li>
                <li class="inline-flex items-center">
                    <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 9 4-4-4-4" />
                </svg>
                    <a href="shop.php?type=<?php echo $type ?>"
                        class="inline-flex items-center text-sm gap-x-1  text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                        فروشگاه
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="ms-1 text-sm  text-gray-500 md:ms-2 dark:text-gray-400">جزییات محصول</span>
                    </div>
                </li>
            </ol>
        </nav>
        <!-- PRODUCT DETAILS SECTION ----------------------------------------------------------------------------------------------------------------------------------------->
        <?php
        echo '
        <section
            class="mt-5 flex flex-col lg:flex-row items-start gap-4 child:rounded-lg child:bg-white child:dark:bg-gray-800 child:shadow child:p-4">
            <!-- IMAGE & INFO BOX Container -->
            <div class="w-full lg:w-3/4">
                <div class="flex flex-col md:flex-row justify-start gap-x-8 xl:gap-x-2 items-start">
                    <!-- IMAGE SLIDER -->
                    <div class="w-2/4 hidden md:flex flex-col justify-center items-center gap-y-4">
                        <span class="open-sliderModal">
                            <img src="./images/products/'.$aks.'" class="cursor-pointer object-cover" alt="">
                        </span>
                        <div class="grid grid-cols-12 child:col-span-3 child:app-border gap-x-4 child:size-16 child:rounded-lg child:cursor-pointer">
                            <div class="p-1 open-sliderModal">
                                <img src="./images/products/'.$aks2.'" class="object-cover  rounded-lg">
                            </div>
                            <div class="p-1 open-sliderModal">
                                <img src="./images/products/'.$aks.'" class="object-cover  rounded-lg">
                            </div>
                            <div class="p-1 open-sliderModal">
                                <img src="./images/products/'.$aks2.'" class="object-cover  rounded-lg">
                            </div>
                            <div class="overflow-hidden relative open-sliderModal">
                                    <svg class="absolute size-8 text-gray-100 top-4 left-4 z-10">
                                        <use href="#ellipsis"></use>
                                    </svg>
                                <img src="./images/products/'.$aks.'" class="object-cover rounded-lg blur-sm">
                            </div>
                        </div>                        
                    </div>
                    <div class="slider-modal">
                        <div class="flex w-full h-fit items-center justify-between">
                            <h1 class="font-DanaMedium text-lg">
                                '.$titr.'
                            </h1>
                            <svg class="size-6 cursor-pointer close-sliderModal">
                                <use href="#x-mark"></use>
                            </svg>
                        </div>
                        
                        <div class="swiper ProductDetailsSlider mt-14 px-10 w-96 relative">
                            <div class="swiper-wrapper w-[50%] child:w-full child:rounded-lg child:overflow-hidden">
                              <div class="swiper-slide">
                                <img src="./images/products/'.$aks2.'"  alt="">
                              </div>
                              <div class="swiper-slide">
                                <img src="./images/products/'.$aks.'"  alt="">
                              </div>
                            </div>
                        </div>
                        <button class="slider-navigate_btn absolute right-40 top-[17rem] border dark:border-gray-700 border-gray-200 button-prev-ProductDetailsSlider z-20">
                            <svg class="size-6 -rotate-90">
                                <use href="#chevron" />
                            </svg>
                        </button>
                        <button
                            class="slider-navigate_btn absolute left-40 top-[17rem] border dark:border-gray-700 border-gray-200 button-next-ProductDetailsSlider z-10">
                            <svg class="size-6 rotate-90">
                                <use href="#chevron" />
                            </svg>
                        </button>
                    </div>
                    <!-- INFOS -->
                    <div class="w-full md:w-3/4 flex flex-col gap-y-7">
                        <div class="flex items-center justify-between">
                            <a href="podshop.php" class="font-DanaMedium text-sky-400">'.$type.'</a>
                            
                        </div>
                        <!-- MOBILE SLIDER -->
                        <div class="flex md:hidden">
                            <div class="swiper MobileProductSlider w-full">
                                <div class="swiper-wrapper w-full child:w-full child:overflow-hidden child:rounded-lg">
                                  <div class="swiper-slide">
                                    <img src="./images/products/'.$aks.'" alt="">
                                  </div>
                                  <div class="swiper-slide">
                                    <img src="./images/products/'.$aks2.'" alt="">
                                  </div>
                                </div>
                                <div class="swiper-pagination MobileProductSlider-pagination"></div>
                            </div>
                        </div>
                       
                        <div class="flex flex-col gap-y-3">
                            <p class="text-lg font-DanaDemiBold dark:text-gray-300">
                               '.$titr.'
                            </p>
                            <p class="text-sm text-gray-300 dark:text-gray-500">
                                '.$brand.'
                            </p>
                            <div class="flex items-center gap-x-2">
                                <span class="flex items-center gap-x-1 text-sm">
                                    <svg class="size-4 text-yellow-400 mb-1.5">
                                        <use href="#star"></use>
                                    </svg>
                                    4.4 <span class="text-gray-300 dark:text-gray-500"><!--emtiaz--></span>
                                </span>
    
                              <span class="h-6 bg-slate-100 text-gray-400 dark:bg-slate-700 dark:text-gray-400 flex items-center justify-center rounded-full px-2 text-xs font-DanaMedium pt-1">
                            <!--didgah-->
                              </span>
                            
                            </div>
                        </div>
                        <!-- COLOR -->
                        
                        <div class="flex flex-col gap-y-4">
                            <h1 class="font-DanaDemiBold text-lg color-title dark:text-gray-200">رنگ : سبز</h1>
                            <div class="flex items-center gap-x-3 child:rounded-full child:size-9 child:p-1">
                              <button class="color-select-btn ring-4 ring-blue-400 transition-all duration-300 ease-in-out">
                                <span class="bg-black w-full h-full rounded-full flex"></span>
                              </button>
                              <button class="color-select-btn ring-1 ring-gray-400 transition-all duration-300 ease-in-out">
                                <span class="bg-white app-border w-full h-full rounded-full flex"></span>
                              </button>
                              <button class="color-select-btn ring-1 ring-gray-400 transition-all duration-300 ease-in-out">
                                <span class="bg-green-400 w-full h-full rounded-full flex"></span>
                              </button>
                              <button class="color-select-btn ring-1 ring-gray-400 transition-all duration-300 ease-in-out">
                                <span class="bg-blue-500 w-full h-full rounded-full flex"></span>
                              </button>
                              <button class="color-select-btn ring-1 ring-gray-400 transition-all duration-300 ease-in-out">
                                <span class="bg-red-500 w-full h-full rounded-full flex"></span>
                              </button>
                              <button class="color-select-btn ring-1 ring-gray-400 transition-all duration-300 ease-in-out">
                                <span class="bg-pink-500 w-full h-full rounded-full flex" style="background-color: pink;"></span>
                              </button>
                              <button class="color-select-btn ring-1 ring-gray-400 transition-all duration-300 ease-in-out">
                                <span class="bg-purple-500 w-full h-full rounded-full flex" style="background-color: rgb(162, 0, 255);"></span>
                              </button>
                              <button class="color-select-btn ring-1 ring-gray-400 transition-all duration-300 ease-in-out">
                                <span class="bg-yellow-500 w-full h-full rounded-full flex" style="background-color: rgb(255, 230, 0);"></span>
                              </button>
                              <button class="color-select-btn ring-1 ring-gray-400 transition-all duration-300 ease-in-out">
                                <span class="bg-gold-500 w-full h-full rounded-full flex" style="background-color: rgb(193, 161, 35);"></span>
                              </button>
                              <button class="color-select-btn ring-1 ring-gray-400 transition-all duration-300 ease-in-out">
                                <span class="bg-brown-500 w-full h-full rounded-full flex" style="background-color: rgb(54, 23, 7);"></span>
                              </button>
                              
                              <button class="color-select-btn ring-1 ring-gray-400 transition-all duration-300 ease-in-out">
                                <span class="bg-silver-500 w-full h-full rounded-full flex" style="background-color: rgb(106, 99, 119);"></span>
                              </button>
                              <button class="color-select-btn ring-1 ring-gray-400 transition-all duration-300 ease-in-out">
                                <span class="bg-bronze-500 w-full h-full rounded-full flex" style="background-color: rgb(80, 36, 36);"></span>
                              </button>
                              <button class="color-select-btn ring-1 ring-gray-400 transition-all duration-300 ease-in-out">
                              </button>
                            </div>
                        </div>  
                                <span class="bg-wine-500 w-full h-full rounded-full flex" style="background-color:rgb(229, 19, 85));"></span>

                        ';
                        // product color or more option choice from user  
                        // we are going to cook with A.I.D.E.N 
                        // just for new commit for todat 
                        // working and finish this futur today 
                        // today i promise 
                        // boob
                        // booob
                        // bub with u t 
                        // dub dub dub dubb 
                        if($dul=='pods_products' || $dul=='vape_products'){
                            
                            echo '
                        <!-- Features Box  -->
                        <div class="w-full flex flex-col gap-y-4">
                            <h1 class="font-DanaDemiBold text-lg dark:text-gray-200">ویژگی‌ها</h1>
                            <div class="grid grid-cols-12 gap-2 child:p-2 child:h-16 child:bg-gray-100 dark:child:bg-gray-900 child:rounded-lg child:flex child:flex-col child:gap-y-1.5">
                                <div class="col-span-12 md:col-span-6 xl:col-span-4">
                                    <p class="text-sm text-gray-500">مدل</p>
                                    <p class="line-clamp-1 font-DanaDemiBold text-sm text-slate-800 dark:text-slate-200">'.$model.'</p>
                                </div>
                                <div class="col-span-12 md:col-span-6 xl:col-span-4">
                                    <p class="text-sm text-gray-500">قابلیت تنظیم وات</p>
                                    <p class="line-clamp-1 font-DanaDemiBold text-sm text-slate-800 dark:text-slate-200">'.$one.'</p>
                                </div>
                                <div class="col-span-12 md:col-span-6 xl:col-span-4">
                                    <p class="text-sm text-gray-500">ظرفیت مخزن</p>
                                    <p class="line-clamp-1 font-DanaDemiBold text-sm text-slate-800 dark:text-slate-200">'.$two.'</p>
                                </div>

                            </div>
                        </div>
                        ';
                        }elseif($dul=='salt_products' || $dul=='juic_product'){
                            echo '
                        <!-- Features Box  -->
                        <div class="w-full flex flex-col gap-y-4">
                            <h1 class="font-DanaDemiBold text-lg dark:text-gray-200">ویژگی‌ها</h1>
                            <div class="grid grid-cols-12 gap-2 child:p-2 child:h-16 child:bg-gray-100 dark:child:bg-gray-900 child:rounded-lg child:flex child:flex-col child:gap-y-1.5">
                                <div class="col-span-12 md:col-span-6 xl:col-span-4">
                                    <p class="text-sm text-gray-500">مدل</p>
                                    <p class="line-clamp-1 font-DanaDemiBold text-sm text-slate-800 dark:text-slate-200">'.$model.'</p>
                                </div>
                                <div class="col-span-12 md:col-span-6 xl:col-span-4">
                                    <p class="text-sm text-gray-500">طعم</p>
                                    <p class="line-clamp-1 font-DanaDemiBold text-sm text-slate-800 dark:text-slate-200">'.$one.'</p>
                                </div>
                                <div class="col-span-12 md:col-span-6 xl:col-span-4">         
                                    <p class="text-sm text-gray-500">حجم</p>
                                    <p class="line-clamp-1 font-DanaDemiBold text-sm text-slate-800 dark:text-slate-200">'.$two.'</p>
                                </div>

                            </div>
                        </div>
                        ';
                        }elseif($dul=='coil_products'){
                            echo '
                        <!-- Features Box  -->
                        <div class="w-full flex flex-col gap-y-4">
                            <h1 class="font-DanaDemiBold text-lg dark:text-gray-200">ویژگی‌ها</h1>
                            <div class="grid grid-cols-12 gap-2 child:p-2 child:h-16 child:bg-gray-100 dark:child:bg-gray-900 child:rounded-lg child:flex child:flex-col child:gap-y-1.5">
                                <div class="col-span-12 md:col-span-6 xl:col-span-4">
                                    <p class="text-sm text-gray-500">مدل</p>
                                    <p class="line-clamp-1 font-DanaDemiBold text-sm text-slate-800 dark:text-slate-200">'.$model.'</p>
                                </div>
                                <div class="col-span-12 md:col-span-6 xl:col-span-4">
                                    <p class="text-sm text-gray-500">مقاومت کویل</p>
                                    <p class="line-clamp-1 font-DanaDemiBold text-sm text-slate-800 dark:text-slate-200">'.$one.'</p>
                                </div>
                                <div class="col-span-12 md:col-span-6 xl:col-span-4">
                                    <p class="text-sm text-gray-500">ظرفیت مخزن</p>
                                    <p class="line-clamp-1 font-DanaDemiBold text-sm text-slate-800 dark:text-slate-200">'.$two.'</p>
                                </div>

                            </div>
                        </div>
                        ';  
                        }elseif($dul=='iqos_products'){
                            echo '
                        <!-- Features Box  -->
                        <div class="w-full flex flex-col gap-y-4">
                            <h1 class="font-DanaDemiBold text-lg dark:text-gray-200">ویژگی‌ها</h1>
                            <div class="grid grid-cols-12 gap-2 child:p-2 child:h-16 child:bg-gray-100 dark:child:bg-gray-900 child:rounded-lg child:flex child:flex-col child:gap-y-1.5">
                                <div class="col-span-12 md:col-span-6 xl:col-span-4">
                                    <p class="text-sm text-gray-500">مدل</p>
                                    <p class="line-clamp-1 font-DanaDemiBold text-sm text-slate-800 dark:text-slate-200">'.$model.'</p>
                                </div>
                                <div class="col-span-12 md:col-span-6 xl:col-span-4">
                                    <p class="text-sm text-gray-500">وزن</p>
                                    <p class="line-clamp-1 font-DanaDemiBold text-sm text-slate-800 dark:text-slate-200">'.$one.'</p>
                                </div>
                                <div class="col-span-12 md:col-span-6 xl:col-span-4">
                                    <p class="text-sm text-gray-500">نوع باتری</p>
                                    <p class="line-clamp-1 font-DanaDemiBold text-sm text-slate-800 dark:text-slate-200">'.$two.'</p>
                                </div>

                            </div>
                        </div>
                        ';  
                        }
                        echo '  
                    </div>
                </div>
                <div class="mt-10 lg:mr-2 grid grid-cols-12 child:col-span-6 xl:child:col-span-3 gap-x-1 gap-y-2 lg:gap-4 child:border child:text-gray-400 child:dark:border-white/20 child:border-gray-200 child:rounded-lg child:h-12  child:p-2 child:flex child:items-center child:gap-x-1 lg:child:gap-x-2 child:text-sm lg:text-base">
                    <span>
                        <svg class="w-4 h-4 lg:w-6 lg:h-6">
                            <use href="#arrow-path-rounded-square"></use>
                        </svg>
                        <p>ضمانت بازگشت کالا</p>
                    </span>
                    <span>
                        <svg class="w-4 h-4 lg:w-6 lg:h-6">
                            <use href="#check-badge"></use>
                        </svg>
                        <p>
                            تضمین اصالت کالا
                        </p>
                    </span>
                    <span>
                        <svg class="w-4 h-4 lg:w-6 lg:h-6">
                            <use href="#calender-day"></use>    
                        </svg>
                        <p>پشتیبانی کل هفته</p>
                    </span>
                    <span>
                        <svg class="w-4 h-4 lg:w-6 lg:h-6">
                            <use href="#truke"></use>
                        </svg>
                        <p>ارسال به سراسر ایران </p>
                    </span>
                </div>
            </div>
            
            <!-- PRICE & ADD TO CART BOX -->
            <div class="w-full lg:w-1/4 lg:sticky top-5 flex flex-col gap-y-6">
                <!-- PRICE -->
                <div class="flex items-center gap-x-1">
                    <p id="unitPrice" data-price="'.$final_price.'"  class="text-2xl font-DanaDemiBold">'.number_format($final_price).'</p>
                    <p class="">تومان</p>
                </div>
                <button
                    class="w-full flex items-center justify-between gap-x-1 rounded-lg border border-gray-200 dark:border-white/20 py-2 px-3">
                    <svg class="w-6 h-6 increment text-green-600" onclick="increase()">
                        <use href="#plus"></use>
                    </svg>
                    <input type="number" name="customInput" id="customInput" min=1 max=20 value=1
                        class="custom-input mr-4 text-lg bg-transparent">
                    <svg class="w-6 h-6 decrement text-red-500" onclick="decrease()">
                        <use href="#minus"></use>
                    </svg>
                </button>

                <button
                    class="w-full flex items-center gap-x-1 justify-between dark:bg-gray-900 dark:text-gray-400  bg-gray-100 transition-all rounded-lg py-2 px-2 xl:px-3 font-DanaMedium text-sm xl:text-base">
                    <p>مجموع خرید :</p>
                    <p id="totalPrice">0</p>
                </button>

                <div class="relative overflow-hidden text-sm font-DanaDemiBold text-right">
                    <div id="slider-text" class="transition-all duration-700 ease-in-out">
                      <p>🔥 ۱۰۰۰+ فروش در هفته گذشته</p>
                    </div>
                  </div>
                <form action="sell.php?='.$user_id.'&='.$id.'&='.$type.'" method="GET"> 
                <input type="hidden" name="tedad" id="tedad">
                <input type="hidden" name="user_id" id="user_id" value="'.$user_id.'">
                <input type="hidden" name="product_id" id="product_id" value="'.$id.'">
                <input type="hidden" name="type" id="type" value="'.$type.'">
                <button
                    class="w-full flex items-center gap-x-1 justify-center bg-blue-500 text-white hover:bg-blue-600 transition-all rounded-lg shadow py-2" id="add-to-cart">
                    افزودن به سبد 
                    <svg class="w-5 h-5">
                        <use href="#shopping-bag"></use>
                    </svg>
                </button>
                </form>

                <div class="text-sm  text-gray-400 flex xl:items-center gap-x-1">
                    <svg class="w-5 h-5">
                        <use href="#info"></use>
                    </svg>
                    <p>ارسال رایگان برای خریدهای بالای 3,000,000 تومان</p>
                </div>
            </div>
        </section>
        ';
            ?>
<!--------------------------------------------------------------------------------------------------------------------------------------->
         <!-- Best-selling products -->
        <section class="mx-4 mt-10 lg:mt-20">
            <!-- SECTION TITLE -->
            <div
                class="flex flex-col gap-y-4 xs:flex-row items-center justify-between w-full text-center xs:text-start">
                <div class="flex items-center gap-x-2 sm:gap-x-4">
                    <span class="size-12 hidden xs:flex rounded-lg bg-white shadow-lg dark:bg-gray-800 flex-center">
                        <svg class="size-7 text-gray-700 dark:text-gray-100">
                            <use href="#mobile"></use>
                        </svg>
                    </span>
                    <div class="space-y-1 md:space-y-1">
                        <h3 class="text-xl md:text-2xl font-MorabbaMedium text-gray-800 dark:text-gray-50">محصولات
                            <span class="text-blue-600 dark:text-blue-500">مرتبط</span>
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-300">جدیدترین و بروزترین محصولات</p>
                    </div>
                </div>
                <div class="w-full xs:w-auto flex justify-between xs:justify-end  items-center gap-x-2">
                    <div class="flex items-center gap-x-2">
                        <button class="slider-navigate_btn BestSelling-prev-slide">
                            <svg class="size-6 -rotate-90">
                                <use href="#chevron" />
                            </svg>
                        </button>
                        <button class="slider-navigate_btn BestSelling-next-slide">
                            <svg class="size-6 rotate-90">
                                <use href="#chevron" />
                            </svg>
                        </button>
                    </div>
                    <a href="#"
                        class="group shadow-xl text-sm md:text-base flex gap-x-1.5 items-center px-2 h-10 md:px-3 text-white bg-blue-600 rounded-xl">
                        <p>مشاهده همه</p>
                        <span
                            class="w-7 h-7 rounded-full bg-blue-500 flex-center md:group-hover:-translate-x-1 transition-transform duration-300">
                            <svg class="size-5">
                                <use href="#arrow" />
                            </svg>
                        </span>
                    </a>
                </div>

            </div>

            <!-- Latest products Slider dulll -->
            
            <div class="swiper BestSelling mt-5 w-full">
                <div class="swiper-wrapper py-5">
                    <!-- PRODUCT ITEM -->
                     <?php 
             
                    $kir = mysqli_query($db," SELECT * FROM $dul WHERE del='0' AND id!='$id'  limit 6");
                    
                    while ($row=mysqli_fetch_assoc($kir)){
                        $id = $row['id'];
                        $name=$row['title'];
                        $takhfif = $row['%'];
                        $price = $row['price'];
                        $img1 = $row['image'];
                        $img2 = $row['image2'];
                        $final_price = $price * (1 - ($takhfif / 100));
                    

             echo '
                    <div class="swiper-slide product-card group">
                        <!-- product header -->
                        <div class="product-card_header">
                            <div class="flex items-center gap-x-2">
                                <div class="tooltip">
                                    <button class="rounded-full p-1.5 app-border app-hover">
                                        <svg class="size-4">
                                            <use href="#shopping-cart"></use>
                                        </svg>
                                    </button>
                                    <div class="tooltiptext">
                                        سبد خرید
                                    </div>
                                </div>
                                <div class="tooltip">
                                    <button class="rounded-full p-1.5 app-border app-hover">
                                        <svg class="size-4">
                                            <use href="#heart"></use>
                                        </svg>
                                    </button>
                                    <div class="tooltiptext">
                                        علاقه مندی
                                    </div>
                                </div>
                                <div class="tooltip">
                                    <button class="rounded-full p-1.5 app-border app-hover">
                                        <svg class="size-4">
                                            <use href="#arrows-up-down"></use>
                                        </svg>
                                    </button>
                                    <div class="tooltiptext">
                                        مقایسه
                                    </div>
                                </div>
                            </div>
                            <!-- badge offer -->
                            <span class="product-card_badge">'.$row['%'].'% تخفیف‌</س>
                        </div>
                        <!-- product img -->
                        <a href="product-details.php?type='.$type.'&id='.$id.'">
                            <img class="product-card_img group-hover:opacity-0 absolute" src="./images/products/'.$row['image2'].'"
                                alt="">
                            <img class="product-card_img opacity-0 group-hover:opacity-100"
                                src="./images/products/'.$row['image'].'" alt="">
                        </a>
                        <!--  product footer -->
                        <div class="space-y-2">
                            <a href="product-details.php?type='.$type.'&id='.$id.'" class="product-card_link">
                                '.$row['title'].'
                            </a>
                            <!-- Rate and Price -->
                            <div class="product-card_price-wrapper">
                                <!-- RATE -->
                                <div class="product-card_rate">
                                    <span class="flex items-center gap-x-0.5">
                                        <svg class="size-4 text-blue-500 mb-0.5">
                                            <use href="#rocket"></use>
                                        </svg>
                                        <p class="text-xs">ارسال امروز</p>
                                    </span>
                                    <span class="text-gray-400 flex items-center text-sm gap-x-0.5">
                                        <p> 5.0 </p>
                                        <svg class="size-4 mb-1">
                                            <use href="#star"></use>
                                        </svg>
                                    </span>
                                </div>
                                <!-- Price -->
                                <div class="product-card_price">
                                    <del>'.number_format($row['price']).' <h6>تومان</h6></del>
                                    <p>'.number_format($final_price).'</p>
                                    <span>تومان</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    ';}
                    ?>
                    
                    
<!--ta inja-->
                </div>
            </div>
            
        </section>

    <!-- Footer -->
<?php  include('footer.php'); ?>
    <!-- Overlay -->
    <div class="overlay"></div>
    <div class="search-overlay"></div>
    <script src="./swiper/swiper.js"></script>
    <script src="./scripts/productDetails.js"></script>
    <script src="./scripts/app.js"></script>
    <script src="./scripts/slider.js"></script>
    <script src="./sweetalert/sweetalert.js"></script>
    <script src="./scripts/alert.js"></script>
    <script> 
document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById("customInput");
  const unitPrice = Number(document.getElementById("unitPrice").dataset.price);
  const totalPriceElement = document.getElementById("totalPrice");

  function updateTotal() {
      let quantity = parseInt(input.value) || 1;
      if (quantity < 1) quantity = 1;
      if (quantity > 20) quantity = 20;
      input.value = quantity;

      totalPriceElement.textContent = (unitPrice * quantity).toLocaleString('fa-IR');
  }

  // دکمه‌ها
  document.querySelectorAll('.increment').forEach(button => {
      button.addEventListener('click', () => {
          input.value = parseInt(input.value) + 1;
          updateTotal();
      });
  });
  document.querySelectorAll('.decrement').forEach(button => {
      button.addEventListener('click', () => {
          input.value = parseInt(input.value) - 1;
          updateTotal();
      });
  });

  // تغییر دستی
  input.addEventListener('input', updateTotal);

  // مقدار اولیه
  input.value = 1;
  updateTotal();
}); 

function increase(){
    let x = document.getElementById('customInput').value;
    x.value = parseInt(x.value || 0) + 1;
    document.getElementById('tedad').value = x;
}
function decrease(){
    x = document.getElementById('customInput').value;
    x.value = parseInt(x.value || 0) - 1;
    document.getElementById('tedad').value = x;
    
}

</script>
</body>
</html>
<?php // front-end is so fucking boring dude    ?>
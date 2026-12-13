<?php
require_once __DIR__ . '/includes/bootstrap.php';
?>
<!doctype html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>امیراکسسوری</title>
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
                    <a href="shop.php"
                        class="inline-flex items-center text-sm gap-x-1  text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                        مقالات
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="ms-1 text-sm  text-gray-500 md:ms-2 dark:text-gray-400">جزییات مقاله</span>
                    </div>
                </li>
            </ol>
        </nav>
        <!-- Article Details -->
        <section class="flex flex-col lg:flex-row items-start gap-4 mt-8 ">
            <!-- ARTICLE -->
            <div
            class="w-full lg:w-3/4 flex flex-col gap-y-8 px-4 lg:px-8 py-4 rounded-lg bg-white dark:bg-gray-800 shadow">
            <!-- ARTICLE HEADER -->
            <div class="w-full flex flex-col gap-y-6 ">
                <div class="flex flex-col lg:flex-row gap-y-3 lg:items-center lg:justify-between">
                    <h2 class="font-DanaDemiBold text-lg lg:text-2xl">پاد و ویپ جایگزین مدرن برای سیگار سنتی</h2>
                    <span class="flex items-center gap-x-1 text-blue-500 cursor-pointer">
                        <svg class="w-4 h-4">
                            <use href="#share"></use>
                        </svg>
                        <p class="font-DanaMedium">اشتراک گذاری</p>
                    </span>
                </div>
                <div class="flex flex-wrap  items-center gap-y-3 gap-x-8 text-sm">

                    <span class="flex items-center gap-x-1 text-gray-400 ">
                        <svg class="w-4 h-4">
                            <use href="#calendar"></use>
                        </svg>
                        <p> تاریخ انتشار : 1403/05/20 </p>
                    </span>
                </div>
            </div>
            <!-- ARTICLE MAIN -->
            <div>
                <img class="rounded-lg" src="./Images/articles/1.webp" alt="">
                <p class="mt-3 leading-10 text-gray-600 dark:text-gray-300">
                    در سال های اخیر ، پاد سیستم ها و ویپ ها به عنوان جایگزینی برای سیگار های سنتی شناخته شده اند . دلیل اصلی محبوبیت آن ها ، کاهش بو و دود مناسب و همینطور امکان انتخاب نیکوتین کمتر یا حتی بدون نیکوتین است 
                </p>
                <h2 class="mt-3 font-DanaMedium text-xl">
                </h2>
                <p class="mt-3 leading-10 text-gray-600 dark:text-gray-300">
                    بر خلاف سیگار در پاد و ویپ خبری از سوختن تنباکو نیست و همین باعث میشود میزان تولید مواد مضر کاهش پیدا کند . علاوه بر این ، تنوع طعم ها تجربه ی متفاوت برای مصرف کننده ایجاد میکند . هرچند هنوز هم توصیه میشود افراد غیر سیگاری از این محصولات استفاده نکنند . اما برای کسی که قصد ترک سیگار را دارد ، ویپ میتواند گزینه انتقالی باشد .
            </div>
            </div>
            <!-- SIDE BAR -->
            <div
                class="top-2 lg:sticky w-full lg:w-1/4 child:rounded-lg child:bg-white child:dark:bg-gray-800 child:shadow child:p-4 space-y-5 child:flex child:flex-col child:gap-y-4">
                <div>
                    <h4 class="font-DanaMedium">جدیدترین مقالات : </h4>
                    <ul class="w-full child:flex child:items-center child:gap-x-2 child:cursor-pointer space-y-4 ">
                        <li>
                            <img class="w-24 h-16 object-cover rounded-lg" src="./Images/articles/2.webp" alt="">
                            <a class="flex flex-col gap-y-2 ">
                                <p class="line-clamp-1">تفاوت پاد و ویپ در چیست ؟ </p>
                                <span href="#" class="flex items-center gap-x-1 text-sm text-gray-400">
                                    <svg class="w-4 h-4 mb-1">
                                        <use href="#calendar"></use>
                                    </svg>
                                    1403/02/21
                                </span>
                            </a>
                        </li>
                        <li>
                            <img class="w-24 h-16 object-cover rounded-lg" src="./Images/articles/2.webp" alt="">
                            <a class="flex flex-col gap-y-2 ">
                                <p class="line-clamp-1">چرا سالت نیکوتین محبوب شد ؟ </p>
                                <span href="#" class="flex items-center gap-x-1 text-sm text-gray-400">
                                    <svg class="w-4 h-4 mb-1">
                                        <use href="#calendar"></use>
                                    </svg>
                                    1403/02/21
                                </span>
                            </a>
                        </li>
                        <li>
                            <img class="w-24 h-16 object-cover rounded-lg" src="./Images/articles/3.webp" alt="">
                            <a class="flex flex-col gap-y-2 ">
                                <p class="line-clamp-1">نگهداری درست از پاد و ویپ</p>
                                <span href="#" class="flex items-center gap-x-1 text-sm text-gray-400">
                                    <svg class="w-4 h-4 mb-1">
                                        <use href="#calendar"></use>
                                    </svg>
                                    1403/02/21
                                </span>
                            </a>
                        </li>
                        <li>
                            <img class="w-24 h-16 object-cover rounded-lg" src="./Images/articles/4.webp" alt="">
                            <a class="flex flex-col gap-y-2 ">
                                <p class="line-clamp-1">آیا ویپ واقعا بی ضرر است ؟</p>
                                <span href="#" class="flex items-center gap-x-1 text-sm text-gray-400">
                                    <svg class="w-4 h-4 mb-1">
                                        <use href="#calendar"></use>
                                    </svg>
                                    1403/02/21
                                </span>
                            </a>
                        </li>
                    </ul>
                    <a href="articles.php" class="py-1.5 gap-x-1 bg-blue-500 hover:bg-blue-600 flex items-center justify-center text-white rounded-lg transition-all">مشاهده بیشتر
                        <svg class="w-4 h-4">
                            <use href="#chevron-left"></use>
                        </svg>
                    </a>
                </div>
                <div>
                    <h4 class="font-DanaMedium"> دسته بندی : </h4>
                    <ul class="child:flex child:items-center child:justify-between child:cursor-pointer space-y-3 ">
                        <li class="group">
                            <span
                                class="flex items-center justify-center gap-x-1 group-hover:pr-2 duration-300 transition-all group-hover:text-blue-500">
                                <p>Pod System</p>
                                <svg class="w-4 h-4">
                                    <use href="#chevron-left"></use>
                                </svg>
                            </span>
                            <span
                                class="w-5 h-5 flex items-center justify-center rounded-lg text-white bg-blue-500 text-xs">12</span>
                        </li>
                        <li class="group">
                            <span
                                class="flex items-center justify-center gap-x-1 group-hover:pr-2 duration-300 transition-all group-hover:text-blue-500">
                                <p>Vape | ویپ </p>
                                <svg class="w-4 h-4">
                                    <use href="#chevron-left"></use>
                                </svg>
                            </span>
                            <span
                                class="w-5 h-5 flex items-center justify-center rounded-lg text-white bg-blue-500 text-xs">2</span>
                        </li>
                        <li class="group">
                            <span
                                class="flex items-center justify-center gap-x-1 group-hover:pr-2 duration-300 transition-all group-hover:text-blue-500">
                                <p>جویس | JUICE</p>
                                <svg class="w-4 h-4">
                                    <use href="#chevron-left"></use>
                                </svg>
                            </span>
                            <span
                                class="w-5 h-5 flex items-center justify-center rounded-lg text-white bg-blue-500 text-xs">6</span>
                        </li>
                        <li class="group">
                            <span
                                class="flex items-center justify-center gap-x-1 group-hover:pr-2 duration-300 transition-all group-hover:text-blue-500">
                                <p>NIC SALT | سالت نیکوتین</p>
                                <svg class="w-4 h-4">
                                    <use href="#chevron-left"></use>
                                </svg>
                            </span>
                            <span
                                class="w-5 h-5 flex items-center justify-center rounded-lg text-white bg-blue-500 text-xs">12</span>
                        </li>
                    </ul>
                </div>
            </div>

        </section>
    </main>

    <!-- Footer -->
<?php include('footer.php'); ?>
    <!-- Overlay -->
    <div class="overlay"></div>
    <div class="search-overlay"></div>

    <script src="./scripts/app.js"></script>
</body>

</html>
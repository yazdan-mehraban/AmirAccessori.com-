<?php
require_once __DIR__ . '/includes/bootstrap.php';
?>
<!doctype html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> امیر اکسسوری  </title>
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
<?php  include('header.php'); ?>
    <!-- Mobile -->
<?php include('mobile.php')  ?>
        <!-- Slider -->
        <div class="px-3 lg:container group w-full mt-4 lg:mt-10">
            <div dir="rtl" class="swiper header-slider h-52 md:h-96 cursor-pointer">
                <div class="swiper-wrapper">
                    <a href="shop.php?type=POD SYSTEM" class="swiper-slide">
                        <img src="./images/slider/1.webp" class="rounded-xl" alt="">
                    </a >
                    <a href="shop.php?type=VAPE" class="swiper-slide">
                        <img src="./images/slider/2.webp" class="rounded-xl" alt="">
                    </a >
                    <a href="shop.php?type=NIC SALT" class="swiper-slide">
                        <img src="./images/slider/3.webp" class="rounded-xl" alt="">
                    </a >
                    <a href="shop.php?type=podyekbar" class="swiper-slide">
                        <img src="./images/slider/4.webp" class="rounded-xl" alt="">
                    </a >
                </div>
                <div class="swiper-pagination-wrapper">
                    <div class="swiper-pagination"></div>
                </div>

                <!-- Swiper Navigation -->
                <div
                    class="absolute z-10 bottom-5 opacity-0 invisible group-hover:opacity-100 transition-all duration-300 group-hover:visible right-6 hidden lg:flex items-center gap-x-2 child:flex-center child:w-9 child:h-9 child:cursor-pointer child:bg-white child:dark:bg-gray-800 child:text-gray-700 child:dark:text-gray-200 child:rounded-full child:shadow child-hover:text-blue-600 child-hover:dark:text-blue-500">
                    <button class="button-prev">
                        <svg class="size-5 -rotate-90">
                            <use href="#chevron" />
                        </svg>
                    </button>
                    <button class="button-next">
                        <svg class="size-5 rotate-90">
                            <use href="#chevron" />
                        </svg>
                    </button>
                </div>

            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="relative">
        <!-- CATEGORY -->
        <section class="mx-4 lg:container mt-20">
            <!-- SECTION TITLE -->
            <div
                class="flex flex-col gap-y-4 xs:flex-row items-center justify-between w-full text-center xs:text-start">
                <div class="flex items-center gap-x-2 sm:gap-x-4">
                    <span class="size-12 hidden xs:flex rounded-lg bg-white shadow-lg dark:bg-gray-800 flex-center">
                        <svg class="size-7 text-gray-700 dark:text-gray-100">
                            <use href="#squares"></use>
                        </svg>
                    </span>
                    <div class="space-y-1 md:space-y-1">
                        <h3 class="text-xl md:text-2xl font-MorabbaMedium text-gray-800 dark:text-gray-50">دسـته بندی
                            هـای
                            <span class="text-blue-600 dark:text-blue-500">محبوب</span>
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-300">جدیدترین و بروزترین دسته بندی ها</p>
                    </div>
                </div>
                <div class="w-full xs:w-auto flex justify-center items-center gap-x-2">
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
            <!-- ITEMS -->
            <div
                class="flex items-center justify-evenly flex-wrap mt-12 child:mb-8 gap-x-8 child:items-center child:flex-col child:duration-300 child:cursor-pointer child:gap-y-1 child:text-gray-800 child:dark:text-gray-300 child:relative">
                <a href="shop.php?type=POD SYSTEM" class="group flex">
                    <img src="./images/category/12.webp"
                        class="w-[100px] h-[100px] lg:w-[120px] lg:h-[120px] object-cover group-hover:grayscale group-hover:opacity-90 duration-300"
                        alt="category1" />
                    <p class="pt-1 text-sm lg:text-lg line-clamp-1">
                        Podsystem
                    </p>
                </a>
                <a href="shop.php?type=VAPE" class="group flex">
                    <img src="./images/category/11.png"
                        class="w-[100px] h-[100px] lg:w-[120px] lg:h-[120px] object-cover group-hover:grayscale group-hover:opacity-90 duration-300"
                        alt="category1" />
                    <p class="pt-1 text-sm lg:text-lg line-clamp-1">
                        Vape 
                    </p>
                </a>
                <a href="shop.php?type=IQOS" class="group flex">
                    <img src="./images/category/iqos11.png"
                        class="w-[100px] h-[100px] lg:w-[120px] lg:h-[120px] object-cover group-hover:grayscale group-hover:opacity-90 duration-300"
                        alt="category1" />
                    <p class="pt-1 text-sm lg:text-lg line-clamp-1">
                        Iqos  | سیگار الکترونیک 
                    </p>
                </a>
                <a href="shop.php?type=juice" class="group flex">
                    <img src="./images/category/10.png"
                        class="w-[100px] h-[100px] lg:w-[120px] lg:h-[120px] object-cover group-hover:grayscale group-hover:opacity-90 duration-300"
                        alt="category1" />
                    <p class="pt-1 text-sm lg:text-lg line-clamp-1">
                        JUICE | جویس
                    </p>
                </a>
                <a href="shop.php?type=NIC SALT" class="group flex">
                    <img src="./images/category/9.webp"
                        class="w-[100px] h-[100px] lg:w-[120px] lg:h-[120px] object-cover group-hover:grayscale group-hover:opacity-90 duration-300"
                        alt="category1" />
                    <p class="pt-1 text-sm lg:text-lg line-clamp-1">
                        NIC SALT | سالت نیکوتین
                    </p>
                </a>
                <a href="shop.php?type=podyekbar" class="group flex">
                    <img src="./images/category/8.webp"
                        class="w-[100px] h-[100px] lg:w-[120px] lg:h-[120px] object-cover group-hover:grayscale group-hover:opacity-90 duration-300"
                        alt="category1" />
                    <p class="pt-1 text-sm lg:text-lg line-clamp-1">
                         پاد یکبار مصرف
                    </p>

                </a>
                
             
            </div>
        </section>


        <!-- BRAND -->
        <section class="mx-4 lg:container mt-10 lg:mt-20">


       
        <div
            class="container w-full mt-10 lg:mt-20 flex flex-wrap items-center justify-between gap-6 child:text-sm child:gap-y-1 child:cursor-pointer">
            <!-- item -->
            <span class="flex-col items-center justify-center hidden md:flex">
                <img class="w-14 h-14" src="./images/svg/1.svg " alt="">
                <p class="text-gray-500 dark:text-gray-300">امکان تحویل اکسپرس</p>
            </span>
            <span class="flex flex-col items-center justify-center">
                <img class="w-14 h-14" src="./images/svg/2.svg" alt="">
                <p class="text-gray-500 dark:text-gray-300">ضمانت اصل بودن کالا</p>
            </span>
            <span class="flex flex-col items-center justify-center">
                <img class="w-14 h-14" src="./images/svg/3.svg" alt="">
                <p class="text-gray-500 dark:text-gray-300">ضمانت بازگشت کالا</p>
            </span>
            <span class="flex flex-col items-center justify-center">
                <img class="w-14 h-14" src="./images/svg/4.svg" alt="">
                <p class="text-gray-500 dark:text-gray-300">پشتیبانی 24 ساعته</p>
            </span>
            <span class="flex flex-col items-center justify-center">
                <img class="w-14 h-14" src="./images/svg/5.svg" alt="">
                <p class="text-gray-500 dark:text-gray-300">امکان پرداخت در محل</p>
            </span>
        </div>
    </main>
    
    <!-- Footer -->
<?php  include('footer.php'); ?>

    <!-- Overlay -->
    <div class="overlay"></div>
    <div class="search-overlay"></div>

<!-- Swiper CSS و JS از CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

<!-- اسکریپت‌های خودت -->
<script src="./scripts/app.js"></script>
<script src="./scripts/slider.js"></script>
<script src="./scripts/timer.js"></script>
</body>

</html>
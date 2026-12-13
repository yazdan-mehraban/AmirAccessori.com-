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
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="ms-1 text-sm  text-gray-500 md:ms-2 dark:text-gray-400">درباره ما</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- aboute us -->
        <section class="w-full  flex flex-col lg:flex-row gap-4 p-5 rounded-lg shadow bg-white dark:bg-gray-800 mt-8">
            <div class=" w-full lg:w-2/4">
                <!-- Logo -->
                <a href="index.php" class="flex flex-col text-center w-fit">
                    <span class="font-MorabbaMedium text-4xl flex items-center">
                        <span class="text-blue-500">امیر</span> اکسسوری
                    </span>
                    <p class="font-DanaMedium text-gray-400">تمامی برند های پاد و ویپ و لوازم جانبی آن </p>
                </a>

                <p class="mt-3 leading-10 text-gray-600 dark:text-gray-300">
                    به فروشگاه امیر اکسسوری خوش امدید . فروشگاهی متنوع در حوزه ی پاد ، ویپ و لوازم جانبی . ما در امیر اکسسوری با تکیه بر تجربه و تعهد به رضایت مشتریان به دنبال ارائه ی بهترین محصولات با قمیت مناسب و خدمات حرفه ای هستیم 
                </p>
                <h2 class="mt-3 font-DanaMedium text-xl"> خدمات ما</h2>
                <ul class="mt-3 text-gray-600 dark:text-gray-300 space-y-2 child:flex child:items-center child:gap-x-2">
                    <li>
                        <span class="w-3 h-3 rounded-full bg-blue-500 hidden lg:flex"></span>
                        <p>فروش انواع پاد و ویپ از برندهای معتبر.</p>
                    </li>
                    <li>
                        <span class="w-3 h-3 rounded-full bg-blue-500 hidden lg:flex"></span>
                        <p>مشاوره تخصصی پیش از خرید برای انتخاب مناسب‌ترین محصول بر اساس نیاز شما.</p>
                    </li>
                    <li>
                        <span class="w-3 h-3 rounded-full bg-blue-500 hidden lg:flex"></span>
                        <p>ارسال سریع و مطمئن به سراسر کشور با پشتیبانی کامل پس از خرید.</p>
                    </li>
                </ul>
                <h2 class="mt-3 font-DanaMedium text-xl">
                    چشم‌انداز ما
                </h2>
                <p class="mt-3 leading-10 text-gray-600 dark:text-gray-300">
                    هدف ما در امیر اکسسوری این است که به یکی از برترین مراجع خرید پاد کشور تبدیل شویم. با به‌روزرسانی مداوم موجودی، پشتیبانی متمایز و ارتقاء تجربه کاربری، در تلاشیم تا فرآیند خرید آنلاین را ساده‌تر، امن‌تر و لذت‌بخش‌تر کنیم.
                </p>

                <div class="flex items-center gap-x-4 text-gray-600 dark:text-gray-300 mt-3">
                    <span class="flex items-center gap-x-2">
                        <p>Amiraccessori</p>
                        <img class="w-5 h-5" src="./images/svg/instagram.png" alt="instagram">
                    </span>
                    <span class="flex items-center gap-x-2">
                        <p>Amiraccessori</p>
                        <img class="w-5 h-5" src="./images/svg/telegram.png" alt="telegram">
                    </span>
                </div>
            </div>
            <div class="flex justify-end w-full lg:w-2/4">
                <img src="./images/aboute/1.webp" class="rounded-lg lg:h-[35rem] object-cover w-[70%]" alt="">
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
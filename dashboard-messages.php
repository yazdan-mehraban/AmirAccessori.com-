<?php
require_once __DIR__ . '/includes/bootstrap.php';
store_require_login();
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
<?php include('sidemenu.php'); ?>
               <div class="flex flex-col shadow rounded-lg p-4 dark:bg-gray-800 bg-white mt-5 lg:mt-0">
                <div class="flex items-center justify-between">
                <h2 class="font-DanaMedium text-lg"> پیام های من:</h2>
                
                </div>
               <ul class="mt-5 space-y-3">
                    <li class="relative w-full border border-blue-300 dark:border-blue-400  p-3 md:p-4 rounded-lg">
                        <h2 class="font-DanaMedium text-lg text-blue-500">
                            پارسا وصالی عزیز سفارش شما با شماره پیگیری #1222 ارسال شد
                        </h2>
                        <div class="space-y-1.5 text-gray-600 dark:text-gray-300 mt-3 mr-2">
                            <p class="flex items-center gap-x-1">
                                1404/3/9 | 12:00
                            <svg class="size-5 mb-1">
                                <use href="#calendar"></use>
                            </svg>
                            </p>
                        <span class="absolute p-1.5 md:p-2 rounded-lg bg-blue-500/10 text-blue-500 left-4 bottom-3 flex items-center gap-x-2 cursor-pointer">
                            پیگیری سفارش
                            <svg class="size-5">
                                <use href="#arrow"></use>
                            </svg>
                        </span>
                    </li>
                    <li class="relative w-full border border-blue-300 dark:border-blue-400 p-3 md:p-4 rounded-lg">
                        <h2 class="font-DanaMedium text-lg text-green-500">
پارسا وصالی عزیز سفارش شما در حال پیگیری میباشد
                        </h2>
                        <div class="space-y-1.5 text-gray-600 dark:text-gray-300 mt-3 mr-2">
                            <p class="flex items-center gap-x-1">
                                1404/3/9 | 12:00
                            <svg class="size-5 mb-1">
                                <use href="#calendar"></use>
                            </svg>
                            </p>
                        <span class="absolute p-1.5 md:p-2 rounded-lg bg-blue-500/10 text-blue-500 left-4 bottom-3 flex items-center gap-x-2 cursor-pointer">
                            پیگیری سفارش
                            <svg class="size-5">
                                <use href="#arrow"></use>
                            </svg>
                        </span>
                    </li>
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
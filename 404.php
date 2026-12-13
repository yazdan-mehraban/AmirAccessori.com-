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

    <section class="w-full flex flex-col items-center justify-center md:my-8">
        <img class="float-animation max-w-sm object-cover h-96" src="./images/svg/404.svg" alt=""> 
        <div class="flex flex-col justify-center items-center gap-y-2">
            <h2 class="font-DanaMedium text-xl">صفحه‌ای که دنبال آن بودید پیدا نشد!</h2>
            <a href="index.php" class="flex items-center gap-x-1  text-blue-400 hover:text-blue-500 transition-all">
                بازگشت به صفحه اصلی 
                <svg class=" size-4 rotate-90">
                    <use href="#chevron" />
                </svg>
            </a>
        </div>
    </section>

   <!-- Footer -->
<?php include('footer.php'); ?>

    <!-- Overlay -->
    <div class="overlay"></div>
    <div class="search-overlay"></div>

    <script src="./scripts/app.js"></script>
</body>

</html>
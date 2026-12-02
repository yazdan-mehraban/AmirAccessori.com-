<?php
require_once __DIR__ . '/includes/bootstrap.php';
$brand = '-';
$sort = isset($_GET['sort']) ? (string) $_GET['sort'] : 'newest';
$allowedSort = ['newest', 'price_asc', 'price_desc', 'discount'];
if (!in_array($sort, $allowedSort, true)) {
    $sort = 'newest';
}
$type = isset($_GET['type']) ? (string) $_GET['type'] : 'POD SYSTEM';
if (isset($_GET['brand'])) {
    $brand = (string) $_GET['brand'];
}
$table = store_type_to_table($type);
if ($table === '') {
    store_redirect('404.php');
}
$massage = '';
if (isset($_GET['fav'])) {
    if (store_is_logged_in()) {
        $productId = (int) $_GET['fav'];
        $userId = (string) store_user_id();
        $check = mysqli_prepare($db, 'SELECT fav_id FROM favorite WHERE product_id = ? AND user_id = ? AND miz = ? LIMIT 1');
        mysqli_stmt_bind_param($check, 'iss', $productId, $userId, $table);
        mysqli_stmt_execute($check);
        $checkRes = mysqli_stmt_get_result($check);
        $bud = mysqli_fetch_assoc($checkRes);
        mysqli_stmt_close($check);
        if ($bud) {
            $del = mysqli_prepare($db, 'DELETE FROM favorite WHERE product_id = ? AND user_id = ? AND miz = ?');
            mysqli_stmt_bind_param($del, 'iss', $productId, $userId, $table);
            mysqli_stmt_execute($del);
            mysqli_stmt_close($del);
            $massage = 'محصول از علاقه‌مندی‌های شما حذف شد.';
        } else {
            $ins = mysqli_prepare($db, 'INSERT INTO favorite (user_id, product_id, miz) VALUES (?, ?, ?)');
            mysqli_stmt_bind_param($ins, 'sis', $userId, $productId, $table);
            mysqli_stmt_execute($ins);
            mysqli_stmt_close($ins);
            $massage = 'محصول به علاقه‌مندی‌ها اضافه شد.';
        }
    } else {
        $massage = 'برای افزودن به علاقه‌مندی‌ها ابتدا وارد شوید.';
    }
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
    <link rel="stylesheet" href="./styles/yazdan.css">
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
        <!--------------------------------------------------------------------------------------------------------------------------->
        <!-- Mobile -->
        <?php include('mobile.php'); ?>
    </header>

    <main class="container">
        <input type="hidden" id="type" value="<?= e($type) ?>">
        <input type="hidden" id="brand" value="<?= e($brand) ?>">
        <input type="hidden" id="sort" value="<?= e($sort) ?>">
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
                        <span class="ms-1 text-sm  text-gray-500 md:ms-2 dark:text-gray-400">پاد سیستم ها</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="flex flex-col lg:flex-row gap-4 mt-5">
            <!-- SIDE FILTER BOX -->
            <div
                class="lg:sticky top-1 h-fit lg:w-1/4 hidden lg:flex flex-col gap-y-4 items-center shadow rounded-lg py-4 dark:bg-gray-800 bg-white">
                <!-- TITLE -->
                <div class="flex items-center justify-between w-full px-2 xl:px-4">
                    <span class="flex items-center gap-x-1">
                        <p class="font-DanaMedium text-gray-700 dark:text-gray-200 text-lg">فیلترها
                        </p>
                    </span>
                    <p class="text-blue-500 dark:text-blue-400 text-sm cursor-pointer" onclick="shopFilters('del')"> حذف فیلتر‌ها</p>
                </div>
                <!-- FILTERS -->
                <div class="w-full divide-y divide-slate-200 dark:divide-gray-700/20">
                    <!-- Accordion -->
                    <div class="">
                        <button onclick="toggleAccordion(1)"
                            class="w-full flex justify-between items-center px-2 xl:px-4 pt-4 mb-4 text-gray-800 dark:text-gray-100">
                            <span>دسته بندی </span>
                            <span id="icon-1" class="text-gray-800 dark:text-gray-100">
                                <svg class="size-4 transition-transform duration-300">
                                    <use href="#chevron-left"></use>
                                </svg>
                            </span>
                        </button>
                        <div id="content-1" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="pb-3 text-gray-700 dark:text-gray-300 w-full flex flex-col gap-y-1.5">
                                <!-- item -->
                                <div class="inline-flex items-center mr-2.5 mt-1">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-on" data-ripple-dark="true">
                                        <input id="ripple-on" type="radio" name="brandFilter"  onchange="shopFilters('all')" 
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-on">
                                        همه کالاها
                                    </label>
                                </div>
                                <!-- item -->
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-2" data-ripple-dark="true">
                                        <input id="ripple-2" type="radio" name="brandFilter" onchange="shopFilters('Vaporesso')" 
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-2">
                                         Vaporesso
                                    </label>
                                </div>
                                <!-- item -->
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-3" data-ripple-dark="true">
                                        <input id="ripple-3" type="radio" name="brandFilter" onchange="shopFilters('NASTY')" 
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-3">
                                        NASTY
                                    </label>
                                </div>
                                <!-- item -->
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('Geek Vape')" 
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       Geek Vape
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('VooPoo')" 
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       VooPoo
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('UWELL')"
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       UWELL
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('Vaporesso')"
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       Vaporesso
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('Lost Vape')"
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       Lost Vape
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('Aspire')"
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       Aspire
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('SMOKE')"
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       SMOKE
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('HOTCIG')"
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       HOTCIG
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- TOGGLE SWITCH -->
                    <!-- Accordion -->
                    <div class="">
                        <button onclick="toggleAccordion(2)"
                            class="w-full flex justify-between items-center px-2 xl:px-4 py-4 text-gray-800 dark:text-gray-100">
                            <span>محدوده قیمت</span>
                            <span id="icon-1" class="text-gray-800 dark:text-gray-100">
                                <svg class="size-4 transition-transform duration-300">
                                    <use href="#chevron-left"></use>
                                </svg>
                            </span>
                        </button>
                        <div id="content-2" class="price-slider max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="pb-3 text-gray-700 dark:text-gray-300 w-full px-4">
                                <div class="wrapper mt-5">
                                    <div class="slider-bar">
                                        <div class="progress"></div>
                                    </div>
                                    <div class="range-input">
                                        <input type="range" min="0" max="1000000" value="0" class="min-range" />
                                        <input type="range" min="0" max="1000000" value="1000000" class="max-range" />
                                    </div>
                                    <div class="price-input mt-4 text-gray-800 dark:text-gray-500">
                                        <div class="field justify-start">
                                            <span class="text-sm font-DanaMedium mr-2">تومان</span>
                                            <p class="min-input">0</p>
                                        </div>
                                        <div class="field justify-end">
                                            <span class="text-sm font-DanaMedium mr-2">تومان</span>
                                            <p class="max-input">1,000,000</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- TOGGLE SWITCH -->
                    
                </div>
            </div>
            <!-- TOP FILTER BOX & PRODUCT & PAGINATION -->
            <div class="lg:w-3/4">
                <!-- MOBILE FILTERS -->
                <div class="flex lg:hidden items-center gap-x-2">
                    <!-- SORT BTN -->
                    <button class="sort-modal-open text-sm mb-4 py-1.5 px-3 app-border rounded-full flex items-center gap-x-1">
                        <svg class="size-4 text-gray-400">
                            <use href="#sort-list"></use>
                        </svg>
                        <p>مرتبط ترین</p>
                    </button>
                    <!-- SORT MODAL -->
                    <div class="sort-modal">
                        <div class="flex justify-between sort-modal-close">
                            <p>مرتب سازی بر اساس </p>
                            <svg class="size-5 text-gray-800 dark:text-gray-300">
                                <use href="#x-mark"></use>
                            </svg>
                        </div>
                        <ul class="flex w-full child:w-full child:text-center flex-col items-center justify-center divide-y divide-gray-300 dark:divide-gray-200/20 child:py-3">
                            <li>گران‌ترین</li>
                            <li> منتخب</li>
                            <li>پیشنهاد خریدارزان</li>
                        </ul>
                    </div>
                    <!-- FILTER BTN -->
                    <button class="filter-modal-open text-sm mb-4 py-1.5 px-3 app-border rounded-full flex items-center gap-x-1">
                        <svg class="size-4 text-gray-400">
                            <use href="#filter"></use>
                        </svg>
                        <p>فیلتر</p>
                    </button>
                    <!-- Filter MODAL -->
                    <div class="filter-modal">
                        <div class="flex justify-between filter-modal-close">
                            <p>فیلتر</p>
                            <svg class="size-5 text-gray-800 dark:text-gray-300">
                                <use href="#x-mark"></use>
                            </svg>
                        </div>
                          <!-- FILTERS -->
                <div class="w-full divide-y divide-slate-200 dark:divide-gray-700/20">
                    <!-- Accordion -->
                    <div class="">
                        <button onclick="toggleAccordion(3)"
                            class="w-full flex justify-between items-center px-2 xl:px-4 pt-4 mb-4 text-gray-800 dark:text-gray-100">
                            <span>دسته بندی </span>
                            <span id="icon-1" class="text-gray-800 dark:text-gray-100">
                                <svg class="size-4 transition-transform duration-300">
                                    <use href="#chevron-left"></use>
                                </svg>
                            </span>
                        </button>
                        <div id="content-3" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="pb-3 text-gray-700 dark:text-gray-300 w-full flex flex-col gap-y-1.5">
                                <!-- item -->
                                <div class="inline-flex items-center mr-2.5 mt-1">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-on" data-ripple-dark="true">
                                        <input id="ripple-on" type="radio" name="brandFilter"  onchange="shopFilters('all')" 
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-on">
                                        همه کالاها
                                    </label>
                                </div>
                                <!-- item -->
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-2" data-ripple-dark="true">
                                        <input id="ripple-2" type="radio" name="brandFilter" onchange="shopFilters('Vaporesso')" 
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-2">
                                         Vaporesso
                                    </label>
                                </div>
                                <!-- item -->
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-3" data-ripple-dark="true">
                                        <input id="ripple-3" type="radio" name="brandFilter" onchange="shopFilters('NASTY')" 
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-3">
                                        NASTY
                                    </label>
                                </div>
                                <!-- item -->
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('Geek Vape')" 
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       Geek Vape
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('VooPoo')" 
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       VooPoo
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('UWELL')"
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       UWELL
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('Vaporesso')"
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       Vaporesso
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('Lost Vape')"
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       Lost Vape
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('Aspire')"
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       Aspire
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('SMOKE')"
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       SMOKE
                                    </label>
                                </div>
                                <div class="inline-flex items-center mr-2.5">
                                    <label class="relative flex cursor-pointer items-center rounded-full p-3"
                                        for="ripple-4" data-ripple-dark="true">
                                        <input id="ripple-4" type="radio" name="brandFilter" onchange="shopFilters('HOTCIG')"
                                            class="peer relative h-5 w-5 cursor-pointer appearance-none rounded border border-slate-300 shadow hover:shadow-md transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-slate-400 before:opacity-0 before:transition-opacity checked:border-blue-500 checked:bg-blue-500 checked:before:bg-slate-400 hover:before:opacity-10 dark:bg-gray-600 dark:checked:bg-blue-500 darKchecked:bg-blue-500  " />
                                        <span
                                            class="pointer-events-none absolute top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                stroke-width="1">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                    <label class="cursor-pointer text-gray-800 dark:text-gray-400 mr-1" for="ripple-4">
                                       HOTCIG
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- TOGGLE SWITCH -->
                    
                    <!-- TOGGLE SWITCH -->
                    
                    <!-- Accordion -->
                    <div class="">
                        <button onclick="toggleAccordion(4)"
                            class="w-full flex justify-between items-center px-2 xl:px-4 py-4 text-gray-800 dark:text-gray-100">
                            <span>محدوده قیمت</span>
                            <span id="icon-1" class="text-gray-800 dark:text-gray-100">
                                <svg class="size-4 transition-transform duration-300">
                                    <use href="#chevron-left"></use>
                                </svg>
                            </span>
                        </button>
                        <div id="content-4" class="price-slider max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="pb-3 text-gray-700 dark:text-gray-300 w-full px-4">
                                <div class="wrapper mt-5">
                                    <div class="slider-bar">
                                        <div class="progress"></div>
                                    </div>
                                    <div class="range-input">
                                        <input type="range" min="0" max="1000000" value="0" class="min-range" />
                                        <input type="range" min="0" max="1000000" value="100000" class="max-range" />
                                    </div>
                                    <div class="price-input mt-4 text-gray-800 dark:text-gray-500">
                                        <div class="field justify-start">
                                            <span class="text-sm font-DanaMedium mr-2">تومان</span>
                                            <p class="min-input">0</p>
                                        </div>
                                        <div class="field justify-end">
                                            <span class="text-sm font-DanaMedium mr-2">تومان</span>
                                            <p class="max-input">1,000,000</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- TOGGLE SWITCH -->
                    
                </div>
                    </div>
                    <span class="text-sm text-gray-400 ms-auto py-1.5 px-4">۱3,۰۴۰ کالا </span>
                </div>
                <!-- TOP FILTER BOX -->
                <div class="hidden lg:flex items-center justify-between  mb-6">
                   <div class="flex items-center gap-x-5">
                    <div class="flex items-center gap-x-2">
                        <svg class="size-6 text-gray-400">
                            <use href="#sort-list"></use>
                    </svg>
                        <h2 class="font-DanaDemiBold text-gray-400">مرتب سازی :</h2>
                    </div>
                    <ul
                        class="flex items-center gap-x-1 lg:gap-x-4 child:transition-all child:cursor-pointer child:rounded-lg child:px-1 child:py-1 child:text-sm child:lg:text-base">
                        <li class="text-gray-400" id="src1" onclick="sourcePrice('src1')">ارزان ترین</li>
                        <li class="text-gray-400" id="src2" onclick="sourcePrice('src2')">گران ترین</li>
                    </ul>
                   </div>

                </div>
                <!-- PRODUCTS -->
                <div id="shopProducts" class="grid grid-cols-1 xxs:grid-cols-2 xs:grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-3 xs:gap-2 sm:gap-4">
                    
                    <?php 
                    
                    
                    ?>

                <!-- PAGINATION -->
                
            </div>
        </div>
    </main>
    <!--------------------------------------------------------------------------------------------------------------------------->
    <!-- Footer -->
<?php  include('footer.php'); ?>
    <!-- Overlay -->
    <div class="overlay"></div>
    <div class="search-overlay"></div>
    <script src="./scripts/alert.js"></script>
    <script src="./scripts/app.js"></script>
    <script>
        loadShopProducts();
        function currentSort() {
            var el = document.getElementById('sort');
            return el ? el.value : 'newest';
        }
        function loadShopProducts(){
            let type = document.getElementById('type').value;
            let brand = document.getElementById('brand').value;
            let sort = currentSort();
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById('shopProducts').innerHTML = this.responseText;
                }
            };
            xmlhttp.open("GET", "ajaxShopCard.php?type=" + encodeURIComponent(type) + "&brand=" + encodeURIComponent(brand) + "&sort=" + encodeURIComponent(sort), true);
            xmlhttp.send();
        }
        function productFavorite(id){}
        function alertFav(){
            alert("برای اضافه کردن محصولات به علاقمندی ها باید ابتدا اکانت بسازید");
        }
        function addCard(){}
        function shopFilters(filter){
            let type = document.getElementById('type').value;
            document.getElementById('brand').value = filter;
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById('shopProducts').innerHTML = this.responseText;
                }
            };
            xmlhttp.open("GET", "ajaxShopCard.php?type=" + encodeURIComponent(type) + "&brand=" + encodeURIComponent(filter) + "&sort=" + encodeURIComponent(currentSort()), true);
            xmlhttp.send();
        }
        function sourcePrice(src){
            var sortEl = document.getElementById('sort');
            if(src == 'src1'){
                let src1 = document.getElementById('src1');
                let src2 = document.getElementById('src2');
                src1.className = "text-blue-500";
                src2.className = "text-gray-400";
                if (sortEl) sortEl.value = 'price_asc';
                loadShopProducts();
            }
            if(src == 'src2'){
                let src1 = document.getElementById('src1');
                let src2 = document.getElementById('src2');
                src1.className = "text-gray-400";
                src2.className = "text-blue-500";
                if (sortEl) sortEl.value = 'price_desc';
                loadShopProducts();
            }
            
        } 
    </script>
</body>
</html>
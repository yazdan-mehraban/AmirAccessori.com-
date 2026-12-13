<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (store_is_logged_in() && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_delete'])) {
    store_require_csrf();
    $del = (string) $_POST['cart_delete'];
    if ($del === 'all') {
        store_cart_clear($db, store_user_id());
    } else {
        store_cart_remove_item($db, store_user_id(), (int) $del);
    }
    store_redirect('shopping-cart.php');
}

// Legacy GET delete — still ownership-checked but prefer POST+CSRF above.
if (store_is_logged_in() && isset($_GET['del'])) {
    $del = (string) $_GET['del'];
    if ($del === 'all') {
        store_cart_clear($db, store_user_id());
    } else {
        store_cart_remove_item($db, store_user_id(), (int) $del);
    }
    store_redirect('shopping-cart.php');
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>سبد خرید | امیر اکسسوری</title>
    <link rel="stylesheet" href="./styles/app.css">
    <link rel="stylesheet" href="./styles/site.css">
    <link rel="stylesheet" href="./swiper/swiper.css">
    <script>
        if (localStorage.theme === "dark" || (!("theme" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
            document.documentElement.classList.add("dark");
        } else {
            document.documentElement.classList.remove("dark");
        }
    </script>
</head>
<body>
<?php include('icons.php'); ?>
<?php include('header.php'); ?>
<?php include('mobile.php'); ?>
</header>

<main class="container">
    <nav class="flex mt-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li>
                <a href="index.php" class="inline-flex items-center text-sm gap-x-1 text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                    <svg class="size-4 mb-0.5"><use href="#home" /></svg>
                    صفحه اصلی
                </a>
            </li>
            <li aria-current="page">
                <span class="ms-1 text-sm text-gray-500 md:ms-2 dark:text-gray-400">سبد خرید</span>
            </li>
        </ol>
    </nav>

    <section id="sectionItem"
        class="flex flex-col lg:flex-row justify-between items-start gap-4 child:rounded-lg child:bg-white child:dark:bg-gray-800 child:shadow child:p-4 mt-5">
    </section>
</main>

<?php include('footer.php'); ?>
<div class="overlay"></div>
<div class="search-overlay"></div>
<script src="./scripts/app.js"></script>
<script>
function shopCardServer() {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById('sectionItem').innerHTML = this.responseText;
        }
    };
    xmlhttp.open('GET', 'ajaxShopCard.php?shop-menu=1', true);
    xmlhttp.send();
}
function itemIncrease(id) {
    if (typeof storeAdjustCart === 'function') storeAdjustCart(id, 'increase');
}
function itemDecrease(id) {
    if (typeof storeAdjustCart === 'function') storeAdjustCart(id, 'decrease');
}
shopCardServer();
</script>
</body>
</html>

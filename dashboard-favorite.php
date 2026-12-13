<?php
require_once __DIR__ . '/includes/bootstrap.php';
store_require_login();
$user = store_current_user();
$user_id = (string) $user['id'];

if (isset($_GET['del'])) {
    $del = (int) $_GET['del'];
    if ($del > 0) {
        $deleteStmt = mysqli_prepare($db, 'DELETE FROM favorite WHERE fav_id = ? AND user_id = ?');
        mysqli_stmt_bind_param($deleteStmt, 'is', $del, $user_id);
        mysqli_stmt_execute($deleteStmt);
        mysqli_stmt_close($deleteStmt);
    }
    store_redirect('dashboard-favorite.php');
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
               <div class="flex flex-col rounded-lg p-4  mt-5 lg:mt-0">
               <span class="flex items-center justify-between">
                 <span class="flex items-center gap-x-2">
                    <svg class="size-7">
                            <use href="#heart"></use>
                    </svg>
                    <h2 class="font-DanaMedium text-lg">محصولات مورد علاقه من:</h2>
                </span>
               </span>
                <!-- PRODUCTS -->
              <div class="grid grid-cols-1 xxs:grid-cols-2 xs:grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-3 xs:gap-2 sm:gap-4 mt-5 ">

                        <?php
                        $favStmt = mysqli_prepare($db, 'SELECT fav_id, product_id, miz FROM favorite WHERE user_id = ? ORDER BY fav_id DESC');
                        mysqli_stmt_bind_param($favStmt, 's', $user_id);
                        mysqli_stmt_execute($favStmt);
                        $favRes = mysqli_stmt_get_result($favStmt);
                        while ($fav = mysqli_fetch_assoc($favRes)) {
                            $table = (string) $fav['miz'];
                            if (!store_is_valid_product_table($table)) {
                                continue;
                            }
                            $product = store_get_product($db, $table, (int) $fav['product_id'], false);
                            if (!$product) {
                                continue;
                            }
                            $type = store_table_to_type($table);
                            $product_id = (int) $product['id'];
                            $title = (string) $product['title'];
                            $price = (int) $product['price'];
                            $darsad = (int) $product['discount'];
                            $image = (string) $product['image'];
                            $image2 = (string) $product['image2'];
                            $fav_id = (int) $fav['fav_id'];
                            $final_price = store_product_unit_price($price, $darsad);
                            echo '
                    <!-- PRODUCT ITEM -->
                    <div class=" product-card group">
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
                                    <button class="rounded-full p-1.5 app-border app-hover" style="background-color:red;">
                                    <a href="dashboard-favorite.php?del=' . (int) $fav_id . '">
                                        <svg class="size-4">
                                            <use href="#heart"></use>
                                        </svg>
                                    </a>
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
                            
                        </div>
                                <a href="product-details.php?id=' . (int) $product_id . '&type=' . urlencode($type) . '">
                            <img class="product-card_img group-hover:opacity-0 absolute" src="./images/products/' . e($image) . '"
                                alt="">
                            <img class="product-card_img opacity-0 group-hover:opacity-100"
                                src="./images/products/' . e($image2) . '" alt="">
                        </a>
                        <!--  product footer -->
                        <div class="space-y-2">
                            <a href="product-details.php?id=' . (int) $product_id . '&type=' . urlencode($type) . '" class="product-card_link">
                                ' . e($title) . '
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
                                    <del>' . number_format($price) . ' <h6>تومان</h6></del>
                                    <p>' . number_format($final_price) . '</p>
                                    <span>تومان</span>
                                </div>
                            </div>
                        </div>
                   </div>
                    
                                ';
                        }
                        mysqli_stmt_close($favStmt);
                        ?>
                        
                        
                 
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
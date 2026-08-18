<?php
require('test.php');
if(isset($_GET['del'])){
    $del = $_GET['del'];
    $delete=mysqli_query($db," DELETE FROM favorite WHERE fav_id='$del' ");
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
                        $sql2 = mysqli_query($db,"SELECT * FROM favorite GROUP BY miz");
                        while($miz=mysqli_fetch_assoc($sql2)){
                            $table = $miz['miz'];
                            $sql3 = mysqli_query($db,"SELECT * FROM favorite LEFT JOIN $table ON favorite.product_id=$table.id WHERE miz='$table' AND user_id='$user_id'");
                            while($product=mysqli_fetch_assoc($sql3)){
                                switch($table){
                                    case 'pods_products';
                                        $type = 'POD SYSTEM';
                                        break;
                                    case 'podmod_products';
                                        $type = 'POD MOD';
                                        break;
                                    case 'vape_products';
                                        $type = 'VAPE';
                                        break;
                                    case 'IQOS';
                                        $table = 'iqos_products';
                                        break;
                                    case 'COIL';
                                        $table = 'coil_products';
                                        break;
                                    case 'juice_products';
                                        $type = 'juice';
                                        break;
                                    case 'podekbar_products';
                                        $type = 'podyekbar';
                                        break;
                                    case 'salt_products';
                                        $type = 'NIC SALT';
                                        break;
                                }
                                $product_id=$product['id'];
                                $title = $product['title'];
                                $price = $product['price'];
                                $darsad = $product['%'];
                                $image = $product['image'];
                                $image2 = $product['image2'];
                                $fav_id= $product['fav_id'];
                                $final_price = $price * (1 - ($darsad / 100));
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
                                    <a href="dashboard-favorite.php?del='.$fav_id.'">
                                        <svg class="size-4">
                                            <use href="#heart"></use>
                                        </svg>
                                    <a>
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
                                <a href="product-details.php?id='.$product_id.'&type='.$type.'">
                            <img class="product-card_img group-hover:opacity-0 absolute" src="./images/products/'.$image.'"
                                alt="">
                            <img class="product-card_img opacity-0 group-hover:opacity-100"
                                src="./images/products/'.$image2.'" alt="">
                        </a>
                        <!--  product footer -->
                        <div class="space-y-2">
                            <a href="product-details.php?id='.$product_id.'&type='.$type.'" class="product-card_link">
                                '.$title.'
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
                                    <del>'.$price.' <h6>تومان</h6></del>
                                    <p>'.$final_price.'</p>
                                    <span>تومان</span>
                                </div>
                            </div>
                        </div>
                   </div>
                    
                                ';
                            }
                        }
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
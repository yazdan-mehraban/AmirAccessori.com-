<?php
require('test.php');
if(isset($_GET['product_id'])){
    $id = $_GET['product_id'];
    $tedad = $_GET['tedad'];
    $user_id = $_COOKIE['id'];
    $sqll=mysqli_query($db," UPDATE `sabad` SET tedad='$tedad' WHERE sabad_id='$id' ");
}
if(isset($_GET['searchInput'])){
    $searchInput=$_GET['searchInput'];
    $category = ["pods_products","vape_products","salt_products","juice_products","podmod_products","podekbar_products"];
    $i =0;

    while($i < count($category)){
        $table=$category[$i];
        $searchSQL = mysqli_query($db," SELECT * FROM `$table` WHERE title LIKE '%$searchInput%' AND del='0' LIMIT 6 ");
        $i++;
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
        while($results=mysqli_fetch_assoc($searchSQL)){
            $product_id=$results['id'];
            $title=$results['title'];
            echo '
            
                                <li>
                                    <a href="product-details.php?type='.$type.'&id='.$product_id.'" class="flex items-center gap-x-2">
                                        <svg class="size-5">
                                            <use href="#search" />
                                        </svg>
                                        '.$title.'
                                    </a>
                                    <svg class="size-4">
                                        <use href="#arrow-up-right" />
                                    </svg>
                                </li>
                        
            ';
        }
    }
}
if(isset($_GET['searchInputMobile'])){
    $searchInput=$_GET['searchInputMobile'];
    $category = ["pods_products","vape_products","salt_products","juice_products","podmod_products","podekbar_products"];
    $i =0;

    while($i < count($category)){
        $table=$category[$i];
        $searchSQL = mysqli_query($db," SELECT * FROM `$table` WHERE title LIKE '%$searchInput%' AND del='0' LIMIT 6 ");
        $i++;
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
        case 'juice_products';
            $type = 'juice';
            break;
        case 'podekbar_products';
            $type = 'podyekbar';
            break;
        case 'salt_products';
            $type = 'NIC SALT';
            break;
        case 'COIL';
            $table = 'coil_products';
            break;
}
        while($results=mysqli_fetch_assoc($searchSQL)){
            $product_id=$results['id'];
            $title=$results['title'];
            echo '
            
                                <li>
                                    <a href="product-details.php?type='.$type.'&id='.$product_id.'" class="flex items-center gap-x-2">
                                        <svg class="size-5">
                                            <use href="#search" />
                                        </svg>
                                        '.$title.'
                                    </a>
                                    <svg class="size-4">
                                        <use href="#arrow-up-right" />
                                    </svg>
                                </li>
                        
            ';
        }
    }
}
if(isset($_GET['shop-menu'])){
    $accountButton="";
    $shoppingCard="";
    $products="";
    $footer="";
    $prArray = [];
    $j=0;
    if(isset($_COOKIE['phonenumber']) && strlen($_COOKIE['phonenumber'])==11){
                        $namefull = $_COOKIE['namefull'];
                        $user_id = $_COOKIE['id'];
                    $sql1 = mysqli_query($db,"SELECT * FROM sabad WHERE user_id=$user_id");
                    $i = 0;
                    while($row=mysqli_fetch_assoc($sql1)){
                        $i = $i + 1;
                    }
                        $accountButton= '
                    
                        <a href="dashboard.php"  class="flex items-center gap-x-1">
                            <svg class="size-5">
                                <use href="#user" />
                            </svg>
                            <p> '.$namefull.' </p>
                        </a>
                        <div class="absolute dark:border-none border border-gray-100 w-52 p-2 bg-white text-gray-900 dark:text-gray-100 flex flex-col gap-y-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-hover:top-12 transition-all delay-100 dark:bg-gray-700 top-20 rounded-lg text-base shadow child:transition-all duration-300 child:py-1.5 child:px-2 z-30 child:rounded-lg child:w-full">
                            <a href="dashboard-orders.php"
                                class="flex items-center gap-x-2  hover:bg-blue-500 hover:text-gray-100">
                                <svg class="h-5 w-5">
                                    <use href="#user"></use>
                                </svg>
                                سفارشات من
                            </a>
                            <a href="dashboard-messages.php"
                                class="flex items-center gap-x-2  hover:bg-blue-500 hover:text-gray-100">
                                <svg class="h-5 w-5">
                                    <use href="#envelope"></use>
                                </svg>
                                لیست پیام ها
                            </a>
                            <a href="dashboard-account.php"
                                class="flex items-center gap-x-2  hover:bg-blue-500 hover:text-gray-100">
                                <svg class="h-5 w-5">
                                    <use href="#cog"></use>
                                </svg>
                                اطلاعات کاربری
                            </a>
                            <a href="logout.php"
                                class="flex items-center gap-x-2  hover:bg-red-500 dark:hover:bg-red-500 hover:text-gray-100">
                                <svg class="h-5 w-5">
                                    <use href="#arrow-left-end"></use>
                                </svg>
                                خروج از حساب
                            </a>
                        </div>
                    ';
                    $sunButton= '
                    
                        <svg class="inline-block dark:hidden size-6">
                            <use href="#moon" />
                        </svg>
                        <svg class="hidden dark:inline size-6">
                            <use href="#sun" />
                        </svg>
                    ';
                    $shopButton='
                    <!-- Shoping cart -->
                    
                        <svg class="size-6">
                            <use href="#shopping-bag" />
                        </svg>
                        <span class="absolute -top-1 -right-1 flex h-4 w-4">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-600 opacity-75"></span>
                            <span
                                class="relative inline-flex rounded-full h-4 w-4 bg-red-500 text-xs pt-1 flex-center text-white">'.$i.'</span>
                        </span>
                    
                    ';
                    $sql2 = mysqli_query($db,"SELECT * FROM sabad GROUP BY miz");
                    $total_price = 0;
                    $total_takhfif = 0 ;
                    $total_final = 0;
                    while($miz=mysqli_fetch_assoc($sql2)){
                        $table = $miz['miz'];
                        $sql3 = mysqli_query($db,"SELECT * FROM sabad LEFT JOIN $table ON sabad.product_id=$table.id WHERE miz='$table' AND user_id='$user_id'");
                        while($product=mysqli_fetch_assoc($sql3)){
                            $title = $product['title'];
                            $product_idd=$product['sabad_id'];
                            $tedad = $product['tedad'];
                            $price1 = $product['price'];
                            $price2 = $price1 * $tedad;
                            $darsad = $product['%'];
                            $image = $product['image'];
                            $choice = isset($product['choice']) ? trim($product['choice']) : '';
                            $choiceLine = $choice !== '' ? '<p class="text-xs text-gray-400 mt-1">گزینه: '.htmlspecialchars($choice, ENT_QUOTES, 'UTF-8').'</p>' : '';
                            $product_price = $price1 * (1 - ($darsad / 100));
                            $final_price = $product_price * $tedad;
                            $takhfif = $final_price - $price2;
                            $total_price = $total_price + $price2;
                            $total_final = $total_final + $final_price;
                            $total_takhfif = $total_price - $total_final;
                            setcookie('final', $total_final , time() + (86400 * 30), "/");
                            setcookie('price', $total_price , time() + (86400 * 30), "/");
                            setcookie('takhfif', $total_takhfif , time() + (86400 * 30), "/");
                               $products= '
                        <!-- MAIN -->
                        
                            <!-- CART ITEM -->
                            <div class="grid grid-cols-12 gap-x-2 w-full py-4 cursor-pointer">
                                <!-- img -->
                                <div class="col-span-4 w-24 h-20">
                                    <img src="./images/products/'.$image.'" class="rounded-lg" alt="product">
                                </div>
                                <!-- detail -->
                                <div class="col-span-8 flex flex-col justify-between">
                                    <h2 class="font-DanaMedium line-clamp-2">
                                        '.$title.'
                                    </h2>
                                    '.$choiceLine.'
                                    <div class="flex items-center justify-between gap-x-2 mt-2">
                                    
                                        <button 
                                            class="w-20 flex items-center justify-between gap-x-1 rounded-lg border border-gray-200 dark:border-white/20 py-1 px-2">
                                            <svg class="size-4 increment text-green-600" onclick="increase('.$product_idd.','.$tedad.')">
                                                <use href="#plus"></use>
                                            </svg>
                                            <input type=hidden value='.$product_idd.' id="productId" > 
                                            <input type="number" name="customInput" id="customInput" min="1" max="20"
                                                value='.$tedad.' class="custom-input w-4 mr-2 text-sm">   
                                            <svg class="size-4 decrement text-red-500" onclick="decrease('.$product_idd.','.$tedad.')">
                                                <use href="#minus"></use>
                                            </svg>
                                        </button>
                                    
                                        <p class="text-lg text-blue-500 dark:text-blue-400 font-DanaMedium">'.number_format($product_price).'
                                            <span class="font-Dana text-sm">تومان</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        
                        
                    ';
                    $prArray[$j]=$products;
                    $j++;   
                    }
                    }
                    $priceResult= '
                        <!-- FOOTER -->
                        
                            <div>
                                <p class="text-gray-500 dark:text-gray-300 text-sm">مبلغ قابل پرداخت :</p>
                                <p class="text-lg text-blue-500 dark:text-blue-400 font-DanaDemiBold">'.number_format($total_final).'
                                    <span class="font-Dana text-sm">تومان</span>
                                </p>
                            </div>
                            <a href="shopping-cart.php?final='.$total_final.'&price='.$total_price.'&takhfif='.$total_takhfif.'"
                                class="py-2 px-4 bg-blue-600 flex-center hover:bg-blue-700 transition-all rounded-lg text-gray-200">
                                مشاهده سبد خرید
                            </a>
    
                    ';
                    echo json_encode([
                        "login" => 1,
                        "val1" => $accountButton,
                        "val2" => $sunButton,
                        "val3" => $shopButton,
                        "val4" => $prArray,
                        "val5" => $priceResult
                    ]);
                    }else{
                        $accountButton= '
                        
                        <a href="#"  class="flex items-center gap-x-1">
                            <svg class="size-5">
                                <use href="#user" />
                            </svg>
                            <p>حساب کاربری</p>
                        </a>
                        <div class="absolute dark:border-none border border-gray-100 w-52 p-2 bg-white text-gray-900 dark:text-gray-100 flex flex-col gap-y-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-hover:top-12 transition-all delay-100 dark:bg-gray-700 top-20 rounded-lg text-base shadow child:transition-all duration-300 child:py-1.5 child:px-2 z-30 child:rounded-lg child:w-full">
                            <a href="login.php"
                                class="flex items-center gap-x-2  hover:bg-blue-500 hover:text-gray-100">
                                <svg class="h-5 w-5">
                                    <use href="#user"></use>
                                </svg>
                                 ورود به حساب
                            </a>
                            <a href="signin.php"
                                class="flex items-center gap-x-2  hover:bg-blue-500 hover:text-gray-100">
                                <svg class="h-5 w-5">
                                    <use href="#arrow-left-end"></use>
                                </svg>
                                ایجاد حساب کاربری
                            </a>
                        </div>
                        ';
                        $sunButton ='
                        <svg class="inline-block dark:hidden size-6">
                            <use href="#moon" />
                        </svg>
                        <svg class="hidden dark:inline size-6">
                            <use href="#sun" />
                        </svg>
                    ';
                    $shopButton ='
                    <!-- Shoping cart -->
                        <svg class="size-6">
                            <use href="#shopping-bag" />
                        </svg>
                        <span class="absolute -top-1 -right-1 flex h-4 w-4">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-600 opacity-75"></span>
                            <span
                                class="relative inline-flex rounded-full h-4 w-4 bg-red-500 text-xs pt-1 flex-center text-white">0</span>
                        </span>
                    <!-- Cart -->
                    
                        <!-- HEADER -->
                        ';
                        $products='
                        <!-- MAIN -->
                        
                            <!-- CART ITEM -->
                            <div class="grid grid-cols-12 gap-x-2 w-full py-4 cursor-pointer">
                                <!-- img -->
                                
                                <!-- detail -->
                                <div class="col-span-8 flex flex-col justify-between">
                                    <h2 class="font-DanaMedium line-clamp-2">
                                        درصورت نیاز به سبد خرید اول ثبت نام کنید.
                                    </h2>
                                    <div class="flex items-center justify-between gap-x-2 mt-2">
                                        
                                        <p class="text-lg text-blue-500 dark:text-blue-400 font-DanaMedium">0
                                            <span class="font-Dana text-sm">تومان</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        
                        <!-- FOOTER -->
                        ';
                        $footer='
                            <div>
                                <p class="text-gray-500 dark:text-gray-300 text-sm">مبلغ قابل پرداخت :</p>
                                <p class="text-lg text-blue-500 dark:text-blue-400 font-DanaDemiBold">0
                                    <span class="font-Dana text-sm">تومان</span>
                                </p>
                            </div>
                            
                        </div>
                        ';
                        echo json_encode([
                        "val1" => $accountButton,
                        "val2" => $sunButton,
                        "val3" => $shopButton,
                        "val4" => $products,
                        "val5" => $footer
                    ]);
                    }
}
?>
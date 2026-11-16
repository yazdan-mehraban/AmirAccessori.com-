<?php
require('test.php');
if(isset($_COOKIE['final'])){
    $total_final=0;
    $total_price=0;
    $total_takhfif=0;
}
if(isset($_GET['shop-menu'])){
    if(isset($_COOKIE['phonenumber'])){
    $user_id = $_COOKIE['id'];
    if(isset($_GET['del'])){
        $del = $_GET['del'];
        if($del=='all'){
            $delete = mysqli_query($db," DELETE FROM sabad WHERE user_id='$user_id' ");
            echo '
                <meta http-equiv="refresh" content="0; url=shopping-cart.php" >
            ';
        }else{
            $delete = mysqli_query($db," DELETE FROM sabad WHERE sabad_id='$del' ");
            echo '
                <meta http-equiv="refresh" content="0; url=shopping-cart.php" >
            ';
        }
    }
    $user_id = $_COOKIE['id'];
    $sql1 = mysqli_query($db,"SELECT * FROM sabad WHERE user_id=$user_id");
    $i = 0;
    while($row=mysqli_fetch_assoc($sql1)){
        $i = $i + 1;
    }
    echo '
     <!-- shopping cart -->
        
            <!-- products -->
            <div class="w-full lg:w-3/4 flex flex-col gap-y-8 ">
                <!-- shopping cart header -->
                <div class="flex items-center justify-between">
                    <span class="flex items-center gap-x-2">
                        <h2 class="font-DanaMedium text-xl">سبد خرید</h2>
                        <p class="text-gray-400">('.$i.' کالا)</p>
                    </span>
                    <span class="flex items-center gap-x-1 text-red-600 dark:text-white cursor-pointer">
                        <a href="shopping-cart.php?del=all" class="mt-1 font-DanaMedium ">حذف همه</a>
                        <svg class="w-5 h-5">
                            <use href="#trash"></use>
                        </svg>
                    </span>
                </div>
                <div id="productItem"
                    class="w-full flex flex-col gap-y-4 child:p-2 lg:child:p-4 ">
                
    ';
    $sql2 = mysqli_query($db," SELECT * FROM sabad GROUP BY miz ");
    while($miz=mysqli_fetch_assoc($sql2)){
        $table = $miz['miz'];
        $smth3 = mysqli_query($db," SELECT * FROM sabad LEFT JOIN $table ON sabad.product_id=$table.id WHERE user_id='$user_id' AND miz='$table' ");
        while($mahsul=mysqli_fetch_assoc($smth3)){
            $sabad_id= $mahsul['sabad_id'];
            $title = $mahsul['title'];
                            $product_idd=$mahsul['sabad_id'];
                            $tedad = $mahsul['tedad'];
                            $price1 = $mahsul['price'];
                            $price2 = $price1 * $tedad;
                            $darsad = $mahsul['%'];
                            $image = $mahsul['image'];
                            $choice = isset($mahsul['choice']) ? trim($mahsul['choice']) : '';
                            $choiceHtml = '';
                            if ($choice !== '') {
                                $choiceSafe = htmlspecialchars($choice, ENT_QUOTES, 'UTF-8');
                                $choiceHtml = '<li><p class="mt-1">گزینه: '.$choiceSafe.'</p></li>';
                            }
                            $product_price = $price1 * (1 - ($darsad / 100));
                            $final_price = $product_price * $tedad;
                            $takhfif = $final_price - $price2;
                            $total_price = $total_price + $price2;
                            $total_final = $total_final + $final_price;
                            $total_takhfif = $total_price - $total_final;

            echo '
                <!-- PRODUCT ITEMS -->
                
                    <!-- PRODUCT ITEM -->
                    <div class="w-full flex justify-between relative border-b-2 border-gray-200 dark:border-white/20 ">
                        <div class="flex flex-col sm:flex-row items-center gap-6">
                            <!-- IMG AND COUNT BTN -->
                            <div class="flex w-fit flex-col">
                                <img src="./images/products/'.$image.'" class="w-36" alt="">
                                <button
                                    class="flex items-center justify-between gap-x-1 rounded-lg border border-gray-200 dark:border-white/20 py-1 px-2">
                                    <svg class="w-4 h-4 increment text-green-600" onclick="itemIncrease('.$sabad_id.','.$tedad.')">
                                        <use href="#plus"></use>
                                    </svg>
                                    <input type="number" name="customInput" id="customInput" min="1" max="20" value="'.$tedad.'"
                                        class="custom-input mr-8 text-lg bg-transparent">
                                    <svg class="w-4 h-4 decrement text-red-500" onclick="itemDecrease('.$sabad_id.','.$tedad.')">
                                        <use href="#minus"></use>
                                    </svg>
                                </button>
                            </div>
                            <!-- information and name product -->
                            <div class="flex flex-col gap-y-4">
                                <h2 class="font-DanaMedium line-clamp-1">
                                    '.$title.'
                                </h2>
                                <ul
                                    class="space-y-3 child:text-sm text-gray-400 child:flex child:items-center child:gap-x-1.5">
                                    '.$choiceHtml.'
                                    <li>
                                        <svg class="w-5 h-5">
                                            <use href="#shield"></use>
                                        </svg>
                                        
                                    </li>
                                    <li>
                                        <svg class="w-5 h-5">
                                            <use href="#truck"></use>
                                        </svg>
                                        <p class="mt-1">ارسال 1 تا 6 روز کاری</p>
                                    </li>
                                </ul>
                                <span class="flex items-center gap-x-1 text-gray-700 dark:text-gray-300 font-DanaMedium mt-4">
                                    <p class="font-DanaMedium text-xl">'.number_format($final_price).'</p>
                                    <p class="text-lg">تومان</p>
                                </span>
                                <span
                                    class="absolute bottom-3 left-0 text-blue-500 flex sm:hidden items-center gap-x-1 text-sm cursor-pointer">
                                    
                                    <p class="flex sm:hidden">خرید بعدی</p>
                                    <svg class="w-4 h-4">
                                        <use href="#chevron-left"></use>
                                    </svg>
                                </span>
                                <svg class=" flex sm:hidden absolute top-0 left-0 w-5 h-5">
                                    <use href="#close"></use>
                                </svg>
                            </div>
                        </div>
                        <div class="hidden sm:flex items-end justify-between flex-col">
                            <svg class="w-5 h-5 cursor-pointer">
                                <a href="shopping-cart.php?del='.$sabad_id.'"><use href="#x-mark"></use></a>
                            </svg>
                        </div>
                    </div>
                    

                
            

            
            ';
        }  
    }

        echo '
        
            </div>
            </div>
            <div id="productFooter"
                class="w-full lg:w-1/4 lg:sticky top-5 flex flex-col gap-y-4">
    <!-- PRICE BOX -->
            
                <!-- PRICE -->
                <ul class="child:flex child:items-center child:justify-between space-y-8">
                    <li>
                        <p>قیمت کالاها('.$i.')</p>
                        <p class="flex gap-x-1 text-gray-600 dark:text-gray-300 ">'.number_format($total_price).' <span class="hidden xl:flex">تومان</span></p>
                    </li>
                    <li>
                        <p>تخفیف </p>
                        <p class="font-DanaMedium text-gray-700 dark:text-gray-200">'.number_format($total_takhfif).' تومان  </p>
                    </li>
                    <li class="border-t-2 border-dashed border-gray-400 pt-8">
                        <p> مبلغ نهایی  :</p>
                        <p>'.number_format($total_final).' تومان</p>
                    </li>
                </ul>

                <a href="./checkout.php"
                    class="w-full mt-4 flex items-center gap-x-1 justify-center bg-blue-500 text-white hover:bg-blue-600 transition-all rounded-lg shadow py-2">
                    تایید و تکمیل سفارش
                    <svg class="w-5 h-5">
                        <use href="#shopping-bag"></use>
                    </svg>
                </a>

            </div>
            </div>
        
    ';
    
    
}else{
    echo '
         <!-- shopping cart -->
        <section
            class="flex flex-col lg:flex-row justify-between items-start gap-4 child:rounded-lg child:bg-white child:dark:bg-gray-800 child:shadow child:p-4 mt-5">
            <!-- products -->
            <div class="w-full lg:w-3/4 flex flex-col gap-y-8 ">
                <!-- shopping cart header -->
                <div class="flex items-center justify-between">
                    <span class="flex items-center gap-x-2">
                        <h2 class="font-DanaMedium text-xl">سبد خرید</h2>
                        <p class="text-gray-400">(0 کالا)</p>
                    </span>
                    <span class="flex items-center gap-x-1 text-red-600 dark:text-white cursor-pointer">
                        <a href="shopping-cart.php?del=all" class="mt-1 font-DanaMedium ">حذف همه</a>
                        <svg class="w-5 h-5">
                            <use href="#trash"></use>
                        </svg>
                    </span>
                </div>   
                <div class="flex flex-col gap-y-4">
                                <h2 class="font-DanaMedium line-clamp-1">
                                    برای افزودن محصولات به سبد خرید باید اول ثبت نام کنید.
                                </h2>
                                </div>
    ';
    
}
}
if(isset($_GET['type']) && isset($_GET['brand'])){
    $action = "";
    if(isset($_COOKIE['id'])){
        $action = " onclick='productFavorite()' ";
    }else{
        $action = "onclick='alertFav()'";
    }
    $style=' ';
    $style2="background-color: #29765b;";
    $type=$_GET['type'];
    $brand=$_GET['brand'];
    if($brand=='all'){
        $brand='-';
    }elseif($brand == 'del'){
        echo '<meta http-equiv="refresh" content="0; url=shop.php?type='.$type.'">';
        exit();
    }
    $massage=' ';
    switch($type){
    case 'POD SYSTEM';
        $table = 'pods_products';
        break;
    case 'POD MOD';
        $table = 'podmod_products';
        break;
    case 'VAPE';
        $table = 'vape_products';
        break;
    case 'IQOS';
        $table = 'iqos_products';
        break;
    case 'juice';
        $table = 'juice_products';
        break;
    case 'podyekbar';
        $table = 'podekbar_products';
        break;
    case 'NIC SALT';
        $table = 'salt_products';
        break;
    case 'COIL';
        $table = 'coil_products';
        break;
    }
    $allowed_tables = [
    'pods_products',
    'vape_products',
    'iqos_products',
    'coil_products',
    'salt_products',
    'juice_products',
    'podmod_products',
    'podekbar_products'
    ];
    if (!in_array($table, $allowed_tables)) {
        header("Location: 404.php");
        exit();
    }
    if($brand!='-'){
        $sql = mysqli_query($db," SELECT * FROM $table WHERE del='0' AND brand='$brand' ");
    }else{
        $sql = mysqli_query($db,"SELECT * FROM $table where del='0'");
    }
    while ($row=mysqli_fetch_assoc($sql)){
                        $id = $row['id'];
                        $name=$row['title'];
                        $takhfif = $row['%'];
                        $price = $row['price'];
                        $img1 = $row['image'];
                        $img2 = $row['image2'];
                        $style =' ';
                        if(isset($_COOKIE['id'])){
                            $user_id=$_COOKIE['id'];
                            $sql2=mysqli_query($db," SELECT * FROM favorite WHERE user_id='$user_id' ");
                            while($fava=mysqli_fetch_assoc($sql2)){
                                $product_id=$fava['product_id'];
                                if($product_id==$id){
                                    $style='background-color:red';
                                    break;
                                }
                            }
                            
                        }else{
                            $style="-";
                            $massage="شما اکانت ندارید";
                        }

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
                                <a href="shop.php?fav='.$id.'&type='.$type.'&brand='.$brand.'";>
                                    <button class="rounded-full p-1.5 app-border app-hover" style="'.$style.'">
                                        <svg class="size-4">
                                            <use href="#heart"></use>
                                        </svg>
                                    </button>
                                    </a>
                                    <div class="tooltiptext">
                                        علاقه مندی
                                    </div>
                                </div>
                            </div>
                            <!-- badge offer -->
                            <span class="product-card_badge"> '.$takhfif.' % تخفیف‌</س>
                        </div>
                        <!-- product img -->
                        <a href="product-details.php?type='.$type.'&id='.$id.'">
                            <img class="product-card_img group-hover:opacity-0 absolute" src="./images/products/'.$img1.'"
                                alt="">
                            <img class="product-card_img opacity-0 group-hover:opacity-100"
                                src="./images/products/'.$img2.'" alt="">
                        </a>
                        <!--  product footer -->
                        <div class="space-y-2">
                            <a href="product-details.php?type='.$type.'&id='.$id.'" class="product-card_link">
                                 '.$name.'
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
                                    <del>'.number_format($price).' <h6>تومان</h6></del>
                                    <p>'. number_format($price * (1 - ($takhfif / 100))) .'</p>
                                    <span>تومان</span>
                                </div>
                            </div>
                        </div>
                    </div> '; }
}
?>
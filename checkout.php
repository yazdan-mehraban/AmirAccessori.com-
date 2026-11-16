<?php
require('test.php');
require('jdf.php');
$date = jdate('Y/m/d');
$shamsy = jdate('l j F Y');
if(isset($_COOKIE['final'])){
    $total_final=$_COOKIE['final'];
    $total_price=$_COOKIE['price'];
    $total_takhfif=$_COOKIE['takhfif'];
}
$massege = '<p class="text-gray-500 dark:text-gray-400 font-DanaMedium mt-4 mb-8 text-sm lg:text-base">
                    لطفا اطلاعات خود را به درستی وارد نمایید
                </p>';
                
if(!isset($_POST['post'])){
    $massege = '<p class="text-gray-500 dark:text-gray-400 font-DanaMedium mt-4 mb-8 text-sm lg:text-base">
        لطفا نوع پست ارسالی مورد نظر خود را مشخص فرمایید!
    </p>';
}               
if(isset($_POST['namefull']) && isset($_POST['phone']) && isset($_POST['postalcode']) && isset($_POST['shahr']) && isset($_POST['ostan'])  && isset($_POST['address']) && isset($_POST['post'])){
    $namefull = $_POST['namefull'];
    $phone = $_POST['phone'];
    $total_final=$_GET['final'];
    $total_price=$_GET['price'];
    $total_takhfif=$_GET['takhfif'];
    if($_COOKIE['namefull'] != $namefull){
        $massege = '<p class="text-gray-500 dark:text-gray-400 font-DanaMedium mt-4 mb-8 text-sm lg:text-base">
                    نام و نام خانوادگی شما با نام ثبت شده در اکانت شما تطابق ندارد
                </p>';
    }
    if($_COOKIE['phonenumber'] != $phone){
        $massege = '<p class="text-gray-500 dark:text-gray-400 font-DanaMedium mt-4 mb-8 text-sm lg:text-base">
                   شماره تلفن نوشته شده با شماره تلفن اکانت شما تطابق ندارد
                </p>';
    }
    if($_COOKIE['phonenumber'] == $phone && $_COOKIE['namefull'] == $namefull){
        $user_id = $_COOKIE['id'];
        $shahr = $_POST['shahr'];
        $ostan = $_POST['ostan'];
        $address = $_POST['address'];
        $code = $_POST['postalcode'];
        $post_detail=$_POST['post'];
        $budan = mysqli_query($db," SELECT * FROM `address` WHERE user_id='$user_id' AND shahr='$shahr' AND ostan='$ostan' AND postalcode='$code' AND houseaddress='$address' ");
        $bud=mysqli_fetch_assoc($budan);
        if(isset($_POST['detail'])){
            $_POST['detail'];
        }
        
        if($bud){ // address hast ! 
            $address_id=$bud['address_id'];
            $sql2 = mysqli_query($db,"SELECT * FROM sabad GROUP BY miz");
            while($miz=mysqli_fetch_assoc($sql2)){
                $table = $miz['miz'];
                $sql3 = mysqli_query($db,"SELECT * FROM sabad WHERE miz='$table' AND user_id='$user_id'");
                while($product=mysqli_fetch_assoc($sql3)){
                    $product_id= $product['product_id'];
                    $category = $product['miz'];
                    $tedad = $product['tedad'];
                    $choice = isset($product['choice']) ? $product['choice'] : '';
                    $choiceEsc = mysqli_real_escape_string($db, $choice);
                    $pey=mysqli_query($db," SELECT * FROM sell WHERE user_id='$user_id' AND product_id='$product_id' AND miz='$category' AND choice='$choiceEsc' AND vazeyat='در انتظار پرداخت' ");
                    $peyda=mysqli_fetch_assoc($pey);
                    if($peyda){
                    echo 'hast1';
                    }else{
                        echo 'nist';
                   
                    $sellsql= mysqli_query($db," INSERT INTO `sell` (`user_id`,`product_id`,`miz`,`tedad`,`address_id`,`post`,`sell_date`,`choice`) VALUES ('$user_id','$product_id','$category','$tedad','$address_id','$post_detail','$date','$choiceEsc') ");
                    }
                    
                }
            }
            echo ' <meta http-equiv="refresh" content="0; url=payment.php"> ';
        }else{ // address nist ! 
            $sql = mysqli_query($db," INSERT INTO `address` (`user_id`, `shahr`, `ostan`, `postalcode`, `houseaddress`) VALUES ('$user_id','$shahr','$ostan','$code','$address') ");
            $budan = mysqli_query($db," SELECT * FROM `address` WHERE user_id='$user_id' AND shahr='$shahr' AND ostan='$ostan' AND postalcode='$code' AND houseaddress='$address' ");
            $bud=mysqli_fetch_assoc($budan);
            $address_id=$bud['address_id'];
            $sql2 = mysqli_query($db,"SELECT * FROM sabad GROUP BY miz");
            while($miz=mysqli_fetch_assoc($sql2)){
                $table = $miz['miz'];
                $sql3 = mysqli_query($db,"SELECT * FROM sabad WHERE miz='$table' AND user_id='$user_id'");
                while($product=mysqli_fetch_assoc($sql3)){
                    $product_id= $product['product_id'];
                    $category = $product['miz'];
                    $tedad=$product['tedad'];
                    $choice = isset($product['choice']) ? $product['choice'] : '';
                    $choiceEsc = mysqli_real_escape_string($db, $choice);
                    $pey=mysqli_query($db," SELECT * FROM sell WHERE user_id='$user_id' AND product_id='$product_id' AND miz='$category' AND choice='$choiceEsc' AND vazeyat='در انتظار پرداخت' ");
                    $peyda=mysqli_fetch_assoc($pey);
                    if($peyda){
                    echo 'hast2';
                    }else{
                    $sellsql= mysqli_query($db," INSERT INTO `sell` (`user_id`,`product_id`,`miz`,`tedad`,`address_id`,`post`,`sell_date`,`choice`) VALUES ('$user_id','$product_id','$category','$tedad','$address_id','$post_detail','$date','$choiceEsc') ");
                    }
                }
            }
            echo ' <meta http-equiv="refresh" content="0; url=payment.php"> ';
        }
    }

}else{
    $massege = '<p class="text-gray-500 dark:text-gray-400 font-DanaMedium mt-4 mb-8 text-sm lg:text-base">
                  تمام موارد خواسته شده باید پر شوند
                </p>';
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
                <li class="inline-flex items-center">
                    <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 9 4-4-4-4" />
                </svg>
                    <a href="podshop.php"
                        class="inline-flex items-center text-sm gap-x-1  text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                        سبد خرید
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="ms-1 text-sm  text-gray-500 md:ms-2 dark:text-gray-400">
                            آدرس و زمان ارسال
                        </span>
                    </div>
                </li>
            </ol>
        </nav>

        <section
            class="flex flex-col lg:flex-row justify-between items-start gap-4 mt-5">
            <!-- Form -->
            <div class="w-full lg:w-3/4 flex flex-col gap-y-4 child:rounded-lg child:bg-white child:dark:bg-gray-800 child:shadow child:p-4">
                <div class="w-full flex flex-col">
                <span class="flex items-center gap-x-2">
                    <a href="shopping-cart.php">
                        <svg class="size-5">
                            <use href="#arrow-right"></use>
                        </svg>
                    </a>
                    <p  class="font-DanaDemiBold text-lg">آدرس و زمان ارسال</p>
                </span>
                <?php echo $massege; ?>
                <div class="flex flex-col lg:flex-row items-start ">
                    <form class="w-full grid grid-cols-12 gap-4" action="checkout.php?final=<?php echo $total_final; ?>&price=<?php echo $total_price; ?>&takhfif=<?php echo $total_takhfif; ?>" method="post">
                         <input type="text" placeholder="نام و نام خانوادگی*" name="namefull"
                            class="block w-full py-1.5 px-3 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400   transition-all col-span-6
                            text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400 h-11">
                         <input type="text" placeholder="استان*" name="ostan"
                            class="block w-full py-1.5 px-3 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400   transition-all col-span-6
                            text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400 h-11">
                         <input type="text" placeholder="شهر*" name="shahr"
                            class="block w-full py-1.5 px-3 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400   transition-all col-span-6
                            text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400 h-11">
                         <input type="text" placeholder="آدرس*" name="address"
                            class="block w-full py-1.5 px-3 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400   transition-all col-span-12
                            text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400 h-11">
                         <input type="text" placeholder="تلفن*" name="phone"
                            class="block w-full py-1.5 px-3 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400   transition-all col-span-6
                            text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400 h-11">
                         <input type="text" placeholder="کد پستی*" name="postalcode"
                            class="block w-full py-1.5 px-3 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400   transition-all col-span-6
                            text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400 h-11">
                         <input type="text" placeholder="توضیحات(اختیاری)" name="detail"
                            class="block w-full py-1.5 px-3 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400   transition-all col-span-12 h-11
                            text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400">

                   
                </div>
                </div>
                <div>
                    <span class="flex items-center gap-x-1">
                        <a href="shopping-cart.php">
                            <svg class="size-5 mb-1">
                                <use href="#truck"></use>
                            </svg>
                        </a>
                        <h1 class="font-DanaDemiBold">نوع ارسال</h1>
                    </span>
                     <div class="grid grid-cols-12 child:col-span-12 gap-2 child:w-full child:flex child:items-center child:gap-x-2 child:rounded-lg  child:p-3 child:duration-300 child:border child:border-gray-300 child:dark:border-gray-300/20
                    child:transition-all child:text-gray-600 child:dark:text-gray-300  child:font-DanaMedium child:text-base mt-4">
                        <label class=" group ring-transparent ring-1 focus:ring-blue-500 dark:ring-white/20 dark:focus:ring-blue-400" style="height:45px;" for="post3">
                            <input type="radio" name="post" value="snap"
                                class="w-4 h-4 border border-gray-400 rounded-full group-focus:bg-blue-400 group-focus:border-blue-500 duration-300 transition-all" id="post3" >
                            ارسال به تهران(پیک اسنپ/بر عهده خریدار)                     
                        </label>
                        <label class=" group ring-transparent ring-1 focus:ring-blue-500 dark:ring-white/20 dark:focus:ring-blue-400" style="height:45px;" for="post1">
                            <input type="radio" name="post" value="pishtaz"
                                class="w-4 h-4 border border-gray-400 rounded-full group-focus:bg-blue-400 group-focus:border-blue-500 duration-300 transition-all" id="post1" >
                            پست پیشتاز : 70,000 تومان                        
                        </label>
                        <label class=" group ring-transparent ring-1 focus:ring-blue-500 dark:ring-white/20 dark:focus:ring-blue-400" style="height:45px;" for="post2">
                            <input type="radio" name="post" value="defult"
                                class="w-4 h-4 border border-gray-400 rounded-full group-focus:bg-blue-400 group-focus:border-blue-500 duration-300 transition-all" id="post2">
                            پست معمولی : 60,000 تومان                       
                        </label>
                        
                    </div>
                </div>
<!--product holder -->
               <div>
                    <h1 class="font-DanaDemiBold text-lg">خلاصه سفارش</h1>
                    <div class="mt-8">
                         <span class="flex items-center gap-x-1.5">
                        <a href="shopping-cart.php">
                            <svg class="size-6 text-red-500 mb-1">
                                <use href="#truck"></use>
                            </svg>
                        </a>
                        <h1 class="font-DanaMedium text-lg"><?php echo $shamsy ?></h1>
                        </span>
                        <?php
                        if(isset($_COOKIE['phonenumber']) && strlen($_COOKIE['phonenumber'])==11){
                            $namefull = $_COOKIE['namefull'];
                            $user_id = $_COOKIE['id'];
                            $sql1 = mysqli_query($db,"SELECT * FROM sabad WHERE user_id=$user_id");
                            $i = 0;
                            while($row=mysqli_fetch_assoc($sql1)){
                                $i = $i + 1;
                        }
                        $sql2 = mysqli_query($db,"SELECT * FROM sabad GROUP BY miz");
                        while($miz=mysqli_fetch_assoc($sql2)){
                            $table = $miz['miz'];
                            $sql3 = mysqli_query($db,"SELECT * FROM sabad LEFT JOIN $table ON sabad.product_id=$table.id WHERE user_id='$user_id' AND miz='$table'");
                            while($product=mysqli_fetch_assoc($sql3)){
                                $tedad = $product['tedad'];
                                $title = $product['title'];
                                $price = $product['price'];
                                $darsad = $product['%'];
                                $image = $product['image'];
                                $choice = isset($product['choice']) ? trim($product['choice']) : '';
                                $choiceLine = $choice !== '' ? '<li><p>گزینه: '.htmlspecialchars($choice, ENT_QUOTES, 'UTF-8').'</p></li>' : '';
                                $final_price = $price * (1 - ($darsad / 100));
                                echo '
                                <div class="flex flex-col mt-8 gap-x-4">
                                <img src="./images/products/'.$image.'" class="w-36 h-20" alt="">
                                <ul class="flex flex-col items-start gap-y-2 font-DanaMedium text-gray-600 dark:text-gray-200 mt-5  mr-3">
                                    <p>تعداد: '.$tedad.'</p>
                                    '.$choiceLine.'
                                    <li>
                                        <p>مبلغ : '.number_format($final_price).'</p>
                                    </li>
                                </ul>
                            </div>
                                ';
                        }
                        }
                        }
                        ?>
                        
                    </div>
                </div>
            </div>
            <?php 
            
                echo '
                    <div class="w-full lg:w-1/4 lg:sticky top-5 flex flex-col gap-y-4 rounded-lg bg-white dark:bg-gray-800 shadow p-4">
                <!-- PRICE -->
                <ul class="child:flex child:items-center child:justify-between space-y-8">
                    <li>
                        <p>قیمت کالاها('.$i.')</p>
                        <p class="flex gap-x-1 text-gray-600 dark:text-gray-300 " name="price">'.number_format($total_price).'<span class="hidden xl:flex">تومان</span></p>
                    </li>
                    <li class="text-red-500 dark:text-red-400">
                        <p>تخفیف </p>
                        <p class="font-DanaMedium" name="takhfif">'.number_format($total_takhfif).' تومان  </p>
                    </li>
                    <li class="border-t-2 border-dashed border-gray-400 pt-8">
                        <p> مبلغ نهایی  :</p>
                        <p name="final">'.number_format($total_final).' تومان</p>
                    </li>
                </ul>
                
                <button type="submit"
                    class="w-full mt-4 flex items-center gap-x-1 justify-center bg-blue-500 text-white hover:bg-blue-600 transition-all rounded-lg shadow py-2">
                    تایید و تکمیل سفارش
                    <svg class="w-5 h-5">
                        <use href="#shopping-bag"></use>
                    </svg>
                </button>
        
            </div>
                ';
            
            ?>
            <!-- PRICE BOX -->
             </form>
        </section>  
    </main>

    <!-- Footer -->
<?php include('footer.php'); ?>
    <!-- Overlay -->
    <div class="overlay"></div>
    <div class="search-overlay"></div>

    <script src="./scripts/app.js"></script>
    <script>shopMain();</script>
</body>
</html>
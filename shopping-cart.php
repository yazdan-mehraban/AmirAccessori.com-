<?php
$total_final = 0;
$total_price = 0;
$total_takhfif =0;
if(isset($_GET['final'])){
    $total_final = $_GET['final'];
    $total_price = $_GET['price'];
    $total_takhfif = $_GET['takhfif'];
    setcookie('final', $total_final , time() + (86400 * 30), "/");
    setcookie('price', $total_price , time() + (86400 * 30), "/");
    setcookie('takhfif', $total_takhfif , time() + (86400 * 30), "/");
}
?>
<!doctype html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> امیر اکسسوری </title>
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
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="ms-1 text-sm  text-gray-500 md:ms-2 dark:text-gray-400">سبد خرید</span>
                    </div>
                </li>
            </ol>
        </nav>

<?php 
require('test.php');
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
}
?>
    <section id="sectionItem"
            class="flex flex-col lg:flex-row justify-between items-start gap-4 child:rounded-lg child:bg-white child:dark:bg-gray-800 child:shadow child:p-4 mt-5">
            
        
        
    </section>
      
    </main>

<?php  include('footer.php'); ?>
    <!-- Overlay -->
    <div class="overlay"></div>
    <div class="search-overlay"></div>

    <script src="./scripts/app.js"></script>
    <script>
        shopCardServer()
            function shopCardServer(){
              var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                let data =this.responseText;
                if(data){
                    console.log(data);
                }
                document.getElementById('sectionItem').innerHTML= data;
            }
        };
            xmlhttp.open("GET", "ajaxShopCard.php?shop-menu=1", true);
            xmlhttp.send();
        }  
            function itemIncrease(id,tedad){
                let timeout = null;
                tedad = parseInt(tedad) + 1;
                sendToServer(id,tedad);
                shopCardServer();
                shopMain();
            }
            function itemDecrease(id,tedad){
                let timeout = null;
                tedad = parseInt(tedad) - 1;
                sendToServer(id,tedad);
                shopCardServer();   
                shopMain();
                
            }
            function sendToServer(id,tedad){


            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                console.log(this.responseText);
                let ok = this.responseText;
            }
        };
            xmlhttp.open("GET", "ajax.php?product_id=" + id + "&tedad=" + tedad, true);
            xmlhttp.send();
        }
    </script>
</body>

</html>



            
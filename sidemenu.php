<?php
$default='hover:text-blue-500';
$active='bg-blue-500/10 text-blue-500';

$page=$_SERVER['REQUEST_URI'];
$page=str_replace('/amiraccessori.com/','',$page);
$c1 =$default;
$c2 =$default;
$c3 =$default;
$c4 =$default;
$c5 =$default;
$c6 =$default;
if($page=="dashboard.php"){
    $c1=$active;
}elseif($page=="dashboard-orders.php"){
    $c2=$active;
}elseif($page=="dashboard-favorite.php"){
    $c3=$active;
}elseif($page=="dashboard-address.php"){
    $c4=$active;
}elseif($page=="dashboard-messages.php"){
    $c5=$active;
}elseif($page=="dashboard-account.php"){
    $c6=$active;
}
?>
<?php
if(isset($_COOKIE['phonenumber']) && strlen($_COOKIE['phonenumber'])==11){
    $namefull = $_COOKIE['namefull'];
    $phone = $_COOKIE['phonenumber'];
    echo '
        <main class="container relative">    
        <div class="flex flex-col lg:flex-row gap-x-8 mt-10">
            <!-- SIDE MENU -->
            <div class="lg:sticky mb-8 top-1 h-fit lg:w-1/4 hidden lg:flex flex-col gap-y-4 items-center shadow rounded-lg p-4 dark:bg-gray-800 bg-white">
                 <!-- NAME AND AVATAR  -->
                 <div class="w-full flex items-center justify-between border-b border-gray-200 dark:border-white/20 py-3">
                    <div class="flex items-center gap-x-3">
                        <img src="./images/svg/user.png" class="size-10 ring-2 ring-gray-400/20 rounded-full"
                            alt="AVATAR">
                        <span class="felx flex-col gap-y-2">
                            <p class="font-DanaMedium text-lg">'.$namefull.'</p>
                            <p class="text-gray-400">'.$phone.'</p>
                        </span>
                    </div>
                    <span>
                        <svg class="w-6 h-6 cursor-pointer text-blue-500">
                            <use href="#edit"></use>
                        </svg>
                    </span>
                </div> 
                <ul
                class="w-full relative space-y-2 child:duration-300 child:transition-all child:py-3  child:px-2 child:flex child:gap-x-2 text-lg child:cursor-pointer child:rounded-lg">
                <li class="'.$c1.'">
                    <svg class="w-6 h-6 ">
                        <use href="#squares"></use>
                    </svg>
                    <a href="dashboard.php">داشبورد</a>
                </li>
                <li class="'.$c2.'">
                    <svg class="w-6 h-6 ">
                        <use href="#shopping-bag"></use>
                    </svg>
                    <a href="dashboard-orders.php">
                        سفارش ها
                    </a>
                </li>
                <li class="'.$c3.'">
                    <svg class="w-6 h-6 ">
                        <use href="#heart"></use>
                    </svg>
                    <a href="dashboard-favorite.php">علاقه‌مندی ها</a>
                </li>
                <li class="'.$c4.'">
                    <svg class="w-6 h-6 ">
                        <use href="#map"></use>
                    </svg>
                    <a href="dashboard-address.php">آدرس ها</a>
                </li>
                <li class="'.$c5.'">
                    <svg class="w-6 h-6 ">
                        <use href="#rocket"></use>
                    </svg>
                    <a href="dashboard-messages.php">پیام ها</a>
                </li>
                <li class="'.$c6.' ">
                    <svg class="w-6 h-6 ">
                        <use href="#cog"></use>
                    </svg>
                    <a href="dashboard-account.php">اطلاعات حساب </a>
                </li>
                <li class="text-red-400">
                    <svg class="w-6 h-6 ">
                        <use href="#arrow-left-end"></use>
                    </svg>
                    <a href="logout.php">خروج</a>
                </li>
            </ul>
            </div>
            <!-- TOP FILTER BOX & PRODUCT & PAGINATION -->
            <div class="lg:w-3/4">
                <div class="flex lg:hidden">
                    <button class="open-user-menu mr-2 bg-blue-500 flex items-center gap-x-1 font-DanaMedium text-white p-2 rounded-lg text-sm">
                        <svg class="size-5">
                            <use href="#bars-3" />
                        </svg>
                        منوی کاربری
                    </button>
                    <div class="user-menu">
                         <button class="close-user-menu">
                            <svg class="size-6">
                            <use href="#x-mark" />
                            </svg>
                         </button>
                         <!-- NAME AND AVATAR  -->
                        <div class="w-full flex items-center justify-between border-b border-gray-200 dark:border-white/20 py-3">
                    <div class="flex items-center gap-x-3">
                        <img src="./images/svg/user.png" class="size-10 ring-2 ring-gray-400/20 rounded-full"
                            alt="AVATAR">
                        <span class="felx flex-col gap-y-2">
                            <p class="font-DanaMedium text-lg">'.$namefull.'</p>
                            <p class="text-gray-400">'.$phone.'</p>
                        </span>
                    </div>
                    <span>
                        <svg class="w-6 h-6 cursor-pointer text-blue-500">
                            <use href="#edit"></use>
                        </svg>
                    </span>
                        </div> 
                        <ul
                        class="w-full relative space-y-2 child:duration-300 child:transition-all child:py-3  child:px-2 child:flex child:gap-x-2 text-lg child:cursor-pointer child:rounded-lg">
                        <li class="'.$c1.'">
                            <svg class="w-6 h-6 ">
                                <use href="#squares"></use>
                            </svg>
                            <a href="dashboard.php">داشبورد</a>
                        </li>
                        <li class="'.$c2.'">
                            <svg class="w-6 h-6 ">
                                <use href="#shopping-bag"></use>
                            </svg>
                            <a href="dashboard-orders.php">
                                سفارش ها
                            </a>
                        </li>
                        <li class="'.$c3.'">
                            <svg class="w-6 h-6 ">
                                <use href="#heart"></use>
                            </svg>
                            <a href="dashboard-favorite.php">علاقه‌مندی ها</a>
                        </li>
                        <li class="'.$c4.'">
                            <svg class="w-6 h-6 ">
                                <use href="#map"></use>
                            </svg>
                            <a href="dashboard-address.php">آدرس ها</a>
                        </li>
                        <li class="'.$c5.'">
                            <svg class="w-6 h-6 ">
                                <use href="#rocket"></use>
                            </svg>
                            <a href="dashboard-messages.php">پیام ها</a>
                        </li>
                        <li class="'.$c6.'">
                            <svg class="w-6 h-6 ">
                                <use href="#cog"></use>
                            </svg>
                            <a href="dashboard-account.php">اطلاعات حساب </a>
                        </li>
                        <li class="text-red-400">
                            <svg class="w-6 h-6 ">
                                <use href="#arrow-left-end"></use>
                            </svg>
                            <a href="index.php">خروج</a>
                        </li>
                        </ul>
                    </div>
                </div>
    ';
}
?>

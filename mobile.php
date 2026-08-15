<?php
$default='';
$active ='class="dark:text-sky-400 text-blue-500 font-DanaMedium"';
$page=$_SERVER['REQUEST_URI'];
$page = str_replace('/amiraccessori.com/','',$page);
$c1 =$default;
$c2 =$default;
$c3 =$default;
$c4 =$default;
if($page=='index.php'){
    $c1=$active;
}elseif($page=='shop.php'){
    $c2=$active;
}elseif($page=='shopping-cart.php'){
    $c3=$active;
}elseif($page=='dashboard.php'){
    $c4=$active;
}
?>
        <div class="flex justify-center lg:hidden">
            <!-- Top Navbar -->
            <nav
                class="absolute top-0 inset-x-0 w-full h-16 px-4 shadow-sm dark:bg-gray-800 flex items-center justify-between">
                <!-- Menu -->
                <button class="open-menu-mobile flex-center p-2 app-border rounded-full">
                    <svg class=" size-6">
                        <use href="#bars" />
                    </svg>
                </button>
                <div class="mobile-menu z-50 flex flex-col">
                    <!--  MENU MOBILE header -->
                    <div class="flex w-full items-center justify-between border-b-normal pb-4">
                        <a href="index.php" class="text-xl font-MorabbaMedium">
                            <span class="text-blue-500">امیر</span> اکسسوری
                        </a>
                        <button class="close-menu-mobile">
                            <svg class="size-5 text-gray-500 dark:text-gray-200">
                                <use href="#x-mark" />
                            </svg>
                        </button>
                    </div>
                    <!-- MENU MOBILE CATEGORY & ACTION  -->
                    <ul class="flex flex-col gap-y-2 text-gray-800 dark:text-gray-100 mt-4">
                        <li>
                            <span class="open-category mobile-menu-item">
                                <svg class="size-5">
                                    <use href="#squares" />
                                </svg>
                                <a href="#">دسته بندی</a>
                            </span>
                            <!-- MENU CATEGORY SLIDE -->
                            <div class="category-slide">
                                <div class=" w-full border-b-normal pb-4">
                                    <span class="close-category-slide flex items-center gap-x-1 cursor-pointer">
                                        <svg class="size-4">
                                            <use href="#arrow" />
                                        </svg>
                                        دسته بندی
                                    </span>
                                </div>
                                <ul class="child:flex pt-4 child:cursor-pointer space-y-2">
                                    <li>
                                        <div class="relative open-detail-category">
                                            <span class="mobile-menu-category-badge">
                                                Podsystem 
                                            </span>
                                            <img src="./images/category/1.png" class="h-28 w-full object-cover rounded"
                                                alt="">
                                        </div>
                                        <!-- Mobile SLIDE -->
                                        <div class="detail-category">
                                            <span
                                                class="close-detail-category flex-center gap-x-1 mx-4 bg-gray-100 dark:bg-gray-900 rounded p-2 cursor-pointer">
                                                PodSystem | پاد سیستم 
                                                <svg class="size-4">
                                                    <use href="#arrow" />
                                                </svg>
                                            </span>
                                            <ul
                                                class="mt-5 flex flex-col child:py-3 divide-y-2 dark:divide-gray-700 child:px-4">
                                                <li>
                                                    <span class="flex group items-center justify-between open-submenu">
                                                        <a href="#">برندهای مختلف</a>
                                                        <svg class="size-4 rotate-90">
                                                            <use href="#chevron" />
                                                        </svg>
                                                    </span>
                                                    <ul
                                                        class="menu-category-submenu child:list-disc child-hover:mr-2 child:transition-all child:duration-300">
                                                        <li>
                                                            <a href="shop.php?type=podyekbar">پاد های یکبار مصرف</a>
                                                        </li>
                                                        <li>
                                                            <a href="shop.php?type=POD SYSTEM&brand=UWELL">پاد یوول UWELL</a>
                                                        </li>
                                                        <li>
                                                            <a href="shop.php?type=POD SYSTEM&brand=Geek Vape"> پاد گیک ویپ Geek Vape</a>
                                                        </li>
                                                                        <li>
                                                            <a href="shop.php?type=POD SYSTEM&brand=VooPoo">پاد ووپو VooPoo</a>
                                                        </li>
                                                        <li>
                                                            <a href="shop.php?type=POD SYSTEM&brand=Vaparesso"> پاد ویپورسو Vaporesso</a>
                                                        </li>
                                                        <li>
                                                            <a href="shop.php?type=POD SYSTEM&brand=Lost Vape">پاد لاست ویپ Lost Vape</a>
                                                        </li>
                                                                            <li>
                                                            <a href="shop.php?type=POD SYSTEM&brand=Aspire"> پاد اسپایر Aspire</a>
                                                        </li>
                                                        <li>
                                                            <a href="shop.php?type=POD SYSTEM&brand=SMOKE"> پاد اسموک SMOKE</a>
                                                        </li>
                                                        <li>
                                                            <a href="shop.php?type=POD SYSTEM&brand=HOTCIG"> پاد هاتسیگ HOTCIG</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                          

                                            </ul>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="relative open-detail-category">
                                            <span class="mobile-menu-category-badge">
                                                Vape 
                                            </span>
                                            <img src="./images/category/2.png" class="h-28 w-full object-cover rounded"
                                                alt="">
                                        </div>
                                        <div class="detail-category">
                                            <span
                                                class="close-detail-category flex-center gap-x-1 mx-4 bg-gray-100 dark:bg-gray-900 rounded p-2 cursor-pointer">
                                                Vape | ویپ 
                                                <svg class="size-4">
                                                    <use href="#arrow" />
                                                </svg>
                                            </span>
                                            <ul
                                                class="mt-5 flex flex-col child:py-3 divide-y-2 dark:divide-gray-700 child:px-4">
                                                <li>
                                                    <span class="flex group items-center justify-between open-submenu">
                                                        <a href="#">برندهای مختلف</a>
                                                        <svg class="size-4 rotate-90">
                                                            <use href="#chevron" />
                                                        </svg>
                                                    </span>
                                                    <ul
                                                        class="menu-category-submenu child:list-disc child-hover:mr-2 child:transition-all child:duration-300">
                                                        <li><a href="shop.php?type=VAPE&brand=Vaporesso"> ویپورسو Vaporesso</a></li>
                                                        <li><a href="shop.php?type=VAPE&brand=GeekVape"> گیک ویپ GeekVape </a></li>
                                                        <li><a href="shop.php?type=VAPE&brand=SMOKE"> اسموک SMOKE </a></li>
                                                        <li><a href="shop.php?type=VAPE&brand=Vaporesso"> لاست ویپ Lost Vape</a></li>
                                                        <li><a href="shop.php?type=VAPE&brand=Aspire"> اسپایر Aspire</a></li>
                                                        <li><a href="shop.php?type=VAPE&brand=VGOD"> وی گاد VGOD</a></li>
                                                        <li><a href="shop.php?type=VAPE&brand=VooPoo"> ووپو VooPoo</a></li>
                                                    </ul>
                                                </li>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="relative open-detail-category">
                                            <span class="mobile-menu-category-badge">
                                                JUICE
                                            </span>
                                            <img src="./images/category/3.png" class="h-28 w-full object-cover rounded"
                                                alt="">
                                        </div>
                                        <div class="detail-category">
                                            <span
                                                class="close-detail-category flex-center gap-x-1 mx-4 bg-gray-100 dark:bg-gray-900 rounded p-2 cursor-pointer">
                                                    JUICE | جویس
                                                <svg class="size-4">
                                                    <use href="#arrow" />
                                                </svg>
                                            </span>
                                            <ul
                                                class="mt-5 flex flex-col child:py-3 divide-y-2 dark:divide-gray-700 child:px-4">
                                                <li>
                                                    <span class="flex group items-center justify-between open-submenu">
                                                        <a href="#">برندهای مختلف</a>
                                                        <svg class="size-4 rotate-90">
                                                            <use href="#chevron" />
                                                        </svg>
                                                    </span>
                                                    <ul
                                                        class="menu-category-submenu child:list-disc child-hover:mr-2 child:transition-all child:duration-300">
                                                        <li><a href="shop.php?type=VAPE&brand=NASTY"> نستی NASTY </a></li>
                                                        <li><a href="shop.php?type=juice&brand=VGOD"> وی گاد VGOD</a></li>
                                                        <li><a href="shop.php?type=juice&brand=Dr Vapes">دکتر ویپز Dr Vapes</a></li>
                                                        <li><a href="shop.php?type=juice&brand=Roll Upz">رول آپز Roll Upz</a></li>
                                                        <li><a href="shop.php?type=juice&brand=Pod Juice">پاد جویس Pod Juice</a></li>
                                                        <li><a href="shop.php?type=juice&brand=Ripe Vapes">رایپ ویپز Ripe Vapes</a></li>
                                                        <li><a href="shop.php?type=juice&brand=BLVK">بی ال وی کی BLVK</a></li>
                                                        <li><a href="shop.php?type=juice&brand=Sams Vape">سامز ویپ Sams Vape</a></li>
                                                        <li><a href="shop.php?type=juice&brand=Vape Distirllry">ویپ دیستلری Vape Distillry</a></li>
                                                        <li><a href="shop.php?type=juice&brand=CloundNurdz">کلود نوردز CloudNurdz</a></li>
                                                        <li><a href="shop.php?type=juice&brand=Gold Leaf">گلد لیف Gold Leaf</a></li>
                                                        <li><a href="shop.php?type=juice&brand=NAKED">نیکد NAKED</a></li>
                                                        <li><a href="shop.php?type=juice&brand=Ruthless">روتلس Ruthless</a></li>
                                                        <li><a href="shop.php?type=juice&brand=Vapetasia"> ویپتازیا Vapetasia</a></li>
                                                        <li><a href="shop.php?type=juice&brand=BAZOOKA"> بازوکا BAZOOKA</a></li>
                                                        <li><a href="shop.php?type=juice&brand=MONSTER"> مانستر MONSTER</a></li>
                                                        <li><a href="shop.php?type=juice&brand=Glasvapor"> گلس ویپ Glasvapor</a></li>
                                                        <li><a href="shop.php?type=juice&brand=Dinner Lady"> Dinner Lady جویس دینرلیدی</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="relative open-detail-category">
                                            <span class="mobile-menu-category-badge">
                                                NIC SALT
                                            </span>
                                            <img src="./images/category/4.png" class="h-28 w-full object-cover rounded"
                                                alt="">
                                        </div>
                                        <div class="detail-category">
                                            <span
                                                class="close-detail-category flex-center gap-x-1 mx-4 bg-gray-100 dark:bg-gray-900 rounded p-2 cursor-pointer">
                                                    NIC SALT | سالت نیکوتین
                                                <svg class="size-4">
                                                    <use href="#arrow" />
                                                </svg>
                                            </span>
                                            <ul
                                                class="mt-5 flex flex-col child:py-3 divide-y-2 dark:divide-gray-700 child:px-4">
                                                <li>
                                                    <span class="flex group items-center justify-between open-submenu">
                                                        <a href="#">برندهای مختلف</a>
                                                        <svg class="size-4 rotate-90">
                                                            <use href="#chevron" />
                                                        </svg>
                                                    </span>
                                                    <ul
                                                        class="menu-category-submenu child:list-disc child-hover:mr-2 child:transition-all child:duration-300">
                                                        <li><a href="shop.php?type=NIC SALT&brand=Dr vapes saltnic">  سالت دکتر ویپ Dr vapes saltnic </a></li>
                                                        <li><a href="shop.php?type=NIC SALT&brand=POD SALT">  پاد سالت POD SALT </a></li>
                                                        <li><a href="shop.php?type=NIC SALT&brand=VGOD Saltic">  سالت ویگاد VGOD Saltnic </a></li>
                                                        <li><a href="shop.php?type=NIC SALT&brand=Ripe Vapes Saltnic">  رایپ ویپز سالت Ripe Vapes Saltnic </a></li>
                                                        <li><a href="shop.php?type=NIC SALT&brand=Nasty Saltnic">  نستی سالت Nasty Saltnic </a></li>
                                                        <li><a href="shop.php?type=NIC SALT&brand=BLVK Saltnic">  بی ال وی کی سالت BLVK Saltnic </a></li>
                                                        <li><a href="shop.php?type=NIC SALT&brand=Beyond">  Beyond بیوند </a></li>
                                                        <li><a href="shop.php?type=NIC SALT&brand=Vapetasia">  ویپتازیا سالت Vapetasia </a></li>
                                                        <li><a href="shop.php?type=NIC SALT&brand=French Dude">  فرنچ دود سالت French Dude </a></li>
                                                        <li><a href="shop.php?type=NIC SALT&brand=Gold Leaf Saltnic">  گلدلیف سالت Gold Leaf Saltnic </a></li>
                                                        <li><a href="shop.php?type=NIC SALT&brand=Naked Saltnic">  نیکد سالت Naked Saltnic </a></li>
                                                        <li><a href="shop.php?type=NIC SALT&brand=Dinner Lady">  Dinner Lady سالت </a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="relative open-detail-category">
                                            <span class="mobile-menu-category-badge">
                                                کارتریج ویپ و پاد
                                            </span>
                                            <img src="./images/category/2.png" class="h-28 w-full object-cover rounded"
                                                alt="">
                                        </div>
                                        <div class="detail-category">
                                            <span
                                                class="close-detail-category flex-center gap-x-1 mx-4 bg-gray-100 dark:bg-gray-900 rounded p-2 cursor-pointer">
                                                    کارتریج ویپ و پاد
                                                <svg class="size-4">
                                                    <use href="#arrow" />
                                                </svg>
                                            </span>
                                            <ul
                                                class="mt-5 flex flex-col child:py-3 divide-y-2 dark:divide-gray-700 child:px-4">
                                                <li>
                                                    <span class="flex group items-center justify-between open-submenu">
                                                        <a href="#"> کویل ها</a>
                                                        <svg class="size-4 rotate-90">
                                                            <use href="#chevron" />
                                                        </svg>
                                                    </span>
                                                    <ul
                                                        class="menu-category-submenu child:list-disc child-hover:mr-2 child:transition-all child:duration-300">
                                                        <li><a href="shop.php"> مشاهده همه کویل ها </a></li>
                                                        <li><a href="shop.php"> کویل ویپرسو </a></li>
                                                        <li><a href="shop.php"> کویل ویگاد </a></li>
                                                        <li><a href="shop.php"> کویل اسموک </a></li>
                                                        <li><a href="shop.php"> کویل اسپایر </a></li>
                                                        <li><a href="shop.php"> کویل لاست ویپ LOST VAPE </a></li>
                                                        <li><a href="shop.php"> کویل یوول </a></li>
                                                        <li><a href="shop.php"> کویل گیک ویپ GEEK VAPE </a></li>
                                                        <li><a href="shop.php"> اس ایکس مینی sx mini</a></li>
                                                        <li><a href="shop.php"> کارتریج هاتسیگ </a></li>
                                                        <li><a href="shop.php"> کویل وپو </a></li>
                                                        <li><a href="shop.php"> ویگاد VGOD </a></li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <span class="flex group items-center justify-between open-submenu">
                                                        <a href="#"> باتری </a>
                                                        <svg class="size-4 rotate-90">
                                                            <use href="#chevron" />
                                                        </svg>
                                                    </span>
                                                    <ul
                                                        class="menu-category-submenu child:list-disc child-hover:mr-2 child:transition-all child:duration-300">
                                                        <li><a href="shop.php"> مشاهده همه باتری ها </a></li> 
                                                        <li><a href="shop.php"> باتری 18650 </a></li> 
                                                        <li><a href="shop.php"> باتری 21700 </a></li> 
                                                    </ul>
                                                </li>
                                                <li>
                                                    <span class="flex group items-center justify-between open-submenu">
                                                        <a href="#"> لوازم جانبی </a>
                                                        <svg class="size-4 rotate-90">
                                                            <use href="#chevron" />
                                                        </svg>
                                                    </span>
                                                    <ul
                                                        class="menu-category-submenu child:list-disc child-hover:mr-2 child:transition-all child:duration-300">
                                                        <li><a href="shop.php"> کارتریج </a></li> 
                                                        <li><a href="shop.php"> کیف ابزار </a></li> 
                                                        <li><a href="shop.php"> کویل دست ساز Handcraft coil </a></li> 
                                                        <li><a href="shop.php"> کوتون Cotton </a></li> 
                                                        <li><a href="shop.php"> شیشه اتمایزر Tank Glass </a></li> 
                                                        <li><a href="shop.php"> اتومایزر </a></li> 
                                                        <li><a href="shop.php"> پاد یکبار مصرف </a></li> 
                                                        <li><a href="shop.php"> ایکاس IQOS </a></li> 
                                                    </ul>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <?php
                        if(isset($_COOKIE['phonenumber']) && strlen($_COOKIE['phonenumber'])==11){
                            echo '
                            <li class="mobile-menu-item">
                                <svg class="size-5">
                                <use href="#user" />
                                </svg>
                                <a href="dashboard.php">حساب کاربری</a>
                            </li>
                            <li class="mobile-menu-item">
                                <svg class="size-5">
                                 <use href="#heart" />
                                </svg>
                                <a href="dashboard-favorite.php">علاقه مندی ها</a>
                            </li>
                            ';
                        }else{
                            echo '
                            <li class="mobile-menu-item">
                                <svg class="size-5">
                                    <use href="#user" />
                                </svg>
                                <a href="login.php"> ورود به حساب </a>
                            </li>
                            <li class="mobile-menu-item">
                                <svg class="size-5">
                                    <use href="#arrow-left-end" />
                                </svg>
                                <a href="signin.php"> ایجاد حساب </a>
                            </li>
                            ';
                        }
                        ?>
                        
                        <li class="mobile-menu-item">
                            <svg class="size-5">
                                <use href="#shopping-cart" />
                            </svg>
                            <a href="shopping-cart.php">سبد خرید</a>
                        </li>
                        <li class="mobile-menu-item">
                            <svg class="size-5">
                                <use href="#rocket" />
                            </svg>
                            <a href="articles.php"> وبلاگ </a>
                        </li>
                        <li class="mobile-menu-item">
                            <svg class="size-5">
                                <use href="#check-badge" />
                            </svg>
                            <a href="aboute-us.php">دربـاره مـا</a>
                        </li>
                        <li class="mobile-menu-item">
                            <svg class="size-5">
                                <use href="#phone" />
                            </svg>
                            <a href="contact-us.php">تـماس بـا مـا</a>
                        </li>
                    </ul>
                </div>
                <!-- Logo -->
                <a href="index.php" class="flex flex-col text-center">
                    <span class="font-MorabbaMedium text-3xl flex items-center">
                        <span class="text-blue-500">امیر</span> اکسسوری
                    </span>
                </a>
                <!-- Toggle theme -->
                <button class="toggle-theme flex-center p-2 app-border rounded-full ">
                    <svg class="inline-block dark:hidden size-6">
                        <use href="#moon" />
                    </svg>
                    <svg class="hidden dark:inline size-6">
                        <use href="#sun" />
                    </svg>
                </button>
            </nav>
            <!-- Search baer -->
            <button class="open-mobile_search-modal">
                <svg class=" size-6">
                    <use href="#search" />
                </svg>
                <p>جستجو در <span class="font-MorabbaMedium"> امیر اکسسوری</span></p>
            </button>
            <!-- Search Moadal -->
            <div class="mobile_search-modal">
                <!-- TOP -->
                <div class="w-full flex items-center gap-x-2">
                    <button
                        class="w-full flex items-center gap-x-1 bg-gray-200 dark:bg-gray-800 text-gray-500 py-2 px-4 rounded-3xl">
                        <svg class="size-6">
                            <use href="#search" />
                        </svg>
                        <input type="text" placeholder="جستجو در همه کالاها" oninput="sendForSearchMobile()" id="searchInputMobile">
                    </button>
                    <svg class="size-6 close-mobile_search-modal">
                        <use href="#x-mark" />
                    </svg>
                </div>
                <div class="w-full space-y-4">
                    <!-- Result -->
                    <div>
                        <span class=" flex items-center text-sm gap-x-1 text-gray-600 dark:text-gray-200">
                        <p>نتیجه جستجو : <span class="font-DanaMedium text-blue-400" id="searchInputResultMobile"></span></p>
                        </span>
                        <ul id="searchResultsMobile"
                            class="pt-4 text-gray-500 dark:text-gray-300 flex flex-col gap-y-4 child:flex-between child:cursor-pointer">
                            
                        </ul>
                    </div>
                    <!-- Trend -->
                    <div class="pt-4">
                        <span class="flex items-center gap-x-1 text-sm text-gray-500 dark:text-gray-200">
                            <svg class="size-4">
                                <use href="#fire" />
                            </svg>
                            <p>جستجو های پرطرفدار :</p>
                        </span>
                        <ul class="w-full flex items-center gap-1.5 mt-3 child:search-modal-list-item">
                            <li>
                                <a href="#">#PodSystem</a>
                            </li>
                            <li>
                                <a href="#">#Vape </a>
                            </li>
                            <li>
                                <a href="#">#JUICE</a>
                            </li>
                            <li>
                                <a href="#">#سالت</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
<?php
echo '
<ul class="bottom-navbar">
                <li '.$c1.'>
                    <svg class="size-5">
                        <use href="#home" />
                    </svg>
                    <a href="index.php">خانه</a>
                </li>
                <li '.$c2.'>
                    <svg class="size-5">
                        <use href="#squares" />
                    </svg>
                    <a href="shop.php?type=POD SYSTEM">فروشگاه</a>
                </li >
                <li '.$c3.'>
                    <svg class="size-5">
                        <use href="#shopping-bag" />
                    </svg>
                    <a href="shopping-cart.php">سبد خرید</a>
                </li>
';
?>
            <!-- bottom Navbar-->
            
                <?php
                if (isset($_COOKIE['phonenumber']) && strlen($_COOKIE['phonenumber'])==11){
                    echo '
                    <li '.$c4.'>
                    <svg class="size-5">
                        <use href="#user" />
                    </svg>
                    <a href="dashboard.php">حساب من</a>
                    </li>
                    ';
                }else{
                    echo '
                    <li '.$c4.'>
                    <svg class="size-5">
                        <use href="#user" />
                    </svg>
                    <a href="login.php"> ورود به حساب </a>
                    </li>
                    ';
                }
                
                ?>
            </ul>
        </div>

        <script>
            function sendForSearchMobile(){
                var searchInput = document.getElementById('searchInputMobile').value;
                document.getElementById('searchInputResultMobile').innerHTML=searchInput;
                var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                console.log(this.responseText);
                let ok = this.responseText;
                document.getElementById('searchResultsMobile').innerHTML = ok ; 
            }
            };
            xmlhttp.open("GET", "ajax.php?searchInputMobile=" + searchInput , true);
            xmlhttp.send();
            }
        </script>

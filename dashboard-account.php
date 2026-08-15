<?php 
require('test.php');
if(isset($_POST['phone1'])){
    $namefull = $_POST['namefull1'];
    $email = $_POST['gmail1'];
    $phone = $_POST['phone1'];
    $date = $_POST['date1'];
    $error = '-';
    $ok = false;
if (strlen($namefull)<5 || strlen($namefull)>50 ){
$error='نام و نام خانوادگی را درست وارد کنید.';
}
if (strlen($phone)<11 || strlen($phone)>11 ){
    $error='شماره موبایل را درست وارد کنید ';
}
if (substr($phone,0,2) !='09'){
    $error="شماره مبایل خود را با 09 شروع کنید ";
}
if ($error=='-'){
    $number = $_COOKIE['phonenumber'];
    $sql1 = mysqli_query($db,"DELETE FROM `users` WHERE phonenumber='$number' ");
    setcookie('phonenumber', '' , time() + (86400 * 30), "/"); 
    setcookie('namefull', '' , time() + (86400 * 30), "/"); 
    setcookie('date', '' , time() + (86400 * 30), "/"); 
    setcookie('gmail', '' , time() + (86400 * 30), "/");
    $sql2= mysqli_query($db,"INSERT INTO `users`(`name`, `email`,`phonenumber`, `date`) VALUES ('$namefull','$email','$phone','$date') ");
    setcookie('phonenumber', $phone , time() + (86400 * 30), "/"); 
    setcookie('namefull',$namefull, time() + (86400 * 30), "/"); 
    setcookie('date', $date , time() + (86400 * 30), "/"); 
    setcookie('gmail', $email , time() + (86400 * 30), "/");
    $ok=true;
}
}



?>
<!doctype html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>  امیراکسسوری</title>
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

<?php 
if(isset($_COOKIE['phonenumber']) && strlen($_COOKIE['phonenumber'])==11){
    $namefull = $_COOKIE['namefull'];
    $phone = $_COOKIE['phonenumber'];
    $date = $_COOKIE['date'];
    $gmail = $_COOKIE['gmail'];
    echo '
        <div class="flex flex-col shadow rounded-lg p-4 dark:bg-gray-800 bg-white mt-5 lg:mt-0">
                <div class="flex items-center justify-between">
                <h2 class="font-DanaMedium text-lg">اطلاعات حساب کاربری</h2>
                </div>
               <form class="mt-5 grid grid-cols-12 gap-5 child:col-span-12 child:lg:col-span-6" action="dashboard-account.php" method="POST">
                <!-- ITEM -->
                 <div>
                    <label for="email" class="block text-sm font-DanaMedium text-gray-500 dark:text-gray-300">
                        نام و نام خانوادگی
                    </label>
                    <div class="mt-3 relative">
                        <input type="text" placeholder="'.$namefull.'" name="namefull1"
                        class="block w-full p-2.5 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400 transition-all
                     text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400">
                        <button type="button" class="absolute left-3 top-3 z-10">
                        <svg class="size-5 text-gray-500">
                        <use href="#edit"></use>
                        </svg>
                     </button>
                    </div>
                  </div>
                <!-- ITEM -->
                 <div>
                    <label for="email" class="block text-sm font-DanaMedium text-gray-500 dark:text-gray-300">
                        شماره موبایل
                    </label>
                    <div class="mt-3 relative">
                        <input type="text" placeholder="'.$phone.' " name="phone1"
                        class="block w-full p-2.5 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400 transition-all
                     text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400">
                        <button type="button" class="absolute left-3 top-3 z-10">
                        <svg class="size-5 text-gray-500">
                        <use href="#edit"></use>
                        </svg>
                     </button>
                    </div>
                  </div>
                <!-- ITEM -->
                 <div>
                    <label for="email" class="block text-sm font-DanaMedium text-gray-500 dark:text-gray-300">
                        ایمیل
                    </label>
                    <div class="mt-3 relative">
                        <input type="text" placeholder="'.$gmail.'" name="gmail1"
                        class="block w-full p-2.5 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400 transition-all
                     text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400">
                        <button type="button" class="absolute left-3 top-3 z-10">
                        <svg class="size-5 text-gray-500">
                        <use href="#plus"></use>
                        </svg>
                     </button>
                    </div>
                  </div>
                <!-- ITEM -->
                
                <!-- ITEM -->
                 <div>
                    <label for="email" class="block text-sm font-DanaMedium text-gray-500 dark:text-gray-300">
                        تاریخ تولد :
                    </label>
                    <div class="mt-3 relative">
                        <input type="text" placeholder="'.$date.'" name="date1"
                        class="block w-full p-2.5 text-base outline dark:outline-none outline-1 -outline-offset-1 placeholder:text-gray-400 transition-all
                     text-gray-800 dark:text-gray-100 dark:bg-gray-900 bg-slate-100 border border-transparent hover:border-slate-200 appearance-none rounded-md outline-none focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-blue-400">
                        <button type="button" class="absolute left-3 top-3 z-10">
                        <svg class="size-5 text-gray-500">
                        <use href="#edit"></use>
                        </svg>
                     </button>
                    </div>
                  </div>
                  <button class="submit-btn">
                        اعمال تغییرات
                  </button>
                </form>
                ';
            }
            ?>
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
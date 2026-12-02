<?php
require_once __DIR__ . '/includes/bootstrap.php';
store_require_login();
$user = store_current_user();
$user_id = (string) $user['id'];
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
               <div class="flex flex-col shadow rounded-lg p-4 dark:bg-gray-800 bg-white mt-5 lg:mt-0">
                <div class="flex items-center justify-between">
                 <span class="flex items-center gap-x-2">
                    <img src="./images/svg/map.png" class="w-8" alt="">
                    <h2 class="font-DanaMedium text-lg"> آدرس های من:</h2>
                </span>
                 <a href="#" class="flex items-center gap-x-1 text-blue-500">
                        <svg class="size-5  ">
                            <use href="#plus"></use>
                        </svg>
                        <h2 class="font-DanaMedium">آدرس جدید</h2>
                    </a>
                </div>
               <ul class="mt-5 space-y-3">
                <?php
                    $addrStmt = mysqli_prepare($db, 'SELECT shahr, ostan, postalcode, houseaddress FROM address WHERE user_id = ?');
                    mysqli_stmt_bind_param($addrStmt, 's', $user_id);
                    mysqli_stmt_execute($addrStmt);
                    $addrRes = mysqli_stmt_get_result($addrStmt);
                    while ($rows = mysqli_fetch_assoc($addrRes)) {
                        $shahr = (string) $rows['shahr'];
                        $ostan = (string) $rows['ostan'];
                        $postalcode = (string) $rows['postalcode'];
                        $address = (string) $rows['houseaddress'];
                        echo '
                            <li class="relative w-full border border-blue-300 dark:border-blue-400 p-4 rounded-lg">
                                <span href="#" class="flex items-center gap-x-1 text-blue-500 dark:text-blue-400">
                                    <svg class="size-6">
                                    <use href="#map"></use>
                                    </svg>
                                    <h2 class="font-DanaMedium">نام آدرس</h2>
                                </span>
                                <div class="space-y-1.5 text-gray-600 dark:text-gray-300 mt-3 mr-2">
                                <p> استان: ' . e($ostan) . ' شهر : ' . e($shahr) . '</p>
                                    <p>' . e($address) . '</p>
                                <p>کد پستی: ' . e($postalcode) . '</p>
                                <p>گیرنده: ' . e($user['name']) . '</p>
                                </div>
                                <span class="absolute left-4 bottom-3 flex items-center gap-x-4 child:cursor-pointer">
                                    <svg class="size-6 text-blue-500">
                                        <use href="#edit"></use>
                                    </svg>
                                    <svg class="size-6 text-red-500">
                                        <use href="#trash"></use>
                                    </svg>
                                </span>
                            </li>
                        ';
                    }
                    mysqli_stmt_close($addrStmt);
                ?>
                    
                    
                </ul>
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
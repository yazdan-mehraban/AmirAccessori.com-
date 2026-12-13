<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
store_require_login();
$user = store_current_user();
$userId = (int) $user['id'];
$user_id = (string) $userId;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    store_require_csrf();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'create') {
        $ostan = trim((string) ($_POST['ostan'] ?? ''));
        $shahr = trim((string) ($_POST['shahr'] ?? ''));
        $postalcode = trim((string) ($_POST['postalcode'] ?? ''));
        $houseaddress = trim((string) ($_POST['houseaddress'] ?? ''));
        if ($ostan === '' || $shahr === '' || $houseaddress === '') {
            store_flash('error', 'استان، شهر و آدرس الزامی هستند.');
        } else {
            $stmt = mysqli_prepare(
                $db,
                'INSERT INTO address (user_id, ostan, shahr, postalcode, houseaddress) VALUES (?, ?, ?, ?, ?)'
            );
            mysqli_stmt_bind_param($stmt, 'sssss', $user_id, $ostan, $shahr, $postalcode, $houseaddress);
            if (mysqli_stmt_execute($stmt)) {
                store_flash('success', 'آدرس جدید ذخیره شد.');
            } else {
                store_flash('error', 'ذخیره آدرس ناموفق بود.');
            }
            mysqli_stmt_close($stmt);
        }
        store_redirect('dashboard-address.php');
    }

    if ($action === 'delete') {
        $addressId = (int) ($_POST['address_id'] ?? 0);
        $stmt = mysqli_prepare($db, 'DELETE FROM address WHERE address_id = ? AND user_id = ?');
        mysqli_stmt_bind_param($stmt, 'is', $addressId, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        store_flash('success', 'آدرس حذف شد.');
        store_redirect('dashboard-address.php');
    }
}

$flash = store_get_flash();
$showForm = isset($_GET['new']);
?>
<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>آدرس‌های من | امیر اکسسوری</title>
    <link rel="stylesheet" href="./styles/app.css">
    <link rel="stylesheet" href="./styles/site.css">
    <link rel="stylesheet" href="./swiper/swiper.css">
    <script>
        if (localStorage.theme === "dark" || (!("theme" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
            document.documentElement.classList.add("dark");
        } else {
            document.documentElement.classList.remove("dark");
        }
    </script>
</head>

<body>
<?php include('icons.php'); ?>
<?php include('header.php'); ?>
<?php include('mobile.php'); ?>
</header>

<?php include('sidemenu.php'); ?>
               <div class="flex flex-col shadow rounded-lg p-4 dark:bg-gray-800 bg-white mt-5 lg:mt-0">
                <div class="flex items-center justify-between">
                 <span class="flex items-center gap-x-2">
                    <img src="./images/svg/map.png" class="w-8" alt="">
                    <h2 class="font-DanaMedium text-lg"> آدرس های من:</h2>
                </span>
                 <a href="dashboard-address.php?new=1" class="flex items-center gap-x-1 text-blue-500">
                        <svg class="size-5"><use href="#plus"></use></svg>
                        <h2 class="font-DanaMedium">آدرس جدید</h2>
                    </a>
                </div>

                <?php if ($flash): ?>
                    <p class="mt-3 text-sm <?= $flash['type'] === 'success' ? 'text-green-600' : 'text-red-500' ?>"><?= e($flash['message']) ?></p>
                <?php endif; ?>

                <?php if ($showForm): ?>
                <form method="post" class="mt-5 space-y-3 border border-blue-200 rounded-lg p-4">
                    <?= store_csrf_field() ?>
                    <input type="hidden" name="action" value="create">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input name="ostan" required placeholder="استان" class="p-2 rounded border dark:bg-gray-900">
                        <input name="shahr" required placeholder="شهر" class="p-2 rounded border dark:bg-gray-900">
                        <input name="postalcode" placeholder="کد پستی" class="p-2 rounded border dark:bg-gray-900">
                        <input name="houseaddress" required placeholder="آدرس کامل" class="p-2 rounded border dark:bg-gray-900 sm:col-span-2">
                    </div>
                    <div class="flex gap-2">
                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg" type="submit">ذخیره</button>
                        <a href="dashboard-address.php" class="px-4 py-2 border rounded-lg">انصراف</a>
                    </div>
                </form>
                <?php endif; ?>

               <ul class="mt-5 space-y-3">
                <?php
                    $addrStmt = mysqli_prepare($db, 'SELECT address_id, shahr, ostan, postalcode, houseaddress FROM address WHERE user_id = ?');
                    mysqli_stmt_bind_param($addrStmt, 's', $user_id);
                    mysqli_stmt_execute($addrStmt);
                    $addrRes = mysqli_stmt_get_result($addrStmt);
                    $hasAddr = false;
                    while ($rows = mysqli_fetch_assoc($addrRes)) {
                        $hasAddr = true;
                        $aid = (int) $rows['address_id'];
                        echo '
                            <li class="relative w-full border border-blue-300 dark:border-blue-400 p-4 rounded-lg">
                                <span class="flex items-center gap-x-1 text-blue-500 dark:text-blue-400">
                                    <svg class="size-6"><use href="#map"></use></svg>
                                    <h2 class="font-DanaMedium">آدرس #' . $aid . '</h2>
                                </span>
                                <div class="space-y-1.5 text-gray-600 dark:text-gray-300 mt-3 mr-2">
                                <p> استان: ' . e((string) $rows['ostan']) . ' شهر : ' . e((string) $rows['shahr']) . '</p>
                                    <p>' . e((string) $rows['houseaddress']) . '</p>
                                <p>کد پستی: ' . e((string) $rows['postalcode']) . '</p>
                                <p>گیرنده: ' . e($user['name']) . '</p>
                                </div>
                                <form method="post" class="absolute left-4 bottom-3" onsubmit="return confirm(\'حذف این آدرس؟\');">
                                    ' . store_csrf_field() . '
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="address_id" value="' . $aid . '">
                                    <button type="submit" class="text-red-500" title="حذف">
                                        <svg class="size-6"><use href="#trash"></use></svg>
                                    </button>
                                </form>
                            </li>
                        ';
                    }
                    mysqli_stmt_close($addrStmt);
                    if (!$hasAddr) {
                        echo '<li class="text-sm text-gray-500">هنوز آدرسی ثبت نشده است.</li>';
                    }
                ?>
                </ul>
               </div>
            </div>
        </div>
    </main>

    <div class="overlay"></div>
    <div class="search-overlay"></div>
    <script src="./scripts/app.js"></script>
    <script src="./scripts/dashboard.js"></script>
</body>
</html>

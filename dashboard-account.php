<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
store_require_login();

$error = '';
$ok = false;
$user = store_current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['phone1'])) {
    store_require_csrf();
    $namefull = trim((string) ($_POST['namefull1'] ?? ''));
    $email = trim((string) ($_POST['gmail1'] ?? ''));
    $phone = trim((string) ($_POST['phone1'] ?? ''));
    $date = trim((string) ($_POST['date1'] ?? $user['date']));

    if (strlen($namefull) < 5 || strlen($namefull) > 50) {
        $error = 'نام و نام خانوادگی را درست وارد کنید.';
    } elseif (strlen($phone) !== 11 || substr($phone, 0, 2) !== '09') {
        $error = 'شماره موبایل را درست وارد کنید.';
    } else {
        $uid = $user['id'];
        // Ensure phone uniqueness if changed
        $dup = mysqli_prepare($db, 'SELECT id FROM users WHERE phonenumber = ? AND id <> ? LIMIT 1');
        mysqli_stmt_bind_param($dup, 'si', $phone, $uid);
        mysqli_stmt_execute($dup);
        $dupRes = mysqli_stmt_get_result($dup);
        $exists = mysqli_fetch_assoc($dupRes);
        mysqli_stmt_close($dup);

        if ($exists) {
            $error = 'این شماره موبایل قبلاً ثبت شده است.';
        } else {
            $upd = mysqli_prepare($db, 'UPDATE users SET name = ?, email = ?, phonenumber = ?, date = ? WHERE id = ?');
            mysqli_stmt_bind_param($upd, 'ssssi', $namefull, $email, $phone, $date, $uid);
            mysqli_stmt_execute($upd);
            mysqli_stmt_close($upd);
            store_login_user([
                'id' => $uid,
                'name' => $namefull,
                'email' => $email,
                'phonenumber' => $phone,
                'date' => $date,
            ], false);
            $user = store_current_user();
            $ok = true;
        }
    }
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>اطلاعات حساب | امیر اکسسوری</title>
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
    <h2 class="font-DanaDemiBold text-lg mb-4">اطلاعات کاربری</h2>
    <?php if ($ok): ?>
        <p class="text-green-600 mb-4">اطلاعات با موفقیت ذخیره شد.</p>
    <?php elseif ($error !== ''): ?>
        <p class="text-red-500 mb-4"><?= e($error) ?></p>
    <?php endif; ?>
    <form method="post" action="dashboard-account.php" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?= store_csrf_field() ?>
        <input type="text" name="namefull1" required value="<?= e($user['name']) ?>" placeholder="نام و نام خانوادگی"
            class="block w-full py-2 px-3 rounded-md dark:bg-gray-900 bg-slate-100">
        <input type="text" name="phone1" required value="<?= e($user['phone']) ?>" placeholder="موبایل"
            class="block w-full py-2 px-3 rounded-md dark:bg-gray-900 bg-slate-100">
        <input type="email" name="gmail1" value="<?= e($user['email']) ?>" placeholder="ایمیل"
            class="block w-full py-2 px-3 rounded-md dark:bg-gray-900 bg-slate-100">
        <input type="text" name="date1" value="<?= e($user['date']) ?>" placeholder="تاریخ عضویت"
            class="block w-full py-2 px-3 rounded-md dark:bg-gray-900 bg-slate-100" readonly>
        <div class="md:col-span-2">
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">ذخیره تغییرات</button>
        </div>
    </form>
</div>

<?php include('footer.php'); ?>
<div class="overlay"></div>
<div class="search-overlay"></div>
<script src="./scripts/app.js"></script>
</body>
</html>

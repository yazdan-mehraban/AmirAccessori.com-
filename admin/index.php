<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (admin_is_logged_in()) {
    admin_redirect('home.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_require_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'لطفاً نام کاربری و رمز عبور را وارد کنید.';
    } elseif (admin_attempt_login($db, $username, $password)) {
        admin_redirect('home.php');
    } else {
        $error = 'نام کاربری یا رمز عبور اشتباه است.';
        usleep(300000);
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود · پنل مدیریت امیر اکسسوری</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="login-body">
<div class="login-wrap">
    <div class="login-card">
        <div class="login-brand">
            <div class="logo-circle">آ</div>
            <h1>امیر<span>اکسسوری</span></h1>
            <p>پنل مدیریت فروشگاه پاد سیستم</p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="index.php" autocomplete="off">
            <?= admin_csrf_field() ?>
            <div class="field">
                <label for="username">نام کاربری</label>
                <input type="text" id="username" name="username" required autofocus
                       value="<?= e($_POST['username'] ?? '') ?>">
            </div>
            <div class="field">
                <label for="password">رمز عبور</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">ورود به پنل</button>
        </form>
    </div>
</div>
</body>
</html>

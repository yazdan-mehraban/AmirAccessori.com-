<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();

$admins = [];
$ares = mysqli_query($db, 'SELECT id, username, mobile FROM admin ORDER BY id');
while ($row = mysqli_fetch_assoc($ares)) {
    $admins[] = $row;
}

$users = [];
$ures = mysqli_query($db, 'SELECT id, name, email, phonenumber, date FROM users ORDER BY id DESC');
while ($row = mysqli_fetch_assoc($ures)) {
    $users[] = $row;
}

admin_layout_start('مشتریان', 'customers.php');
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>مدیران</h2>
            <p class="panel-desc">حساب‌هایی که به این پنل دسترسی دارند</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="data">
            <thead>
            <tr>
                <th>#</th>
                <th>نام کاربری</th>
                <th>موبایل</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($admins as $i => $a): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($a['username']) ?></td>
                    <td><?= e($a['mobile']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>مشتریان فروشگاه</h2>
            <p class="panel-desc">رمز عبور / کد ورود به دلایل امنیتی نمایش داده نمی‌شود</p>
        </div>
        <span class="badge badge-blue"><?= count($users) ?> کاربر</span>
    </div>
    <div class="table-wrap">
        <?php if (!$users): ?>
            <div class="empty-state">هنوز مشتریی ثبت نشده است.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                <tr>
                    <th>#</th>
                    <th>نام</th>
                    <th>ایمیل</th>
                    <th>موبایل</th>
                    <th>تاریخ ثبت</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= (int) $u['id'] ?></td>
                        <td><?= e($u['name']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e($u['phonenumber']) ?></td>
                        <td><?= e($u['date']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php admin_layout_end(); ?>

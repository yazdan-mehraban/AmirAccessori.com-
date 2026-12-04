<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
admin_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    admin_redirect('products.php');
}

admin_require_csrf();

$action = (string) ($_POST['action'] ?? '');

function admin_save_product(mysqli $db, string $action): void
{
    $table = trim((string) ($_POST['table'] ?? ''));
    if (!admin_is_valid_product_table($table)) {
        admin_flash('error', 'دسته‌بندی محصول نامعتبر است.');
        admin_redirect('products.php');
    }

    $cat = admin_category($table);
    $id = (int) ($_POST['id'] ?? 0);

    $title = trim((string) ($_POST['title'] ?? ''));
    $brand = trim((string) ($_POST['brand'] ?? ''));
    $model = trim((string) ($_POST['model'] ?? ''));
    $wat = trim((string) ($_POST['wat'] ?? ''));
    $makhzan = trim((string) ($_POST['makhzan'] ?? ''));
    $list = trim((string) ($_POST['list'] ?? ''));
    $price = (int) ($_POST['price'] ?? 0);
    $discount = (int) ($_POST['discount'] ?? 0);
    $stock = (int) ($_POST['stock'] ?? 100);
    $image = trim((string) ($_POST['image'] ?? ''));
    $image2 = trim((string) ($_POST['image2'] ?? ''));

    if ($stock < 0) {
        $stock = 0;
    }

    $errors = [];
    if ($title === '') {
        $errors[] = 'نام محصول الزامی است.';
    }
    if ($brand === '') {
        $errors[] = 'برند الزامی است.';
    }
    if ($price < 0) {
        $errors[] = 'قیمت نمی‌تواند منفی باشد.';
    }
    if ($discount < 0 || $discount > 100) {
        $errors[] = 'تخفیف باید بین ۰ تا ۱۰۰ باشد.';
    }
    if ($cat['has_list'] && $list === '') {
        $errors[] = $cat['list_label'] . ' برای این دسته الزامی است.';
    }

    if ($errors) {
        admin_flash('error', implode(' ', $errors));
        $q = http_build_query(['table' => $table] + ($id ? ['id' => $id] : []));
        admin_redirect('product-form.php?' . $q);
    }

    if ($action === 'create') {
        if ($cat['has_list']) {
            $sql = "INSERT INTO `{$table}`
                (`title`,`brand`,`model`,`wat`,`makhzan`,`list`,`price`,`stock`,`%`,`image`,`image2`)
                VALUES (?,?,?,?,?,?,?,?,?,?,?)";
            $stmt = mysqli_prepare($db, $sql);
            mysqli_stmt_bind_param(
                $stmt,
                'ssssssiiiss',
                $title,
                $brand,
                $model,
                $wat,
                $makhzan,
                $list,
                $price,
                $stock,
                $discount,
                $image,
                $image2
            );
        } else {
            $sql = "INSERT INTO `{$table}`
                (`title`,`brand`,`model`,`wat`,`makhzan`,`price`,`stock`,`%`,`image`,`image2`)
                VALUES (?,?,?,?,?,?,?,?,?,?)";
            $stmt = mysqli_prepare($db, $sql);
            mysqli_stmt_bind_param(
                $stmt,
                'sssssiiiss',
                $title,
                $brand,
                $model,
                $wat,
                $makhzan,
                $price,
                $stock,
                $discount,
                $image,
                $image2
            );
        }
        if (!$stmt) {
            admin_flash('error', 'خطای پایگاه‌داده هنگام آماده‌سازی ثبت محصول.');
            admin_redirect('product-form.php?table=' . urlencode($table));
        }
        if (!mysqli_stmt_execute($stmt)) {
            $err = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            admin_flash('error', 'ثبت محصول ناموفق بود: ' . $err);
            admin_redirect('product-form.php?table=' . urlencode($table));
        }
        mysqli_stmt_close($stmt);
        admin_flash('success', 'محصول با موفقیت ثبت شد.');
        admin_redirect('products.php?table=' . urlencode($table));
    }

    if ($action === 'update') {
        if ($id <= 0 || !admin_get_product($db, $table, $id)) {
            admin_flash('error', 'محصول پیدا نشد.');
            admin_redirect('products.php');
        }
        if ($cat['has_list']) {
            $sql = "UPDATE `{$table}` SET
                title=?, brand=?, model=?, wat=?, makhzan=?, list=?,
                price=?, stock=?, `%`=?, image=?, image2=?
                WHERE id=?";
            $stmt = mysqli_prepare($db, $sql);
            mysqli_stmt_bind_param(
                $stmt,
                'ssssssiiissi',
                $title,
                $brand,
                $model,
                $wat,
                $makhzan,
                $list,
                $price,
                $stock,
                $discount,
                $image,
                $image2,
                $id
            );
        } else {
            $sql = "UPDATE `{$table}` SET
                title=?, brand=?, model=?, wat=?, makhzan=?,
                price=?, stock=?, `%`=?, image=?, image2=?
                WHERE id=?";
            $stmt = mysqli_prepare($db, $sql);
            mysqli_stmt_bind_param(
                $stmt,
                'sssssiiissi',
                $title,
                $brand,
                $model,
                $wat,
                $makhzan,
                $price,
                $stock,
                $discount,
                $image,
                $image2,
                $id
            );
        }
        if (!$stmt) {
            admin_flash('error', 'خطای پایگاه‌داده هنگام آماده‌سازی ویرایش محصول.');
            admin_redirect('product-form.php?table=' . urlencode($table) . '&id=' . $id);
        }
        if (!mysqli_stmt_execute($stmt)) {
            $err = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            admin_flash('error', 'ذخیره تغییرات ناموفق بود: ' . $err);
            admin_redirect('product-form.php?table=' . urlencode($table) . '&id=' . $id);
        }
        mysqli_stmt_close($stmt);
        admin_flash('success', 'تغییرات محصول ذخیره شد.');
        admin_redirect('products.php?table=' . urlencode($table));
    }

    admin_flash('error', 'عملیات ذخیره نامعتبر است.');
    admin_redirect('products.php');
}

if ($action === 'create' || $action === 'update') {
    admin_save_product($db, $action);
}

if ($action === 'delete') {
    $table = trim((string) ($_POST['table'] ?? ''));
    $id = (int) ($_POST['id'] ?? 0);
    if (!admin_is_valid_product_table($table) || $id <= 0) {
        admin_flash('error', 'درخواست حذف نامعتبر است.');
        admin_redirect('products.php');
    }
    $one = '1';
    $stmt = mysqli_prepare($db, "UPDATE `{$table}` SET del = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'si', $one, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    admin_flash('success', 'محصول از فروشگاه حذف شد.');
    admin_redirect('products.php?table=' . urlencode($table));
}

admin_flash('error', 'عملیات نامعتبر است.');
admin_redirect('products.php');

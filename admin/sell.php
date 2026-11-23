<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();

$orders = [];
$res = mysqli_query($db, 'SELECT * FROM sell ORDER BY sell_id DESC');
while ($row = mysqli_fetch_assoc($res)) {
    $miz = (string) $row['miz'];
    $title = '—';
    $customer = 'کاربر #' . $row['user_id'];
    $mobile = '';
    $address = [
        'houseaddress' => '',
        'postalcode' => '',
        'shahr' => '',
        'ostan' => '',
    ];

    if (admin_is_valid_product_table($miz)) {
        $pid = (int) $row['product_id'];
        $stmt = mysqli_prepare($db, "SELECT title FROM `{$miz}` WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 'i', $pid);
        mysqli_stmt_execute($stmt);
        $pr = mysqli_stmt_get_result($stmt);
        if ($p = mysqli_fetch_assoc($pr)) {
            $title = (string) $p['title'];
        }
        mysqli_stmt_close($stmt);
    }

    $uid = (int) $row['user_id'];
    $ustmt = mysqli_prepare($db, 'SELECT name, phonenumber FROM users WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($ustmt, 'i', $uid);
    mysqli_stmt_execute($ustmt);
    $ures = mysqli_stmt_get_result($ustmt);
    if ($u = mysqli_fetch_assoc($ures)) {
        $customer = (string) $u['name'];
        $mobile = (string) $u['phonenumber'];
    }
    mysqli_stmt_close($ustmt);

    $aid = (int) $row['address_id'];
    if ($aid > 0) {
        $astmt = mysqli_prepare($db, 'SELECT houseaddress, postalcode, shahr, ostan FROM address WHERE address_id = ? LIMIT 1');
        mysqli_stmt_bind_param($astmt, 'i', $aid);
        mysqli_stmt_execute($astmt);
        $ares = mysqli_stmt_get_result($astmt);
        if ($a = mysqli_fetch_assoc($ares)) {
            $address = $a;
        }
        mysqli_stmt_close($astmt);
    }

    $row['product_title'] = $title;
    $row['customer_name'] = $customer;
    $row['customer_mobile'] = $mobile;
    $row['address'] = $address;
    $row['category_label'] = admin_is_valid_product_table($miz) ? admin_category_label($miz) : $miz;
    $orders[] = $row;
}

admin_layout_start('سفارش‌ها', 'sell.php');
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>سفارش‌های مشتریان</h2>
            <p class="panel-desc">همه ردیف‌های فروش. جزئیات آدرس با باز کردن بخش مربوطه نمایش داده می‌شود.</p>
        </div>
        <span class="badge badge-blue"><?= count($orders) ?> مورد</span>
    </div>

    <div class="table-wrap">
        <?php if (!$orders): ?>
            <div class="empty-state">سفارشی یافت نشد.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                <tr>
                    <th>#</th>
                    <th>مشتری</th>
                    <th>موبایل</th>
                    <th>محصول</th>
                    <th>دسته</th>
                    <th>تعداد</th>
                    <th>انتخاب مشتری</th>
                    <th>وضعیت</th>
                    <th>تاریخ</th>
                    <th>آدرس</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><?= (int) $o['sell_id'] ?></td>
                        <td><?= e($o['customer_name']) ?></td>
                        <td><?= e($o['customer_mobile']) ?></td>
                        <td><?= e($o['product_title']) ?></td>
                        <td><span class="badge badge-blue"><?= e($o['category_label']) ?></span></td>
                        <td><?= (int) $o['tedad'] ?></td>
                        <td><?= e((string) $o['choice']) ?></td>
                        <td><?= e((string) $o['vazeyat']) ?></td>
                        <td><?= e((string) $o['sell_date']) ?></td>
                        <td>
                            <details>
                                <summary style="cursor:pointer;color:var(--aa-blue)">مشاهده</summary>
                                <div style="margin-top:0.4rem;font-size:0.85rem;color:var(--aa-muted);max-width:220px">
                                    <div><?= e((string) $o['address']['houseaddress']) ?></div>
                                    <div><?= e((string) $o['address']['shahr']) ?>، <?= e((string) $o['address']['ostan']) ?></div>
                                    <div>کد پستی: <?= e((string) $o['address']['postalcode']) ?></div>
                                    <?php if (!empty($o['post'])): ?>
                                        <div>ارسال: <?= e((string) $o['post']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </details>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php admin_layout_end(); ?>

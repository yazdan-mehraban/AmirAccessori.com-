<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();

$counts = admin_count_active_products($db);
$maxCat = max(1, ...array_values($counts['by_category']));

$ordersTotal = 0;
$ordersRes = mysqli_query($db, 'SELECT COUNT(*) AS c FROM sell');
if ($ordersRes) {
    $ordersTotal = (int) (mysqli_fetch_assoc($ordersRes)['c'] ?? 0);
}

$usersTotal = 0;
$usersRes = mysqli_query($db, 'SELECT COUNT(*) AS c FROM users');
if ($usersRes) {
    $usersTotal = (int) (mysqli_fetch_assoc($usersRes)['c'] ?? 0);
}

$adminsTotal = 0;
$adminsRes = mysqli_query($db, 'SELECT COUNT(*) AS c FROM admin');
if ($adminsRes) {
    $adminsTotal = (int) (mysqli_fetch_assoc($adminsRes)['c'] ?? 0);
}

$recentOrders = [];
$orderSql = "SELECT sell_id, user_id, product_id, miz, tedad, vazeyat, sell_date, choice
             FROM sell ORDER BY sell_id DESC LIMIT 8";
$orderRes = mysqli_query($db, $orderSql);
while ($row = mysqli_fetch_assoc($orderRes)) {
    $title = '—';
    $miz = (string) $row['miz'];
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
    $customer = 'کاربر #' . $row['user_id'];
    $uid = (int) $row['user_id'];
    $ustmt = mysqli_prepare($db, 'SELECT name FROM users WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($ustmt, 'i', $uid);
    mysqli_stmt_execute($ustmt);
    $ures = mysqli_stmt_get_result($ustmt);
    if ($u = mysqli_fetch_assoc($ures)) {
        $customer = (string) $u['name'];
    }
    mysqli_stmt_close($ustmt);

    $row['product_title'] = $title;
    $row['customer_name'] = $customer;
    $row['category_label'] = admin_category_label($miz);
    $recentOrders[] = $row;
}

$recentProducts = [];
foreach (admin_product_categories() as $table => $meta) {
    $sql = "SELECT id, title, brand, price, image FROM `{$table}`
            WHERE " . admin_active_del_sql() . " ORDER BY id DESC LIMIT 3";
    $res = mysqli_query($db, $sql);
    while ($row = mysqli_fetch_assoc($res)) {
        $row['table'] = $table;
        $row['category_label'] = $meta['label'];
        $recentProducts[] = $row;
    }
}
usort($recentProducts, static fn($a, $b) => (int) $b['id'] <=> (int) $a['id']);
$recentProducts = array_slice($recentProducts, 0, 8);

admin_layout_start('داشبورد', 'home.php');
?>

<section class="stats-grid">
    <article class="stat-card">
        <span>محصولات فعال</span>
        <strong><?= (int) $counts['total'] ?></strong>
    </article>
    <article class="stat-card">
        <span>سفارش‌ها</span>
        <strong><?= (int) $ordersTotal ?></strong>
    </article>
    <article class="stat-card">
        <span>مشتریان</span>
        <strong><?= (int) $usersTotal ?></strong>
    </article>
    <article class="stat-card">
        <span>حساب‌های مدیر</span>
        <strong><?= (int) $adminsTotal ?></strong>
    </article>
</section>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>محصولات بر اساس دسته</h2>
            <p class="panel-desc">تعداد واقعی از جداول محصولات</p>
        </div>
        <a class="btn btn-primary btn-sm" href="products.php">مدیریت محصولات</a>
    </div>
    <div class="category-bars">
        <?php foreach (admin_product_categories() as $table => $meta):
            $c = (int) ($counts['by_category'][$table] ?? 0);
            $pct = round(($c / $maxCat) * 100);
            ?>
            <div class="cat-row">
                <span><?= e($meta['label']) ?></span>
                <div class="bar"><i style="width: <?= $pct ?>%"></i></div>
                <em><?= $c ?></em>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>دسترسی سریع</h2>
            <p class="panel-desc">میانبرهای پرکاربرد مدیریت</p>
        </div>
    </div>
    <div class="shortcuts">
        <a class="shortcut" href="product-form.php">
            <strong>افزودن محصول</strong>
            <span>ایجاد محصول جدید در هر دسته‌بندی</span>
        </a>
        <a class="shortcut" href="bulk-prices.php">
            <strong>تغییر قیمت گروهی</strong>
            <span>به‌روزرسانی هم‌زمان قیمت چند محصول</span>
        </a>
        <a class="shortcut" href="uploads.php">
            <strong>آپلود تصویر</strong>
            <span>افزودن تصویر به کتابخانه محصولات</span>
        </a>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>سفارش‌های اخیر</h2>
            <p class="panel-desc">آخرین ردیف‌های جدول فروش</p>
        </div>
        <a class="btn btn-ghost btn-sm" href="sell.php">مشاهده همه</a>
    </div>
    <div class="table-wrap">
        <?php if (!$recentOrders): ?>
            <div class="empty-state">هنوز سفارشی ثبت نشده است.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                <tr>
                    <th>#</th>
                    <th>مشتری</th>
                    <th>محصول</th>
                    <th>دسته</th>
                    <th>تعداد</th>
                    <th>وضعیت</th>
                    <th>تاریخ</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($recentOrders as $o): ?>
                    <tr>
                        <td><?= (int) $o['sell_id'] ?></td>
                        <td><?= e($o['customer_name']) ?></td>
                        <td><?= e($o['product_title']) ?></td>
                        <td><span class="badge badge-blue"><?= e($o['category_label']) ?></span></td>
                        <td><?= (int) $o['tedad'] ?></td>
                        <td><?= e((string) $o['vazeyat']) ?></td>
                        <td><?= e((string) $o['sell_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>آخرین محصولات اضافه‌شده</h2>
            <p class="panel-desc">بر اساس بالاترین شناسه محصول در هر دسته</p>
        </div>
    </div>
    <div class="table-wrap">
        <?php if (!$recentProducts): ?>
            <div class="empty-state">محصولی یافت نشد.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                <tr>
                    <th></th>
                    <th>محصول</th>
                    <th>دسته</th>
                    <th>برند</th>
                    <th>قیمت</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($recentProducts as $p): ?>
                    <tr>
                        <td>
                            <img class="product-thumb" src="<?= e(admin_product_image_src($p['image'] ?? '')) ?>" alt="">
                        </td>
                        <td><?= e($p['title']) ?></td>
                        <td><span class="badge badge-blue"><?= e($p['category_label']) ?></span></td>
                        <td><?= e($p['brand']) ?></td>
                        <td><?= e(admin_format_price($p['price'])) ?></td>
                        <td>
                            <a class="btn btn-ghost btn-sm" href="product-form.php?table=<?= e(urlencode($p['table'])) ?>&id=<?= (int) $p['id'] ?>">ویرایش</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php admin_layout_end(); ?>

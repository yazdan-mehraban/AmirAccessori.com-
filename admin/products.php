<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();

$table = trim((string) ($_GET['table'] ?? ''));
$brand = trim((string) ($_GET['brand'] ?? ''));
$q = trim((string) ($_GET['q'] ?? ''));

if ($table !== '' && !admin_is_valid_product_table($table)) {
    $table = '';
}

$products = admin_fetch_products($db, $table !== '' ? $table : null, $brand !== '' ? $brand : null);
if ($q !== '') {
    $ql = mb_strtolower($q);
    $products = array_values(array_filter($products, static function ($p) use ($ql) {
        $hay = mb_strtolower(($p['title'] ?? '') . ' ' . ($p['brand'] ?? '') . ' ' . ($p['model'] ?? ''));
        return mb_strpos($hay, $ql) !== false;
    }));
}

$brands = admin_distinct_brands($db, $table !== '' ? $table : null);
$count = count($products);

admin_layout_start('محصولات', 'products.php');
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>فهرست محصولات</h2>
            <p class="panel-desc">جستجو، فیلتر، ویرایش یا حذف محصولات همه دسته‌ها</p>
        </div>
        <a class="btn btn-primary" href="product-form.php<?= $table ? '?table=' . e(urlencode($table)) : '' ?>">افزودن محصول</a>
    </div>

    <form class="toolbar" method="get" action="products.php">
        <div class="field">
            <label for="table">دسته‌بندی</label>
            <select name="table" id="table" onchange="this.form.submit()">
                <option value="">همه دسته‌ها</option>
                <?php foreach (admin_product_categories() as $key => $meta): ?>
                    <option value="<?= e($key) ?>" <?= $table === $key ? 'selected' : '' ?>><?= e($meta['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="brand">برند</label>
            <select name="brand" id="brand">
                <option value="">همه برندها</option>
                <?php foreach ($brands as $b): ?>
                    <option value="<?= e($b) ?>" <?= $brand === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field" style="min-width:220px;flex:1">
            <label for="q">جستجو</label>
            <input type="search" name="q" id="q" value="<?= e($q) ?>" placeholder="نام، برند، مدل…">
        </div>
        <button type="submit" class="btn btn-secondary">اعمال فیلتر</button>
        <a class="btn btn-ghost" href="products.php">پاک کردن</a>
    </form>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2><?= $count ?> محصول</h2>
        </div>
    </div>
    <div class="table-wrap">
        <?php if (!$products): ?>
            <div class="empty-state">محصولی با این فیلترها پیدا نشد.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                <tr>
                    <th></th>
                    <th>نام</th>
                    <th>دسته</th>
                    <th>برند</th>
                    <th>مدل</th>
                    <th>قیمت</th>
                    <th>تخفیف</th>
                    <th>عملیات</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <img class="product-thumb" src="<?= e(admin_product_image_src($p['image'] ?? '')) ?>" alt="">
                        </td>
                        <td>
                            <strong><?= e($p['title']) ?></strong>
                            <?php if (!empty($p['list'])): ?>
                                <div class="hint" style="color:var(--aa-muted);font-size:0.8rem"><?= e($p['list']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge badge-blue"><?= e($p['category_label']) ?></span></td>
                        <td><?= e($p['brand']) ?></td>
                        <td><?= e($p['model']) ?></td>
                        <td><?= e(admin_format_price($p['price'])) ?></td>
                        <td><?= (int) $p['discount'] ?>٪</td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-ghost btn-sm" href="product-form.php?table=<?= e(urlencode($p['table'])) ?>&id=<?= (int) $p['id'] ?>">ویرایش</a>
                                <form method="post" action="product-actions.php" style="display:inline">
                                    <?= admin_csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="table" value="<?= e($p['table']) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" data-confirm="این محصول از فروشگاه حذف شود؟">حذف</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php admin_layout_end(); ?>

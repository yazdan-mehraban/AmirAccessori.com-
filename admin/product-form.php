<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();

$table = trim((string) ($_GET['table'] ?? $_POST['table'] ?? 'pods_products'));
$id = (int) ($_GET['id'] ?? 0);

if (!admin_is_valid_product_table($table)) {
    admin_flash('error', 'دسته‌بندی نامعتبر است.');
    admin_redirect('products.php');
}

$cat = admin_category($table);
$product = null;
$isEdit = $id > 0;

if ($isEdit) {
    $product = admin_get_product($db, $table, $id);
    if (!$product) {
        admin_flash('error', 'محصول پیدا نشد.');
        admin_redirect('products.php');
    }
}

$values = [
    'title' => $product['title'] ?? '',
    'brand' => $product['brand'] ?? '',
    'model' => $product['model'] ?? '',
    'wat' => $product['wat'] ?? '',
    'makhzan' => $product['makhzan'] ?? '',
    'list' => $product['list'] ?? '',
    'price' => $product['price'] ?? '',
    'discount' => $product['discount'] ?? '0',
    'stock' => $product['stock'] ?? '100',
    'image' => $product['image'] ?? '',
    'image2' => $product['image2'] ?? '',
];

$pageTitle = $isEdit ? 'ویرایش محصول' : 'افزودن محصول';
admin_layout_start($pageTitle, 'product-form.php');
?>

<form method="post" action="product-actions.php" data-unsaved-guard class="panel" style="display:grid;gap:1.25rem">
    <?= admin_csrf_field() ?>
    <input type="hidden" name="action" value="<?= $isEdit ? 'update' : 'create' ?>">
    <input type="hidden" name="id" value="<?= (int) $id ?>">

    <div class="panel-header" style="margin:0">
        <div>
            <h2><?= e($pageTitle) ?></h2>
            <p class="panel-desc">فیلدها به‌صورت بخش‌بندی شده‌اند. موارد ستاره‌دار الزامی هستند.</p>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="products.php?table=<?= e(urlencode($table)) ?>">انصراف</a>
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'ذخیره تغییرات' : 'ثبت محصول' ?></button>
        </div>
    </div>

    <div class="form-section">
        <h3>۱. دسته‌بندی</h3>
        <div class="form-grid">
            <div class="field full">
                <label for="table">دسته محصول <span class="req">*</span></label>
                <select name="table" id="table" <?= $isEdit ? 'disabled' : '' ?> required
                        onchange="if(!this.disabled){ location.href='product-form.php?table='+encodeURIComponent(this.value); }">
                    <?php foreach (admin_product_categories() as $key => $meta): ?>
                        <option value="<?= e($key) ?>" <?= $table === $key ? 'selected' : '' ?>><?= e($meta['label']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if ($isEdit): ?>
                    <input type="hidden" name="table" value="<?= e($table) ?>">
                    <span class="hint">پس از ایجاد، دسته قابل تغییر نیست (هر دسته جدول جداگانه دارد).</span>
                <?php else: ?>
                    <span class="hint">با تغییر دسته، فرم با فیلدهای مناسب همان دسته بارگذاری می‌شود.</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3>۲. اطلاعات اصلی</h3>
        <div class="form-grid">
            <div class="field full">
                <label for="title">نام محصول <span class="req">*</span></label>
                <input type="text" id="title" name="title" required maxlength="100" value="<?= e((string) $values['title']) ?>">
            </div>
            <div class="field">
                <label for="brand">برند <span class="req">*</span></label>
                <input type="text" id="brand" name="brand" required maxlength="20" value="<?= e((string) $values['brand']) ?>" list="brandSuggestions">
                <datalist id="brandSuggestions">
                    <?php foreach (admin_distinct_brands($db, $table) as $b): ?>
                        <option value="<?= e($b) ?>"></option>
                    <?php endforeach; ?>
                </datalist>
            </div>
            <div class="field">
                <label for="model">مدل</label>
                <input type="text" id="model" name="model" maxlength="20" value="<?= e((string) $values['model']) ?>">
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3>۳. مشخصات</h3>
        <div class="form-grid">
            <div class="field">
                <label for="wat"><?= e($cat['slot1_label']) ?></label>
                <input type="text" id="wat" name="wat" maxlength="100" value="<?= e((string) $values['wat']) ?>">
            </div>
            <div class="field">
                <label for="makhzan"><?= e($cat['slot2_label']) ?></label>
                <input type="text" id="makhzan" name="makhzan" maxlength="100" value="<?= e((string) $values['makhzan']) ?>">
            </div>
            <?php if ($cat['has_list']): ?>
                <div class="field full">
                    <label for="list"><?= e($cat['list_label']) ?> <span class="req">*</span></label>
                    <input type="text" id="list" name="list" required maxlength="100" value="<?= e((string) $values['list']) ?>">
                    <span class="hint"><?= e($cat['list_hint']) ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-section">
        <h3>۴. قیمت‌گذاری</h3>
        <div class="form-grid">
            <div class="field">
                <label for="price">قیمت (تومان) <span class="req">*</span></label>
                <input type="number" id="price" name="price" required min="0" step="1" value="<?= e((string) $values['price']) ?>">
            </div>
            <div class="field">
                <label for="discount">تخفیف (درصد)</label>
                <input type="number" id="discount" name="discount" min="0" max="100" step="1" value="<?= e((string) $values['discount']) ?>">
                <span class="hint">برای بدون تخفیف عدد ۰ را وارد کنید.</span>
            </div>
            <div class="field">
                <label for="stock">موجودی انبار</label>
                <input type="number" id="stock" name="stock" min="0" step="1" value="<?= e((string) $values['stock']) ?>">
                <span class="hint">۰ یعنی ناموجود. موجودی هنگام ثبت سفارش کم می‌شود.</span>
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3>۵. تصاویر</h3>
        <p class="panel-desc" style="margin-bottom:1rem">تصویر را بکشید و رها کنید یا روی کادر کلیک کنید. فایل‌ها در پوشه <code>images/products</code> ذخیره می‌شوند.</p>
        <div class="image-slots">
            <div class="image-slot">
                <div class="preview <?= $values['image'] ? '' : 'empty' ?>" id="preview1"
                     style="<?= $values['image'] ? 'background-image:url(' . e(admin_product_image_src((string) $values['image'])) . ')' : '' ?>">
                    <?= $values['image'] ? '' : 'بدون تصویر' ?>
                </div>
                <div class="filename" id="filename1"><?= e((string) $values['image']) ?></div>
                <input type="hidden" name="image" value="<?= e((string) $values['image']) ?>">
                <div class="upload-dropzone" data-upload-zone data-target-field="image"
                     data-preview="#preview1" data-filename="#filename1">
                    <strong>تصویر اصلی</strong>
                    <span>JPG، PNG، WEBP، GIF · حداکثر ۵ مگابایت</span>
                    <input type="file" accept="image/jpeg,image/png,image/webp,image/gif" hidden>
                    <div class="upload-progress"><i></i></div>
                </div>
                <button type="button" class="btn btn-ghost btn-sm" style="margin-top:0.5rem"
                        data-clear-image="image" data-preview="#preview1" data-filename="#filename1">حذف تصویر</button>
            </div>
            <div class="image-slot">
                <div class="preview <?= $values['image2'] ? '' : 'empty' ?>" id="preview2"
                     style="<?= $values['image2'] ? 'background-image:url(' . e(admin_product_image_src((string) $values['image2'])) . ')' : '' ?>">
                    <?= $values['image2'] ? '' : 'بدون تصویر' ?>
                </div>
                <div class="filename" id="filename2"><?= e((string) $values['image2']) ?></div>
                <input type="hidden" name="image2" value="<?= e((string) $values['image2']) ?>">
                <div class="upload-dropzone" data-upload-zone data-target-field="image2"
                     data-preview="#preview2" data-filename="#filename2">
                    <strong>تصویر دوم</strong>
                    <span>اختیاری — برای گالری محصول</span>
                    <input type="file" accept="image/jpeg,image/png,image/webp,image/gif" hidden>
                    <div class="upload-progress"><i></i></div>
                </div>
                <button type="button" class="btn btn-ghost btn-sm" style="margin-top:0.5rem"
                        data-clear-image="image2" data-preview="#preview2" data-filename="#filename2">حذف تصویر</button>
            </div>
        </div>
    </div>

    <div class="actions" style="justify-content:flex-start">
        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'ذخیره تغییرات' : 'ثبت محصول' ?></button>
        <a class="btn btn-ghost" href="products.php?table=<?= e(urlencode($table)) ?>">انصراف</a>
    </div>
</form>

<?php admin_layout_end(); ?>

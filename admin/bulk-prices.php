<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();
admin_ensure_price_audit_table($db);

$step = 'filter';
$preview = [];
$filters = [
    'table' => trim((string) ($_POST['table'] ?? $_GET['table'] ?? '')),
    'brand' => trim((string) ($_POST['brand'] ?? $_GET['brand'] ?? '')),
    'operation' => (string) ($_POST['operation'] ?? 'percent_increase'),
    'value' => (float) ($_POST['value'] ?? 0),
    'selected' => array_map('strval', (array) ($_POST['selected'] ?? [])),
];

$operations = [
    'percent_increase' => 'افزایش درصدی',
    'percent_decrease' => 'کاهش درصدی',
    'fixed_increase' => 'افزایش مبلغ ثابت',
    'fixed_decrease' => 'کاهش مبلغ ثابت',
];

function admin_calc_new_price(int $current, string $operation, float $value): int
{
    if ($value < 0) {
        $value = 0;
    }
    switch ($operation) {
        case 'percent_increase':
            $new = (int) round($current * (1 + ($value / 100)));
            break;
        case 'percent_decrease':
            $new = (int) round($current * (1 - ($value / 100)));
            break;
        case 'fixed_increase':
            $new = (int) round($current + $value);
            break;
        case 'fixed_decrease':
            $new = (int) round($current - $value);
            break;
        default:
            $new = $current;
    }
    return max(0, $new);
}

function admin_parse_selected_key(string $key): ?array
{
    $parts = explode('|', $key, 2);
    if (count($parts) !== 2) {
        return null;
    }
    $table = $parts[0];
    $id = $parts[1];
    if (!admin_is_valid_product_table($table) || !ctype_digit($id)) {
        return null;
    }
    return ['table' => $table, 'id' => (int) $id];
}

$brandOptions = admin_distinct_brands(
    $db,
    ($filters['table'] !== '' && admin_is_valid_product_table($filters['table'])) ? $filters['table'] : null
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_require_csrf();
    $action = (string) ($_POST['form_action'] ?? 'preview');

    if ($filters['table'] !== '' && !admin_is_valid_product_table($filters['table'])) {
        admin_flash('error', 'فیلتر دسته‌بندی نامعتبر است.');
        admin_redirect('bulk-prices.php');
    }
    if (!isset($operations[$filters['operation']])) {
        admin_flash('error', 'نوع تغییر قیمت نامعتبر است.');
        admin_redirect('bulk-prices.php');
    }
    if ($filters['value'] <= 0) {
        admin_flash('error', 'مقدار تغییر باید بزرگ‌تر از صفر باشد.');
        admin_redirect('bulk-prices.php');
    }

    $candidates = admin_fetch_products(
        $db,
        $filters['table'] !== '' ? $filters['table'] : null,
        $filters['brand'] !== '' ? $filters['brand'] : null
    );

    $selectedMap = [];
    foreach ($filters['selected'] as $key) {
        $parsed = admin_parse_selected_key($key);
        if ($parsed) {
            $selectedMap[$parsed['table'] . '|' . $parsed['id']] = true;
        }
    }

    if ($action === 'preview' || $action === 'apply') {
        foreach ($candidates as $p) {
            $key = $p['table'] . '|' . $p['id'];
            // Require an explicit selection — empty selection must NOT update all products.
            if (!isset($selectedMap[$key])) {
                continue;
            }
            $old = (int) $p['price'];
            $new = admin_calc_new_price($old, $filters['operation'], $filters['value']);
            $preview[] = [
                'key' => $key,
                'table' => $p['table'],
                'id' => (int) $p['id'],
                'title' => $p['title'],
                'category_label' => $p['category_label'],
                'brand' => $p['brand'],
                'old_price' => $old,
                'new_price' => $new,
                'diff' => $new - $old,
            ];
        }
        $step = 'preview';
    }

    if ($action === 'apply') {
        if (!$preview) {
            admin_flash('error', 'محصولی برای به‌روزرسانی انتخاب نشده است.');
            admin_redirect('bulk-prices.php');
        }
        if (empty($_POST['confirm_apply'])) {
            admin_flash('error', 'لطفاً قبل از اعمال، تأیید نهایی را علامت بزنید.');
        } else {
            $operationId = bin2hex(random_bytes(16));
            $adminUser = admin_current_user()['username'];
            $now = date('Y-m-d H:i:s');
            $updated = 0;

            mysqli_begin_transaction($db);
            try {
                foreach ($preview as $row) {
                    $fresh = admin_get_product($db, $row['table'], $row['id']);
                    if (!$fresh || (string) $fresh['del'] === '1' || (int) $fresh['del'] === 1) {
                        throw new RuntimeException('محصول در حین به‌روزرسانی موجود نبود: ' . $row['title']);
                    }
                    if ($filters['brand'] !== '' && trim((string) $fresh['brand']) !== $filters['brand']) {
                        throw new RuntimeException('عدم تطابق برند برای محصول: ' . $row['title']);
                    }

                    $oldPrice = (int) $fresh['price'];
                    $newPrice = admin_calc_new_price($oldPrice, $filters['operation'], $filters['value']);
                    $pid = (int) $row['id'];
                    $tableName = $row['table'];
                    $title = (string) $fresh['title'];
                    $brand = (string) $fresh['brand'];
                    $op = $filters['operation'];
                    $adj = $filters['value'];

                    $stmt = mysqli_prepare($db, "UPDATE `{$tableName}` SET price = ? WHERE id = ?");
                    mysqli_stmt_bind_param($stmt, 'ii', $newPrice, $pid);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);

                    $log = mysqli_prepare(
                        $db,
                        'INSERT INTO price_audit_log
                        (operation_id, admin_username, product_table, product_id, product_title, brand, old_price, new_price, operation_type, adjustment_value, created_at)
                        VALUES (?,?,?,?,?,?,?,?,?,?,?)'
                    );
                    mysqli_stmt_bind_param(
                        $log,
                        'sssissiisds',
                        $operationId,
                        $adminUser,
                        $tableName,
                        $pid,
                        $title,
                        $brand,
                        $oldPrice,
                        $newPrice,
                        $op,
                        $adj,
                        $now
                    );
                    mysqli_stmt_execute($log);
                    mysqli_stmt_close($log);
                    $updated++;
                }
                mysqli_commit($db);
                admin_flash('success', "تغییر قیمت گروهی روی {$updated} محصول اعمال شد. شناسه گزارش: {$operationId}");
                admin_redirect('bulk-prices.php');
            } catch (Throwable $e) {
                mysqli_rollback($db);
                admin_flash('error', 'عملیات ناموفق بود و تغییرات برگردانده شد: ' . $e->getMessage());
                admin_redirect('bulk-prices.php');
            }
        }
    }
}

$audits = [];
$auditRes = @mysqli_query($db, 'SELECT operation_id, admin_username, operation_type, adjustment_value, created_at, COUNT(*) AS cnt
    FROM price_audit_log GROUP BY operation_id, admin_username, operation_type, adjustment_value, created_at
    ORDER BY created_at DESC LIMIT 8');
if ($auditRes) {
    while ($row = mysqli_fetch_assoc($auditRes)) {
        $audits[] = $row;
    }
}

$filterProducts = [];
if ($filters['table'] !== '' || $filters['brand'] !== '') {
    $filterProducts = admin_fetch_products(
        $db,
        $filters['table'] !== '' ? $filters['table'] : null,
        $filters['brand'] !== '' ? $filters['brand'] : null
    );
}

admin_layout_start('تغییر قیمت گروهی', 'bulk-prices.php');
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>به‌روزرسانی هم‌زمان قیمت‌ها</h2>
            <p class="panel-desc">با فیلتر دسته و/یا برند، انتخاب محصول، پیش‌نمایش و تأیید نهایی قیمت‌ها را تغییر دهید.</p>
        </div>
    </div>

    <form method="post" action="bulk-prices.php" id="bulkForm">
        <?= admin_csrf_field() ?>
        <input type="hidden" name="form_action" id="formAction" value="preview">

        <div class="form-grid" style="margin-bottom:1rem">
            <div class="field">
                <label for="table">دسته‌بندی</label>
                <select name="table" id="table">
                    <option value="">همه دسته‌ها</option>
                    <?php foreach (admin_product_categories() as $key => $meta): ?>
                        <option value="<?= e($key) ?>" <?= $filters['table'] === $key ? 'selected' : '' ?>><?= e($meta['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="brand">برند</label>
                <select name="brand" id="brand">
                    <option value="">همه برندها</option>
                    <?php foreach ($brandOptions as $b): ?>
                        <option value="<?= e($b) ?>" <?= $filters['brand'] === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="operation">نوع تغییر <span class="req">*</span></label>
                <select name="operation" id="operation" required>
                    <?php foreach ($operations as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['operation'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="value">مقدار تغییر <span class="req">*</span></label>
                <input type="number" name="value" id="value" min="0.01" step="0.01" required value="<?= e((string) ($filters['value'] ?: '')) ?>" placeholder="مثلاً ۱۰ برای ۱۰٪ یا ۵۰۰۰۰ تومان">
                <span class="hint">برای روش درصدی عدد درصد، برای مبلغ ثابت عدد تومان وارد کنید.</span>
            </div>
        </div>

        <?php
        $list = $preview ?: $filterProducts;
        if (!$list && ($filters['table'] !== '' || $filters['brand'] !== '')): ?>
            <div class="alert alert-warning">هیچ محصول فعالی با این فیلترها پیدا نشد.</div>
        <?php elseif ($list): ?>
            <div class="panel-header" style="padding:0;margin-bottom:0.75rem">
                <h2 style="font-size:1rem;margin:0"><?= $step === 'preview' ? 'پیش‌نمایش' : 'انتخاب محصولات' ?></h2>
                <?php if ($step !== 'preview'): ?>
                    <label style="font-size:0.85rem;color:var(--aa-muted)">
                        <input type="checkbox" class="select-all-products"> انتخاب همه موارد لیست
                    </label>
                <?php endif; ?>
            </div>
            <div class="table-wrap">
                <table class="data preview-table">
                    <thead>
                    <tr>
                        <?php if ($step !== 'preview'): ?><th></th><?php endif; ?>
                        <th>محصول</th>
                        <th>دسته</th>
                        <th>برند</th>
                        <th>قیمت فعلی</th>
                        <?php if ($step === 'preview'): ?>
                            <th>قیمت جدید</th>
                            <th>اختلاف</th>
                        <?php endif; ?>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($list as $p):
                        $key = isset($p['key']) ? $p['key'] : ($p['table'] . '|' . $p['id']);
                        $checked = empty($filters['selected']) || in_array($key, $filters['selected'], true);
                        ?>
                        <tr>
                            <?php if ($step !== 'preview'): ?>
                                <td>
                                    <input type="checkbox" name="selected[]" value="<?= e($key) ?>" class="prod-check" <?= $checked ? 'checked' : '' ?>>
                                </td>
                            <?php else: ?>
                                <input type="hidden" name="selected[]" value="<?= e($key) ?>">
                            <?php endif; ?>
                            <td><?= e($p['title']) ?></td>
                            <td><span class="badge badge-blue"><?= e($p['category_label']) ?></span></td>
                            <td><?= e($p['brand']) ?></td>
                            <td><?= e(admin_format_price($p['old_price'] ?? $p['price'])) ?></td>
                            <?php if ($step === 'preview'): ?>
                                <td><strong><?= e(admin_format_price($p['new_price'])) ?></strong></td>
                                <td class="<?= ($p['diff'] ?? 0) >= 0 ? 'diff-up' : 'diff-down' ?>">
                                    <?= ($p['diff'] ?? 0) >= 0 ? '+' : '' ?><?= e(number_format((int) $p['diff'])) ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($step === 'preview'): ?>
                <p style="margin:0.75rem 0;color:var(--aa-muted)"><strong><?= count($preview) ?></strong> محصول به‌روزرسانی می‌شود.</p>
                <div class="confirm-box" style="margin-bottom:1rem">
                    <label style="display:flex;gap:0.6rem;align-items:flex-start">
                        <input type="checkbox" name="confirm_apply" value="1" required>
                        <span>متوجه هستم که این تغییر قیمت بلافاصله روی محصولات انتخاب‌شده اعمال می‌شود و به‌صورت خودکار برگشت‌پذیر نیست (گزارش در لاگ ثبت می‌شود).</span>
                    </label>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info">دسته و/یا برند را انتخاب کنید، مقدار تغییر را وارد کنید و پیش‌نمایش بگیرید. یا از لیست همه محصولات زیر موارد را انتخاب کنید.</div>
            <?php
            $all = admin_fetch_products($db);
            if ($all): ?>
                <div class="panel-header" style="padding:0;margin:1rem 0 0.75rem">
                    <h2 style="font-size:1rem;margin:0">یا از همه محصولات انتخاب کنید</h2>
                    <label style="font-size:0.85rem;color:var(--aa-muted)"><input type="checkbox" class="select-all-products"> انتخاب همه</label>
                </div>
                <div class="table-wrap" style="max-height:360px;overflow:auto">
                    <table class="data">
                        <thead>
                        <tr><th></th><th>محصول</th><th>دسته</th><th>برند</th><th>قیمت</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($all as $p):
                            $key = $p['table'] . '|' . $p['id']; ?>
                            <tr>
                                <td><input type="checkbox" name="selected[]" value="<?= e($key) ?>" class="prod-check"></td>
                                <td><?= e($p['title']) ?></td>
                                <td><?= e($p['category_label']) ?></td>
                                <td><?= e($p['brand']) ?></td>
                                <td><?= e(admin_format_price($p['price'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="actions" style="margin-top:1.25rem">
            <?php if ($step === 'preview'): ?>
                <a class="btn btn-ghost" href="bulk-prices.php">شروع مجدد</a>
                <button type="submit" class="btn btn-primary" onclick="document.getElementById('formAction').value='apply'">اعمال تغییر قیمت</button>
            <?php else: ?>
                <button type="submit" class="btn btn-primary" onclick="document.getElementById('formAction').value='preview'">پیش‌نمایش تغییرات</button>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php if ($audits): ?>
<div class="panel">
    <div class="panel-header">
        <div>
            <h2>عملیات‌های اخیر</h2>
            <p class="panel-desc">از جدول گزارش تغییر قیمت</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="data">
            <thead>
            <tr>
                <th>زمان</th>
                <th>مدیر</th>
                <th>نوع عملیات</th>
                <th>مقدار</th>
                <th>تعداد محصول</th>
                <th>شناسه گزارش</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($audits as $a): ?>
                <tr>
                    <td><?= e($a['created_at']) ?></td>
                    <td><?= e($a['admin_username']) ?></td>
                    <td><?= e($operations[$a['operation_type']] ?? $a['operation_type']) ?></td>
                    <td><?= e((string) $a['adjustment_value']) ?></td>
                    <td><?= (int) $a['cnt'] ?></td>
                    <td style="font-size:0.75rem;word-break:break-all"><?= e($a['operation_id']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<script>
document.querySelectorAll('.select-all-products').forEach(function (el) {
  el.addEventListener('change', function () {
    var checked = this.checked;
    document.querySelectorAll('.prod-check').forEach(function (cb) { cb.checked = checked; });
    document.querySelectorAll('.select-all-products').forEach(function (other) { other.checked = checked; });
  });
});
</script>

<?php admin_layout_end(); ?>

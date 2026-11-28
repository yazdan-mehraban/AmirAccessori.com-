<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
require_once dirname(__DIR__) . '/includes/orders.php';
require_once dirname(__DIR__) . '/includes/helpers.php';
admin_require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    admin_require_csrf();
    $sellId = (int) ($_POST['sell_id'] ?? 0);
    $orderCode = trim((string) ($_POST['order_code'] ?? ''));
    $status = trim((string) ($_POST['vazeyat'] ?? ''));
    $applyGroup = !empty($_POST['apply_group']);

    if ($applyGroup && $orderCode !== '') {
        $ok = store_update_order_status_by_code($db, $orderCode, $status);
    } else {
        $ok = store_update_order_status($db, $sellId, $status);
    }

    admin_flash($ok ? 'success' : 'error', $ok ? 'وضعیت سفارش به‌روز شد.' : 'به‌روزرسانی وضعیت ناموفق بود.');
    admin_redirect('sell.php');
}

$statusFilter = trim((string) ($_GET['status'] ?? ''));
$orders = [];
$sql = 'SELECT * FROM sell';
if ($statusFilter !== '' && in_array($statusFilter, store_allowed_order_statuses(), true)) {
    $sql .= ' WHERE vazeyat = ?';
    $stmt = mysqli_prepare($db, $sql . ' ORDER BY sell_id DESC');
    mysqli_stmt_bind_param($stmt, 's', $statusFilter);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
} else {
    $res = mysqli_query($db, $sql . ' ORDER BY sell_id DESC');
}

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
        $pstmt = mysqli_prepare($db, "SELECT title FROM `{$miz}` WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($pstmt, 'i', $pid);
        mysqli_stmt_execute($pstmt);
        $pr = mysqli_stmt_get_result($pstmt);
        if ($p = mysqli_fetch_assoc($pr)) {
            $title = (string) $p['title'];
        }
        mysqli_stmt_close($pstmt);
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
            <p class="panel-desc">وضعیت سفارش را از اینجا تغییر دهید. برای سفارش‌های گروهی می‌توانید همه ردیف‌های یک کد را یکجا به‌روز کنید.</p>
        </div>
        <span class="badge badge-blue"><?= count($orders) ?> مورد</span>
    </div>

    <form method="get" class="filters" style="margin-bottom:1rem;display:flex;gap:0.75rem;flex-wrap:wrap;align-items:end">
        <div class="field">
            <label for="status">فیلتر وضعیت</label>
            <select name="status" id="status">
                <option value="">همه</option>
                <?php foreach (store_allowed_order_statuses() as $st): ?>
                    <option value="<?= e($st) ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">اعمال</button>
    </form>

    <div class="table-wrap">
        <?php if (!$orders): ?>
            <div class="empty-state">سفارشی یافت نشد.</div>
        <?php else: ?>
            <table class="data">
                <thead>
                <tr>
                    <th>#</th>
                    <th>کد سفارش</th>
                    <th>مشتری</th>
                    <th>موبایل</th>
                    <th>محصول</th>
                    <th>تعداد</th>
                    <th>مبلغ</th>
                    <th>وضعیت</th>
                    <th>تاریخ</th>
                    <th>آدرس</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><?= (int) $o['sell_id'] ?></td>
                        <td><?= e((string) ($o['order_code'] ?? '')) ?></td>
                        <td><?= e($o['customer_name']) ?></td>
                        <td><?= e($o['customer_mobile']) ?></td>
                        <td>
                            <?= e($o['product_title']) ?>
                            <?php if (!empty($o['choice'])): ?>
                                <div style="font-size:0.8rem;color:var(--aa-muted)"><?= e((string) $o['choice']) ?></div>
                            <?php endif; ?>
                            <div><span class="badge badge-blue"><?= e($o['category_label']) ?></span></div>
                        </td>
                        <td><?= (int) $o['tedad'] ?></td>
                        <td>
                            <?php
                            $line = (int) ($o['line_total'] ?? 0);
                            echo $line > 0 ? e(number_format($line) . ' تومان') : '—';
                            ?>
                        </td>
                        <td>
                            <form method="post" style="display:grid;gap:0.35rem;min-width:160px">
                                <?= admin_csrf_field() ?>
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="sell_id" value="<?= (int) $o['sell_id'] ?>">
                                <input type="hidden" name="order_code" value="<?= e((string) ($o['order_code'] ?? '')) ?>">
                                <select name="vazeyat">
                                    <?php foreach (store_allowed_order_statuses() as $st): ?>
                                        <option value="<?= e($st) ?>" <?= ((string) $o['vazeyat'] === $st) ? 'selected' : '' ?>><?= e($st) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (!empty($o['order_code'])): ?>
                                    <label style="font-size:0.75rem;display:flex;gap:0.35rem;align-items:center">
                                        <input type="checkbox" name="apply_group" value="1"> همه ردیف‌های این کد
                                    </label>
                                <?php endif; ?>
                                <button type="submit" class="btn btn-ghost btn-sm">ذخیره</button>
                            </form>
                        </td>
                        <td><?= e((string) $o['sell_date']) ?></td>
                        <td>
                            <details>
                                <summary style="cursor:pointer;color:var(--aa-blue)">مشاهده</summary>
                                <div style="margin-top:0.4rem;font-size:0.85rem;color:var(--aa-muted);max-width:220px">
                                    <div><?= e((string) $o['address']['houseaddress']) ?></div>
                                    <div><?= e((string) $o['address']['shahr']) ?>، <?= e((string) $o['address']['ostan']) ?></div>
                                    <div>کد پستی: <?= e((string) $o['address']['postalcode']) ?></div>
                                    <?php if (!empty($o['post'])): ?>
                                        <div>ارسال: <?= e(store_shipping_label((string) $o['post'])) ?></div>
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

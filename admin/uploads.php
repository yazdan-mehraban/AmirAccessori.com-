<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();

$mediaDir = realpath(__DIR__ . '/../images/products');
$files = [];
if ($mediaDir !== false) {
    foreach (scandir($mediaDir) ?: [] as $f) {
        if ($f === '.' || $f === '..') {
            continue;
        }
        $path = $mediaDir . DIRECTORY_SEPARATOR . $f;
        if (!is_file($path)) {
            continue;
        }
        $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            continue;
        }
        $files[] = [
            'name' => $f,
            'mtime' => filemtime($path),
            'size' => filesize($path),
            'url' => '../images/products/' . rawurlencode($f),
        ];
    }
    usort($files, static fn($a, $b) => $b['mtime'] <=> $a['mtime']);
}

admin_layout_start('رسانه و تصاویر', 'uploads.php');
?>
<div style="display:none"><?= admin_csrf_field() ?></div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>آپلود تصویر محصول</h2>
            <p class="panel-desc">فایل‌ها در <code>images/products/</code> ذخیره می‌شوند — همان مسیری که فروشگاه استفاده می‌کند. می‌توانید هنگام ویرایش محصول هم تصویر آپلود کنید.</p>
        </div>
    </div>

    <div class="upload-dropzone" data-upload-zone data-target-field="last_upload" data-preview="#mediaPreview" data-filename="#mediaFilename" style="padding:2rem">
        <strong>تصویر را اینجا رها کنید یا برای انتخاب کلیک کنید</strong>
        <span>JPG، PNG، WEBP، GIF · حداکثر ۵ مگابایت</span>
        <input type="file" accept="image/jpeg,image/png,image/webp,image/gif" hidden>
        <div class="upload-progress"><i></i></div>
    </div>
    <input type="hidden" name="last_upload" value="">
    <div style="margin-top:1rem;display:flex;gap:1rem;align-items:center">
        <div class="preview empty" id="mediaPreview" style="width:96px;height:96px;border-radius:12px;border:1px solid var(--aa-line);background:#f8fafc center/cover no-repeat;display:grid;place-items:center;color:var(--aa-muted);font-size:0.75rem">پیش‌نمایش</div>
        <div>
            <div class="filename" id="mediaFilename"></div>
            <p class="panel-desc">پس از آپلود، نام فایل را در فرم محصول وارد کنید یا از بخش تصاویر فرم محصول استفاده کنید.</p>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>کتابخانه تصاویر</h2>
            <p class="panel-desc"><?= count($files) ?> تصویر روی سرور</p>
        </div>
    </div>
    <?php if (!$files): ?>
        <div class="empty-state">تصویری در images/products یافت نشد.</div>
    <?php else: ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:0.85rem">
            <?php foreach ($files as $f): ?>
                <figure style="margin:0;border:1px solid var(--aa-line);border-radius:12px;overflow:hidden;background:#fff">
                    <img src="<?= e($f['url']) ?>" alt="<?= e($f['name']) ?>" style="aspect-ratio:1;object-fit:cover;width:100%">
                    <figcaption style="padding:0.55rem 0.65rem;font-size:0.75rem;color:var(--aa-muted);word-break:break-all">
                        <?= e($f['name']) ?>
                        <div><?= number_format((int) $f['size'] / 1024, 1) ?> کیلوبایت</div>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll('[data-upload-zone]').forEach(function () {
  var filename = document.getElementById('mediaFilename');
  if (!filename) return;
  var obs = new MutationObserver(function () {
    if (filename.textContent && filename.textContent.trim() !== '') {
      setTimeout(function () { location.reload(); }, 700);
    }
  });
  obs.observe(filename, { childList: true, characterData: true, subtree: true });
});
</script>

<?php admin_layout_end(); ?>

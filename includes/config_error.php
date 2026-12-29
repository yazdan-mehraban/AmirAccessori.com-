<?php
declare(strict_types=1);

/**
 * Visible setup guidance when production hosting is not configured (no secrets in output).
 */
function store_render_db_setup_required(array $missingKeys = []): void
{
    if (!headers_sent()) {
        http_response_code(503);
        header('Content-Type: text/html; charset=UTF-8');
    }
    $missing = $missingKeys !== [] ? implode(', ', $missingKeys) : 'DB_HOST, DB_NAME, DB_USER, DB_PASSWORD';
    $doc = 'deploy/DEPLOY_CPANEL.md';
    echo '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1"><title>پیکربندی میزبانی</title>';
    echo '<style>body{font-family:tahoma,system-ui;max-width:42rem;margin:2rem auto;padding:0 1rem;line-height:1.7;color:#1e293b}';
    echo 'code{background:#f1f5f9;padding:.1rem .35rem;border-radius:4px}h1{font-size:1.25rem}</style></head><body>';
    echo '<h1>پیکربندی پایگاه داده انجام نشده است</h1>';
    echo '<p>فایل <code>.env</code> در کنار <code>index.php</code> باید تکمیل شود (مقادیر <code>CHANGE_ME_…</code> را با اطلاعات واقعی cPanel جایگزین کنید).</p>';
    echo '<p>موارد نیازمند ویرایش: <code>' . htmlspecialchars($missing, ENT_QUOTES, 'UTF-8') . '</code></p>';
    echo '<p>راهنمای کامل: <code>' . htmlspecialchars($doc, ENT_QUOTES, 'UTF-8') . '</code> (پس از بارگذاری فایل‌های سایت)</p>';
    echo '<p>پس از ایجاد <code>.env</code>، این صفحه دیگر نمایش داده نمی‌شود. جزئیات فنی در error_log سرور ثبت می‌شود.</p>';
    echo '</body></html>';
    exit(1);
}
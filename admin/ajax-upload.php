<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
admin_require_login();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'روش درخواست مجاز نیست'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!admin_csrf_verify($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'توکن امنیتی نامعتبر است'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($_FILES['file']) || !is_uploaded_file($_FILES['file']['tmp_name'])) {
    echo json_encode(['ok' => false, 'error' => 'فایلی ارسال نشده است'], JSON_UNESCAPED_UNICODE);
    exit;
}

$file = $_FILES['file'];
if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    echo json_encode(['ok' => false, 'error' => 'خطای آپلود (کد ' . (int) $file['error'] . ')'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($file['size'] > 5 * 1024 * 1024) {
    echo json_encode(['ok' => false, 'error' => 'حجم فایل نباید بیشتر از ۵ مگابایت باشد'], JSON_UNESCAPED_UNICODE);
    exit;
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);
$allowed = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    'image/gif' => 'gif',
];
if (!isset($allowed[$mime])) {
    echo json_encode(['ok' => false, 'error' => 'فقط فایل‌های JPG، PNG، WEBP و GIF مجاز هستند'], JSON_UNESCAPED_UNICODE);
    exit;
}

$original = pathinfo((string) $file['name'], PATHINFO_FILENAME);
$safeBase = preg_replace('/[^a-zA-Z0-9_-]+/', '-', $original) ?: 'product';
$safeBase = trim($safeBase, '-');
$filename = $safeBase . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $allowed[$mime];

$targetDir = realpath(__DIR__ . '/../images/products');
if ($targetDir === false) {
    echo json_encode(['ok' => false, 'error' => 'پوشه آپلود یافت نشد'], JSON_UNESCAPED_UNICODE);
    exit;
}
$targetPath = $targetDir . DIRECTORY_SEPARATOR . $filename;

if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    echo json_encode(['ok' => false, 'error' => 'ذخیره فایل انجام نشد'], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    'ok' => true,
    'filename' => $filename,
    'url' => '../images/products/' . rawurlencode($filename),
], JSON_UNESCAPED_UNICODE);

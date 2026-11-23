<?php
declare(strict_types=1);

function admin_nav_items(): array
{
    return [
        ['href' => 'home.php', 'label' => 'داشبورد', 'icon' => 'dashboard', 'match' => ['home.php']],
        ['href' => 'products.php', 'label' => 'محصولات', 'icon' => 'products', 'match' => ['products.php', 'product-form.php']],
        ['href' => 'bulk-prices.php', 'label' => 'تغییر قیمت گروهی', 'icon' => 'prices', 'match' => ['bulk-prices.php']],
        ['href' => 'sell.php', 'label' => 'سفارش‌ها', 'icon' => 'orders', 'match' => ['sell.php']],
        ['href' => 'uploads.php', 'label' => 'رسانه و تصاویر', 'icon' => 'media', 'match' => ['uploads.php']],
        ['href' => 'customers.php', 'label' => 'مشتریان', 'icon' => 'users', 'match' => ['customers.php']],
    ];
}

function admin_icon(string $name): string
{
    $icons = [
        'dashboard' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 13h6V4H4v9zm10 7h6V4h-6v16zM4 20h6v-5H4v5zm10-9h6V4h-6v7z"/></svg>',
        'products' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.3 7L12 12l8.7-5M12 22V12"/></svg>',
        'prices' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
        'orders' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 2h12l2 7H4l2-7z"/><path d="M4 9v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9"/><path d="M9 13h6"/></svg>',
        'media' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>',
        'users' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'logout' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5M21 12H9"/></svg>',
        'menu' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 6h18M3 12h18M3 18h18"/></svg>',
    ];
    return $icons[$name] ?? '';
}

function admin_layout_start(string $title, string $activeFile = ''): void
{
    $user = admin_current_user();
    $flash = admin_get_flash();
    $page = $activeFile !== '' ? $activeFile : basename($_SERVER['PHP_SELF']);
    ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> · پنل مدیریت امیر اکسسوری</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <span class="brand-mark">آ</span>
            <div>
                <strong>امیر<span>اکسسوری</span></strong>
                <small>پنل مدیریت</small>
            </div>
        </div>
        <nav class="sidebar-nav">
            <?php foreach (admin_nav_items() as $item): ?>
                <?php $isActive = in_array($page, $item['match'], true); ?>
                <a href="<?= e($item['href']) ?>" class="nav-link<?= $isActive ? ' is-active' : '' ?>">
                    <span class="nav-icon"><?= admin_icon($item['icon']) ?></span>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <span class="user-avatar"><?= e(mb_substr($user['username'], 0, 1)) ?></span>
                <div>
                    <strong><?= e($user['username']) ?></strong>
                    <small>مدیر سیستم</small>
                </div>
            </div>
            <a class="nav-link logout-link" href="logout.php">
                <span class="nav-icon"><?= admin_icon('logout') ?></span>
                <span>خروج</span>
            </a>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button type="button" class="icon-btn sidebar-toggle" id="sidebarToggle" aria-label="منو">
                <?= admin_icon('menu') ?>
            </button>
            <div class="topbar-title">
                <h1><?= e($title) ?></h1>
            </div>
            <div class="topbar-meta">
                <time datetime="<?= e(date('c')) ?>"><?= e(date('Y/m/d H:i')) ?></time>
            </div>
        </header>

        <main class="admin-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>
    <?php
}

function admin_layout_end(): void
{
    ?>
        </main>
    </div>
</div>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
<script src="assets/js/admin.js"></script>
</body>
</html>
    <?php
}

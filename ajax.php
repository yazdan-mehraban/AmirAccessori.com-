<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

// Add to cart (AJAX) — same logic as sell.php, JSON response for live header cart.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_add'])) {
    header('Content-Type: application/json; charset=utf-8');
    if (!store_is_logged_in()) {
        echo json_encode([
            'ok' => false,
            'error' => 'login',
            'message' => 'برای افزودن به سبد خرید ابتدا وارد شوید.',
            'needs_option' => false,
            'count' => 0,
            'payable' => 0,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if (!store_csrf_verify($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'csrf', 'message' => 'درخواست نامعتبر است.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $result = store_cart_add_item(
        $db,
        store_user_id(),
        (int) ($_POST['product_id'] ?? 0),
        (string) ($_POST['type'] ?? ''),
        (int) ($_POST['tedad'] ?? 1),
        trim((string) ($_POST['choice'] ?? ''))
    );
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    exit;
}

// Wishlist toggle (AJAX) — no full page reload / scroll loss.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['favorite_toggle'])) {
    header('Content-Type: application/json; charset=utf-8');
    if (!store_is_logged_in()) {
        echo json_encode([
            'ok' => false,
            'error' => 'login',
            'favorited' => false,
            'message' => 'برای افزودن به علاقه‌مندی‌ها ابتدا وارد شوید.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if (!store_csrf_verify($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'csrf', 'favorited' => false, 'message' => 'درخواست نامعتبر است.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $result = store_favorite_toggle(
        $db,
        store_user_id(),
        (int) ($_POST['product_id'] ?? 0),
        (string) ($_POST['type'] ?? '')
    );
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    exit;
}

// Cart quantity: prefer POST adjust (±1) with CSRF; keep legacy GET absolute set.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_action'])) {
    header('Content-Type: application/json; charset=utf-8');
    if (!store_is_logged_in()) {
        echo json_encode(['ok' => false, 'error' => 'login']);
        exit;
    }
    if (!store_csrf_verify($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'csrf']);
        exit;
    }

    $sabadId = (int) ($_POST['sabad_id'] ?? 0);
    $action = (string) $_POST['cart_action'];
    $ok = false;
    if ($action === 'increase') {
        $ok = store_cart_adjust_qty($db, store_user_id(), $sabadId, 1);
    } elseif ($action === 'decrease') {
        $ok = store_cart_adjust_qty($db, store_user_id(), $sabadId, -1);
    } elseif ($action === 'set') {
        $ok = store_cart_update_qty($db, store_user_id(), $sabadId, (int) ($_POST['tedad'] ?? 1));
    }

    $totals = store_cart_totals($db, store_user_id());
    echo json_encode([
        'ok' => $ok,
        'count' => $totals['count'],
        'payable' => $totals['payable'],
    ]);
    exit;
}

if (isset($_GET['product_id'])) {
    header('Content-Type: text/plain; charset=utf-8');
    if (!store_is_logged_in()) {
        echo 'login';
        exit;
    }
    // Legacy absolute setter — still ownership-checked.
    $sabadId = (int) $_GET['product_id'];
    $tedad = (int) ($_GET['tedad'] ?? 1);
    $ok = store_cart_update_qty($db, store_user_id(), $sabadId, $tedad);
    echo $ok ? '1' : '0';
    exit;
}

// Desktop / mobile live search
$searchKey = null;
if (isset($_GET['searchInput'])) {
    $searchKey = (string) $_GET['searchInput'];
} elseif (isset($_GET['searchInputMobile'])) {
    $searchKey = (string) $_GET['searchInputMobile'];
}

if ($searchKey !== null) {
    header('Content-Type: text/html; charset=utf-8');
    $results = store_search_products($db, $searchKey, 6);
    if (!$results) {
        echo '<li class="px-2 py-3 text-sm text-gray-500">محصولی یافت نشد.</li>';
        exit;
    }
    foreach ($results as $row) {
        $href = 'product-details.php?type=' . urlencode((string) $row['type']) . '&id=' . (int) $row['id'];
        echo '<li>
            <a href="' . e($href) . '" class="flex items-center gap-x-2">
                <svg class="size-5"><use href="#search" /></svg>
                ' . e((string) $row['title']) . '
            </a>
            <svg class="size-4"><use href="#arrow-up-right" /></svg>
        </li>';
    }
    exit;
}

// Header mini-cart + account menu
if (isset($_GET['shop-menu'])) {
    header('Content-Type: application/json; charset=utf-8');

    if (!store_is_logged_in()) {
        echo json_encode([
            'login' => 0,
            'val1' => '
                <a href="login.php" class="flex items-center gap-x-1">
                    <svg class="size-5"><use href="#user" /></svg>
                    <p>حساب کاربری</p>
                </a>
                <div class="absolute dark:border-none border border-gray-100 w-52 p-2 bg-white text-gray-900 dark:text-gray-100 flex flex-col gap-y-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-hover:top-12 transition-all delay-100 dark:bg-gray-700 top-20 rounded-lg text-base shadow child:transition-all duration-300 child:py-1.5 child:px-2 z-30 child:rounded-lg child:w-full">
                    <a href="login.php" class="flex items-center gap-x-2 hover:bg-blue-500 hover:text-gray-100">
                        <svg class="h-5 w-5"><use href="#user"></use></svg>
                        ورود به حساب
                    </a>
                    <a href="signin.php" class="flex items-center gap-x-2 hover:bg-blue-500 hover:text-gray-100">
                        <svg class="h-5 w-5"><use href="#arrow-left-end"></use></svg>
                        ایجاد حساب کاربری
                    </a>
                </div>',
            'val2' => '
                <svg class="inline-block dark:hidden size-6"><use href="#moon" /></svg>
                <svg class="hidden dark:inline size-6"><use href="#sun" /></svg>',
            'val3' => '
                <svg class="size-6"><use href="#shopping-bag" /></svg>
                <span class="absolute -top-1 -right-1 flex h-4 w-4">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-600 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 text-xs pt-1 flex-center text-white">0</span>
                </span>',
            'val4' => '
                <div class="grid grid-cols-12 gap-x-2 w-full py-4">
                    <div class="col-span-12 flex flex-col justify-between">
                        <h2 class="font-DanaMedium line-clamp-2">برای استفاده از سبد خرید وارد حساب شوید.</h2>
                    </div>
                </div>',
            'val5' => '
                <div>
                    <p class="text-gray-500 dark:text-gray-300 text-sm">مبلغ قابل پرداخت :</p>
                    <p class="text-lg text-blue-500 dark:text-blue-400 font-DanaDemiBold">0
                        <span class="font-Dana text-sm">تومان</span>
                    </p>
                </div>',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $user = store_current_user();
    $cart = store_cart_totals($db, $user['id']);
    $namefull = e($user['name']);
    $count = (int) $cart['count'];

    $accountButton = '
        <a href="dashboard.php" class="flex items-center gap-x-1">
            <svg class="size-5"><use href="#user" /></svg>
            <p>' . $namefull . '</p>
        </a>
        <div class="absolute dark:border-none border border-gray-100 w-52 p-2 bg-white text-gray-900 dark:text-gray-100 flex flex-col gap-y-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-hover:top-12 transition-all delay-100 dark:bg-gray-700 top-20 rounded-lg text-base shadow child:transition-all duration-300 child:py-1.5 child:px-2 z-30 child:rounded-lg child:w-full">
            <a href="dashboard-orders.php" class="flex items-center gap-x-2 hover:bg-blue-500 hover:text-gray-100">
                <svg class="h-5 w-5"><use href="#user"></use></svg>
                سفارشات من
            </a>
            <a href="dashboard-favorite.php" class="flex items-center gap-x-2 hover:bg-blue-500 hover:text-gray-100">
                <svg class="h-5 w-5"><use href="#heart"></use></svg>
                علاقه‌مندی‌ها
            </a>
            <a href="dashboard-account.php" class="flex items-center gap-x-2 hover:bg-blue-500 hover:text-gray-100">
                <svg class="h-5 w-5"><use href="#cog"></use></svg>
                اطلاعات کاربری
            </a>
            <a href="logout.php" class="flex items-center gap-x-2 hover:bg-red-500 dark:hover:bg-red-500 hover:text-gray-100">
                <svg class="h-5 w-5"><use href="#arrow-left-end"></use></svg>
                خروج از حساب
            </a>
        </div>';

    $sunButton = '
        <svg class="inline-block dark:hidden size-6"><use href="#moon" /></svg>
        <svg class="hidden dark:inline size-6"><use href="#sun" /></svg>';

    $shopButton = '
        <svg class="size-6"><use href="#shopping-bag" /></svg>
        <span class="absolute -top-1 -right-1 flex h-4 w-4">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-600 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 text-xs pt-1 flex-center text-white">' . $count . '</span>
        </span>';

    $prArray = [];
    foreach ($cart['items'] as $item) {
        $choiceLine = $item['choice'] !== ''
            ? '<p class="text-xs text-gray-400 mt-1">گزینه: ' . e($item['choice']) . '</p>'
            : '';
        $prArray[] = '
            <div class="grid grid-cols-12 gap-x-2 w-full py-4 cursor-pointer">
                <div class="col-span-4 w-24 h-20">
                    <img src="./images/products/' . e($item['image']) . '" class="rounded-lg" alt="' . e($item['title']) . '">
                </div>
                <div class="col-span-8 flex flex-col justify-between">
                    <h2 class="font-DanaMedium line-clamp-2">' . e($item['title']) . '</h2>
                    ' . $choiceLine . '
                    <div class="flex items-center justify-between gap-x-2 mt-2">
                        <button type="button" class="w-20 flex items-center justify-between gap-x-1 rounded-lg border border-gray-200 dark:border-white/20 py-1 px-2" data-cart-qty="' . (int) $item['sabad_id'] . '">
                            <svg class="size-4 text-green-600 cursor-pointer" data-cart-inc="' . (int) $item['sabad_id'] . '">
                                <use href="#plus"></use>
                            </svg>
                            <input type="number" min="1" max="20" value="' . (int) $item['tedad'] . '" class="custom-input w-4 mr-2 text-sm" readonly>
                            <svg class="size-4 text-red-500 cursor-pointer" data-cart-dec="' . (int) $item['sabad_id'] . '">
                                <use href="#minus"></use>
                            </svg>
                        </button>
                        <p class="text-lg text-blue-500 dark:text-blue-400 font-DanaMedium">' . number_format($item['unit_price']) . '
                            <span class="font-Dana text-sm">تومان</span>
                        </p>
                    </div>
                </div>
            </div>';
    }

    if (!$prArray) {
        $prArray[] = '
            <div class="grid grid-cols-12 gap-x-2 w-full py-4">
                <div class="col-span-12">
                    <h2 class="font-DanaMedium">سبد خرید شما خالی است.</h2>
                </div>
            </div>';
    }

    $priceResult = '
        <div>
            <p class="text-gray-500 dark:text-gray-300 text-sm">مبلغ قابل پرداخت :</p>
            <p class="text-lg text-blue-500 dark:text-blue-400 font-DanaDemiBold">' . number_format($cart['payable']) . '
                <span class="font-Dana text-sm">تومان</span>
            </p>
        </div>
        <a href="shopping-cart.php"
            class="py-2 px-4 bg-blue-600 flex-center hover:bg-blue-700 transition-all rounded-lg text-gray-200">
            مشاهده سبد خرید
        </a>';

    echo json_encode([
        'login' => 1,
        'val1' => $accountButton,
        'val2' => $sunButton,
        'val3' => $shopButton,
        'val4' => implode('', $prArray),
        'val5' => $priceResult,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

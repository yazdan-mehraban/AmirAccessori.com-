<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

function store_render_product_card(array $row, string $type, array $favoriteIds, string $brandParam): string
{
    $id = (int) $row['id'];
    $isFav = in_array($id, $favoriteIds, true);
    $favClass = $isFav ? ' redheart' : '';
    $favStyle = $isFav ? 'background-color:red' : '';
    $unit = store_product_unit_price((int) $row['price'], (int) $row['discount']);
    $stock = (int) ($row['stock'] ?? 100);
    $outOfStock = $stock < 1;
    $table = store_type_to_table($type);
    $options = product_parse_option_list((string) ($row['list'] ?? ''));
    $needsChoice = $table !== '' && product_requires_option($table) && count($options) > 0;

    if ($outOfStock) {
        $cartControl = '
            <span class="rounded-full p-1.5 app-border inline-flex opacity-40 cursor-not-allowed" title="ناموجود">
                <svg class="size-4"><use href="#shopping-cart"></use></svg>
            </span>';
    } elseif ($needsChoice) {
        $cartControl = '
            <a href="product-details.php?type=' . e($type) . '&id=' . $id . '" class="rounded-full p-1.5 app-border app-hover inline-flex" title="انتخاب گزینه و افزودن به سبد">
                <svg class="size-4"><use href="#shopping-cart"></use></svg>
            </a>';
    } else {
        $cartControl = '
            <button type="button" class="rounded-full p-1.5 app-border app-hover inline-flex"
                data-add-cart data-product-id="' . $id . '" data-type="' . e($type) . '" data-tedad="1" title="افزودن به سبد">
                <svg class="size-4"><use href="#shopping-cart"></use></svg>
            </button>';
    }

    return '
    <div class="product-card group">
        <div class="product-card_header">
            <div class="flex items-center gap-x-2">
                <div class="tooltip">
                    ' . $cartControl . '
                    <div class="tooltiptext">سبد خرید</div>
                </div>
                <div class="tooltip">
                    <button type="button"
                        class="rounded-full p-1.5 app-border app-hover' . $favClass . '"
                        style="' . e($favStyle) . '"
                        data-fav-toggle
                        data-product-id="' . $id . '"
                        data-type="' . e($type) . '"
                        data-favorited="' . ($isFav ? '1' : '0') . '"
                        aria-label="علاقه‌مندی">
                        <svg class="size-4"><use href="#heart"></use></svg>
                    </button>
                    <div class="tooltiptext">علاقه‌مندی</div>
                </div>
            </div>
            <span class="product-card_badge">' . (int) $row['discount'] . ' % تخفیف</span>
        </div>
        <a href="product-details.php?type=' . e($type) . '&id=' . $id . '">
            <img class="product-card_img group-hover:opacity-0 absolute" src="./images/products/' . e((string) $row['image']) . '" alt="' . e((string) $row['title']) . '">
            <img class="product-card_img opacity-0 group-hover:opacity-100" src="./images/products/' . e((string) $row['image2']) . '" alt="' . e((string) $row['title']) . '">
        </a>
        <div class="space-y-2">
            <a href="product-details.php?type=' . e($type) . '&id=' . $id . '" class="product-card_link">' . e((string) $row['title']) . '</a>
            <div class="product-card_price-wrapper">
                <div class="product-card_rate">
                    <span class="flex items-center gap-x-0.5">
                        <svg class="size-4 text-blue-500 mb-0.5"><use href="#rocket"></use></svg>
                        <p class="text-xs">' . ($outOfStock ? 'ناموجود' : 'ارسال امروز') . '</p>
                    </span>
                </div>
                <div class="product-card_price">
                    <del>' . number_format((int) $row['price']) . ' <h6>تومان</h6></del>
                    <p>' . number_format($unit) . '</p>
                    <span>تومان</span>
                </div>
            </div>
        </div>
    </div>';
}

// Full cart page HTML
if (isset($_GET['shop-menu'])) {
    header('Content-Type: text/html; charset=utf-8');

    if (!store_is_logged_in()) {
        echo '
        <div class="w-full flex flex-col gap-y-4 rounded-lg bg-white dark:bg-gray-800 shadow p-6">
            <h2 class="font-DanaMedium text-xl">سبد خرید</h2>
            <p class="text-gray-500">برای مشاهده و مدیریت سبد خرید ابتدا وارد حساب کاربری شوید.</p>
            <a href="login.php" class="w-fit px-4 py-2 bg-blue-600 text-white rounded-lg">ورود به حساب</a>
        </div>';
        exit;
    }

    $userId = store_user_id();

    if (isset($_GET['del'])) {
        $del = (string) $_GET['del'];
        if ($del === 'all') {
            store_cart_clear($db, $userId);
        } else {
            store_cart_remove_item($db, $userId, (int) $del);
        }
        store_redirect('shopping-cart.php');
    }

    $cart = store_cart_totals($db, $userId);
    if ($cart['count'] < 1) {
        echo '
        <div class="w-full flex flex-col items-center gap-y-4 rounded-lg bg-white dark:bg-gray-800 shadow p-8">
            <h2 class="font-DanaMedium text-xl">سبد خرید شما خالی است</h2>
            <p class="text-gray-500">محصولی برای خرید انتخاب نشده است.</p>
            <a href="shop.php?type=' . urlencode('POD SYSTEM') . '" class="px-4 py-2 bg-blue-600 text-white rounded-lg">مشاهده فروشگاه</a>
        </div>';
        exit;
    }

    echo '
    <div class="w-full lg:w-3/4 flex flex-col gap-y-8 rounded-lg bg-white dark:bg-gray-800 shadow p-4">
        <div class="flex items-center justify-between">
            <span class="flex items-center gap-x-2">
                <h2 class="font-DanaMedium text-xl">سبد خرید</h2>
                <p class="text-gray-400">(' . (int) $cart['count'] . ' کالا)</p>
            </span>
            <form method="post" action="shopping-cart.php" class="inline">
                ' . store_csrf_field() . '
                <input type="hidden" name="cart_delete" value="all">
                <button type="submit" class="flex items-center gap-x-1 text-red-600 dark:text-white">
                    <span class="mt-1 font-DanaMedium">حذف همه</span>
                    <svg class="w-5 h-5"><use href="#trash"></use></svg>
                </button>
            </form>
        </div>
        <div id="productItem" class="w-full flex flex-col gap-y-4 child:p-2 lg:child:p-4">';

    foreach ($cart['items'] as $item) {
        $choiceHtml = $item['choice'] !== ''
            ? '<li><p class="mt-1">گزینه: ' . e($item['choice']) . '</p></li>'
            : '';
        $warn = !$item['available']
            ? '<p class="text-sm text-red-500 mt-2">موجودی کافی نیست (موجودی: ' . (int) $item['stock'] . ')</p>'
            : '';
        echo '
        <div class="w-full flex justify-between relative border-b-2 border-gray-200 dark:border-white/20">
            <div class="flex flex-col sm:flex-row items-center gap-6">
                <div class="flex w-fit flex-col">
                    <img src="./images/products/' . e($item['image']) . '" class="w-36" alt="' . e($item['title']) . '">
                    <button type="button" class="flex items-center justify-between gap-x-1 rounded-lg border border-gray-200 dark:border-white/20 py-1 px-2" data-cart-qty="' . (int) $item['sabad_id'] . '">
                        <svg class="w-4 h-4 text-green-600 cursor-pointer" data-cart-inc="' . (int) $item['sabad_id'] . '">
                            <use href="#plus"></use>
                        </svg>
                        <input type="number" min="1" max="20" value="' . (int) $item['tedad'] . '" class="custom-input mr-8 text-lg bg-transparent" readonly>
                        <svg class="w-4 h-4 text-red-500 cursor-pointer" data-cart-dec="' . (int) $item['sabad_id'] . '">
                            <use href="#minus"></use>
                        </svg>
                    </button>
                </div>
                <div class="flex flex-col gap-y-4">
                    <h2 class="font-DanaMedium line-clamp-1">' . e($item['title']) . '</h2>
                    <ul class="space-y-3 child:text-sm text-gray-400 child:flex child:items-center child:gap-x-1.5">
                        ' . $choiceHtml . '
                        <li>
                            <svg class="w-5 h-5"><use href="#truck"></use></svg>
                            <p class="mt-1">ارسال ۱ تا ۶ روز کاری</p>
                        </li>
                    </ul>
                    ' . $warn . '
                    <span class="flex items-center gap-x-1 text-gray-700 dark:text-gray-300 font-DanaMedium mt-4">
                        <p class="font-DanaMedium text-xl">' . number_format($item['line_final']) . '</p>
                        <p class="text-lg">تومان</p>
                    </span>
                </div>
            </div>
            <div class="hidden sm:flex items-end justify-between flex-col">
                <form method="post" action="shopping-cart.php">
                    ' . store_csrf_field() . '
                    <input type="hidden" name="cart_delete" value="' . (int) $item['sabad_id'] . '">
                    <button type="submit" title="حذف">
                        <svg class="w-5 h-5 cursor-pointer"><use href="#x-mark"></use></svg>
                    </button>
                </form>
            </div>
        </div>';
    }

    echo '
        </div>
    </div>
    <div id="productFooter" class="w-full lg:w-1/4 lg:sticky top-5 flex flex-col gap-y-4 rounded-lg bg-white dark:bg-gray-800 shadow p-4">
        <ul class="child:flex child:items-center child:justify-between space-y-8">
            <li>
                <p>قیمت کالاها(' . (int) $cart['count'] . ')</p>
                <p class="flex gap-x-1 text-gray-600 dark:text-gray-300">' . number_format($cart['subtotal']) . ' <span class="hidden xl:flex">تومان</span></p>
            </li>
            <li>
                <p>تخفیف</p>
                <p class="font-DanaMedium text-gray-700 dark:text-gray-200">' . number_format($cart['discount_total']) . ' تومان</p>
            </li>
            <li class="border-t-2 border-dashed border-gray-400 pt-8">
                <p>مبلغ نهایی:</p>
                <p>' . number_format($cart['payable']) . ' تومان</p>
            </li>
        </ul>
        <a href="./checkout.php"
            class="w-full mt-4 flex items-center gap-x-1 justify-center bg-blue-500 text-white hover:bg-blue-600 transition-all rounded-lg shadow py-2">
            تایید و تکمیل سفارش
            <svg class="w-5 h-5"><use href="#shopping-bag"></use></svg>
        </a>
    </div>';
    exit;
}

// Shop product grid filters
if (isset($_GET['type'])) {
    header('Content-Type: text/html; charset=utf-8');
    $type = (string) $_GET['type'];
    $table = store_type_to_table($type);
    if ($table === '') {
        echo '<div class="text-center text-gray-500 py-8" style="grid-column: 1 / -1">دسته‌بندی نامعتبر است.</div>';
        exit;
    }

    $brand = isset($_GET['brand']) ? trim((string) $_GET['brand']) : '';
    if ($brand === 'all' || $brand === 'del' || $brand === '-') {
        $brand = '';
    }
    $sort = isset($_GET['sort']) ? (string) $_GET['sort'] : 'newest';
    $minPrice = isset($_GET['min']) ? (int) $_GET['min'] : null;
    $maxPrice = isset($_GET['max']) ? (int) $_GET['max'] : null;
    $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

    $favoriteIds = [];
    if (store_is_logged_in()) {
        $uid = (string) store_user_id();
        $fst = mysqli_prepare($db, 'SELECT product_id FROM favorite WHERE user_id = ? AND miz = ?');
        mysqli_stmt_bind_param($fst, 'ss', $uid, $table);
        mysqli_stmt_execute($fst);
        $fres = mysqli_stmt_get_result($fst);
        while ($f = mysqli_fetch_assoc($fres)) {
            $favoriteIds[] = (int) $f['product_id'];
        }
        mysqli_stmt_close($fst);
    }

    $result = store_list_products($db, $table, $brand !== '' ? $brand : null, $sort, $minPrice, $maxPrice, $page, 24);
    if (!$result['items']) {
        // grid-column spans the full track — project CSS has no Tailwind col-span-full utility.
        echo '<div class="text-center text-gray-500 py-10" style="grid-column: 1 / -1">
            <p class="font-DanaMedium text-lg">محصولی با این فیلترها یافت نشد.</p>
            <p class="text-sm mt-2">فیلترها را تغییر دهید یا همه برندها را انتخاب کنید.</p>
        </div>';
        exit;
    }

    echo '<div class="text-sm text-gray-500 mb-2" style="grid-column: 1 / -1">' . (int) $result['total'] . ' کالا</div>';
    foreach ($result['items'] as $row) {
        echo store_render_product_card($row, $type, $favoriteIds, $brand);
    }
    exit;
}

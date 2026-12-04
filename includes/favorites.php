<?php
declare(strict_types=1);

/**
 * Toggle a product in the user's favorites table.
 * Uses existing `favorite` schema (user_id / product_id / miz as strings).
 *
 * @return array{ok:bool,error:?string,favorited:bool,message:string}
 */
function store_favorite_toggle(mysqli $db, int $userId, int $productId, string $type): array
{
    if ($userId < 1) {
        return [
            'ok' => false,
            'error' => 'login',
            'favorited' => false,
            'message' => 'برای افزودن به علاقه‌مندی‌ها ابتدا وارد شوید.',
        ];
    }

    $table = store_type_to_table($type);
    if ($table === '' || $productId < 1) {
        return [
            'ok' => false,
            'error' => 'invalid',
            'favorited' => false,
            'message' => 'محصول نامعتبر است.',
        ];
    }

    $product = store_get_product($db, $table, $productId, true);
    if (!$product) {
        return [
            'ok' => false,
            'error' => 'not_found',
            'favorited' => false,
            'message' => 'محصول یافت نشد.',
        ];
    }

    $uid = (string) $userId;
    $check = mysqli_prepare($db, 'SELECT fav_id FROM favorite WHERE product_id = ? AND user_id = ? AND miz = ? LIMIT 1');
    mysqli_stmt_bind_param($check, 'iss', $productId, $uid, $table);
    mysqli_stmt_execute($check);
    $checkRes = mysqli_stmt_get_result($check);
    $existing = mysqli_fetch_assoc($checkRes);
    mysqli_stmt_close($check);

    if ($existing) {
        $del = mysqli_prepare($db, 'DELETE FROM favorite WHERE product_id = ? AND user_id = ? AND miz = ?');
        mysqli_stmt_bind_param($del, 'iss', $productId, $uid, $table);
        $ok = mysqli_stmt_execute($del);
        mysqli_stmt_close($del);
        if (!$ok) {
            return [
                'ok' => false,
                'error' => 'db',
                'favorited' => true,
                'message' => 'حذف از علاقه‌مندی‌ها ناموفق بود.',
            ];
        }
        return [
            'ok' => true,
            'error' => null,
            'favorited' => false,
            'message' => 'محصول از علاقه‌مندی‌ها حذف شد.',
        ];
    }

    $ins = mysqli_prepare($db, 'INSERT INTO favorite (user_id, product_id, miz) VALUES (?, ?, ?)');
    mysqli_stmt_bind_param($ins, 'sis', $uid, $productId, $table);
    $ok = mysqli_stmt_execute($ins);
    mysqli_stmt_close($ins);
    if (!$ok) {
        return [
            'ok' => false,
            'error' => 'db',
            'favorited' => false,
            'message' => 'افزودن به علاقه‌مندی‌ها ناموفق بود.',
        ];
    }

    return [
        'ok' => true,
        'error' => null,
        'favorited' => true,
        'message' => 'محصول به علاقه‌مندی‌ها اضافه شد.',
    ];
}

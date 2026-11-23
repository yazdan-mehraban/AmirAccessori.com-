<?php
declare(strict_types=1);

/**
 * رجیستری دسته‌بندی محصولات — نام جداول دیتابیس بدون تغییر می‌ماند.
 */
function admin_product_categories(): array
{
    return [
        'pods_products' => [
            'key' => 'pods_products',
            'label' => 'پاد سیستم',
            'has_list' => true,
            'list_label' => 'گزینه‌های رنگ',
            'list_hint' => 'رنگ‌ها را با کاما جدا کنید؛ مثال: مشکی,سفید,سبز',
            'slot1_label' => 'وات / قدرت',
            'slot2_label' => 'ظرفیت مخزن',
        ],
        'podmod_products' => [
            'key' => 'podmod_products',
            'label' => 'پاد ماد',
            'has_list' => false,
            'list_label' => '',
            'list_hint' => '',
            'slot1_label' => 'وات / قدرت',
            'slot2_label' => 'ظرفیت مخزن',
        ],
        'vape_products' => [
            'key' => 'vape_products',
            'label' => 'ویپ',
            'has_list' => false,
            'list_label' => '',
            'list_hint' => '',
            'slot1_label' => 'وات / قدرت',
            'slot2_label' => 'ظرفیت مخزن',
        ],
        'iqos_products' => [
            'key' => 'iqos_products',
            'label' => 'آیکاس',
            'has_list' => true,
            'list_label' => 'گزینه‌های رنگ',
            'list_hint' => 'رنگ‌ها را با کاما جدا کنید',
            'slot1_label' => 'مشخصه ۱',
            'slot2_label' => 'مشخصه ۲',
        ],
        'juice_products' => [
            'key' => 'juice_products',
            'label' => 'جویس',
            'has_list' => false,
            'list_label' => '',
            'list_hint' => '',
            'slot1_label' => 'حجم / نیکوتین',
            'slot2_label' => 'توضیح طعم',
        ],
        'salt_products' => [
            'key' => 'salt_products',
            'label' => 'نیکوتین سالت',
            'has_list' => true,
            'list_label' => 'سطح نیکوتین',
            'list_hint' => 'مقادیر را با کاما جدا کنید؛ مثال: ۲۰,۳۰,۵۰',
            'slot1_label' => 'حجم',
            'slot2_label' => 'طعم / توضیحات',
        ],
        'coil_products' => [
            'key' => 'coil_products',
            'label' => 'کویل و کارتریج',
            'has_list' => true,
            'list_label' => 'گزینه‌های اهم',
            'list_hint' => 'مقادیر را با کاما جدا کنید؛ مثال: ۰.۶,۰.۸',
            'slot1_label' => 'سازگاری',
            'slot2_label' => 'توضیحات',
        ],
        'podekbar_products' => [
            'key' => 'podekbar_products',
            'label' => 'پاد یکبار مصرف',
            'has_list' => false,
            'list_label' => '',
            'list_hint' => '',
            'slot1_label' => 'تعداد پاف',
            'slot2_label' => 'نیکوتین / توضیحات',
        ],
    ];
}

function admin_category(string $table): ?array
{
    $all = admin_product_categories();
    return $all[$table] ?? null;
}

function admin_is_valid_product_table(string $table): bool
{
    return admin_category($table) !== null;
}

function admin_category_label(string $table): string
{
    $cat = admin_category($table);
    return $cat ? $cat['label'] : $table;
}

<?php
declare(strict_types=1);

/**
 * Storefront category registry — table names must stay in sync with admin.
 */
function store_product_categories(): array
{
    return [
        'pods_products' => [
            'key' => 'pods_products',
            'type' => 'POD SYSTEM',
            'label' => 'پاد سیستم',
            'has_list' => true,
        ],
        'podmod_products' => [
            'key' => 'podmod_products',
            'type' => 'POD MOD',
            'label' => 'پاد ماد',
            'has_list' => false,
        ],
        'vape_products' => [
            'key' => 'vape_products',
            'type' => 'VAPE',
            'label' => 'ویپ',
            'has_list' => false,
        ],
        'iqos_products' => [
            'key' => 'iqos_products',
            'type' => 'IQOS',
            'label' => 'آیکاس',
            'has_list' => true,
        ],
        'juice_products' => [
            'key' => 'juice_products',
            'type' => 'juice',
            'label' => 'جویس',
            'has_list' => false,
        ],
        'salt_products' => [
            'key' => 'salt_products',
            'type' => 'NIC SALT',
            'label' => 'نیکوتین سالت',
            'has_list' => true,
        ],
        'coil_products' => [
            'key' => 'coil_products',
            'type' => 'COIL',
            'label' => 'کویل و کارتریج',
            'has_list' => true,
        ],
        'podekbar_products' => [
            'key' => 'podekbar_products',
            'type' => 'podyekbar',
            'label' => 'پاد یکبار مصرف',
            'has_list' => false,
        ],
    ];
}

function store_category(string $table): ?array
{
    $all = store_product_categories();
    return $all[$table] ?? null;
}

function store_is_valid_product_table(string $table): bool
{
    return store_category($table) !== null;
}

function store_type_to_table(string $type): string
{
    foreach (store_product_categories() as $table => $meta) {
        if (strcasecmp($meta['type'], $type) === 0) {
            return $table;
        }
    }
    // Legacy aliases
    $aliases = [
        'POD SYSTEM' => 'pods_products',
        'POD MOD' => 'podmod_products',
        'VAPE' => 'vape_products',
        'IQOS' => 'iqos_products',
        'juice' => 'juice_products',
        'COIL' => 'coil_products',
        'podyekbar' => 'podekbar_products',
        'NIC SALT' => 'salt_products',
    ];
    return $aliases[$type] ?? '';
}

function store_table_to_type(string $table): string
{
    $cat = store_category($table);
    return $cat ? $cat['type'] : '';
}

function store_category_label(string $table): string
{
    $cat = store_category($table);
    return $cat ? $cat['label'] : $table;
}

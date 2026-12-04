<?php
/**
 * Shared helpers for product option/variant selection.
 * Options live in each product's `list` column (comma-separated).
 * Selected values are stored in sabad.choice / sell.choice.
 */

function product_option_tables() {
    return [
        'pods_products' => 'color',
        'iqos_products' => 'color',
        'salt_products' => 'nicotine',
        'coil_products' => 'resistance',
    ];
}

function product_requires_option($table) {
    $map = product_option_tables();
    return isset($map[$table]);
}

function product_option_kind($table) {
    $map = product_option_tables();
    return isset($map[$table]) ? $map[$table] : null;
}

function product_parse_option_list($raw) {
    if ($raw === null || $raw === '') {
        return [];
    }
    $parts = preg_split('/\s*,\s*/', trim($raw));
    $options = [];
    foreach ($parts as $part) {
        $part = trim($part);
        if ($part === '') {
            continue;
        }
        $options[] = $part;
    }
    return array_values(array_unique($options));
}

function product_option_labels() {
    return [
        'color' => [
            'title_prefix' => 'رنگ',
            'placeholder' => 'رنگ را انتخاب کنید',
            'required_message' => 'لطفاً رنگ محصول را انتخاب کنید',
        ],
        'nicotine' => [
            'title_prefix' => 'نیکوتین',
            'placeholder' => 'غلظت نیکوتین را انتخاب کنید',
            'required_message' => 'لطفاً غلظت نیکوتین را انتخاب کنید',
        ],
        'resistance' => [
            'title_prefix' => 'مقاومت',
            'placeholder' => 'مقاومت کویل را انتخاب کنید',
            'required_message' => 'لطفاً مقاومت (اهم) را انتخاب کنید',
        ],
    ];
}

function product_color_meta($value) {
    $key = product_normalize_option_key($value);
    $map = [
        'black' => ['label' => 'مشکی', 'css' => 'bg-black', 'style' => ''],
        'meshki' => ['label' => 'مشکی', 'css' => 'bg-black', 'style' => ''],
        'مشکی' => ['label' => 'مشکی', 'css' => 'bg-black', 'style' => ''],
        'white' => ['label' => 'سفید', 'css' => 'bg-white app-border', 'style' => ''],
        'sefid' => ['label' => 'سفید', 'css' => 'bg-white app-border', 'style' => ''],
        'سفید' => ['label' => 'سفید', 'css' => 'bg-white app-border', 'style' => ''],
        'green' => ['label' => 'سبز', 'css' => 'bg-green-400', 'style' => ''],
        'sabz' => ['label' => 'سبز', 'css' => 'bg-green-400', 'style' => ''],
        'سبز' => ['label' => 'سبز', 'css' => 'bg-green-400', 'style' => ''],
        'blue' => ['label' => 'آبی', 'css' => 'bg-blue-500', 'style' => ''],
        'abi' => ['label' => 'آبی', 'css' => 'bg-blue-500', 'style' => ''],
        'آبی' => ['label' => 'آبی', 'css' => 'bg-blue-500', 'style' => ''],
        'red' => ['label' => 'قرمز', 'css' => 'bg-red-500', 'style' => ''],
        'ghermez' => ['label' => 'قرمز', 'css' => 'bg-red-500', 'style' => ''],
        'قرمز' => ['label' => 'قرمز', 'css' => 'bg-red-500', 'style' => ''],
        'pink' => ['label' => 'صورتی', 'css' => 'bg-pink-500', 'style' => 'background-color: pink;'],
        'صورتی' => ['label' => 'صورتی', 'css' => 'bg-pink-500', 'style' => 'background-color: pink;'],
        'purple' => ['label' => 'بنفش', 'css' => 'bg-purple-500', 'style' => 'background-color: rgb(162, 0, 255);'],
        'بنفش' => ['label' => 'بنفش', 'css' => 'bg-purple-500', 'style' => 'background-color: rgb(162, 0, 255);'],
        'yellow' => ['label' => 'زرد', 'css' => 'bg-yellow-500', 'style' => 'background-color: rgb(255, 230, 0);'],
        'زرد' => ['label' => 'زرد', 'css' => 'bg-yellow-500', 'style' => 'background-color: rgb(255, 230, 0);'],
        'gold' => ['label' => 'طلایی', 'css' => 'bg-gold-500', 'style' => 'background-color: rgb(193, 161, 35);'],
        'طلایی' => ['label' => 'طلایی', 'css' => 'bg-gold-500', 'style' => 'background-color: rgb(193, 161, 35);'],
        'brown' => ['label' => 'قهوه‌ای', 'css' => 'bg-brown-500', 'style' => 'background-color: rgb(54, 23, 7);'],
        'قهوه ای' => ['label' => 'قهوه‌ای', 'css' => 'bg-brown-500', 'style' => 'background-color: rgb(54, 23, 7);'],
        'قهوه‌ای' => ['label' => 'قهوه‌ای', 'css' => 'bg-brown-500', 'style' => 'background-color: rgb(54, 23, 7);'],
        'silver' => ['label' => 'نقره‌ای', 'css' => 'bg-silver-500', 'style' => 'background-color: rgb(106, 99, 119);'],
        'نقره ای' => ['label' => 'نقره‌ای', 'css' => 'bg-silver-500', 'style' => 'background-color: rgb(106, 99, 119);'],
        'نقره‌ای' => ['label' => 'نقره‌ای', 'css' => 'bg-silver-500', 'style' => 'background-color: rgb(106, 99, 119);'],
        'bronze' => ['label' => 'برنز', 'css' => 'bg-bronze-500', 'style' => 'background-color: rgb(80, 36, 36);'],
        'برنز' => ['label' => 'برنز', 'css' => 'bg-bronze-500', 'style' => 'background-color: rgb(80, 36, 36);'],
        'wine' => ['label' => 'شرابی', 'css' => 'bg-wine-500', 'style' => 'background-color: rgb(229, 19, 85);'],
        'شرابی' => ['label' => 'شرابی', 'css' => 'bg-wine-500', 'style' => 'background-color: rgb(229, 19, 85);'],
        'orange' => ['label' => 'نارنجی', 'css' => 'bg-orange-500', 'style' => 'background-color: rgb(249, 115, 22);'],
        'نارنجی' => ['label' => 'نارنجی', 'css' => 'bg-orange-500', 'style' => 'background-color: rgb(249, 115, 22);'],
        'gray' => ['label' => 'خاکستری', 'css' => 'bg-gray-500', 'style' => ''],
        'grey' => ['label' => 'خاکستری', 'css' => 'bg-gray-500', 'style' => ''],
        'خاکستری' => ['label' => 'خاکستری', 'css' => 'bg-gray-500', 'style' => ''],
        'cyan' => ['label' => 'فیروزه‌ای', 'css' => 'bg-cyan-400', 'style' => ''],
        'فیروزه ای' => ['label' => 'فیروزه‌ای', 'css' => 'bg-cyan-400', 'style' => ''],
        'فیروزه‌ای' => ['label' => 'فیروزه‌ای', 'css' => 'bg-cyan-400', 'style' => ''],
    ];

    if (isset($map[$key])) {
        return $map[$key];
    }
    if (isset($map[$value])) {
        return $map[$value];
    }

    return [
        'label' => $value,
        'css' => '',
        'style' => 'background-color: #9ca3af;',
    ];
}

function product_normalize_option_key($value) {
    $value = trim(mb_strtolower((string) $value, 'UTF-8'));
    $value = str_replace(['Ω', 'ω', 'ohm'], '', $value);
    $value = preg_replace('/\s+/', ' ', $value);
    return trim((string) $value);
}

function product_format_option_label($kind, $value) {
    if ($kind === 'color') {
        $meta = product_color_meta($value);
        return $meta['label'];
    }
    if ($kind === 'nicotine') {
        $clean = trim($value);
        if (preg_match('/mg/i', $clean)) {
            return $clean;
        }
        if (preg_match('/^\d+(\.\d+)?$/', $clean)) {
            return $clean . ' mg';
        }
        return $clean;
    }
    if ($kind === 'resistance') {
        $clean = trim($value);
        if (preg_match('/[Ωω]|ohm/i', $clean)) {
            return $clean;
        }
        if (preg_match('/^\d+(\.\d+)?$/', $clean)) {
            return $clean . 'Ω';
        }
        return $clean;
    }
    return $value;
}

function product_option_matches($submitted, $allowedList) {
    $submittedNorm = product_normalize_option_key($submitted);
    foreach ($allowedList as $allowed) {
        if (product_normalize_option_key($allowed) === $submittedNorm) {
            return $allowed;
        }
    }
    return null;
}

function product_validate_choice($db, $table, $productId, $choice) {
    $allowedTables = array_keys(product_option_tables());
    if (!in_array($table, $allowedTables, true)) {
        return ['ok' => true, 'choice' => '', 'error' => null];
    }

    $productId = intval($productId);
    $activeDel = "(del = 0 OR del = '0')";
    $stmt = mysqli_prepare($db, "SELECT `list` FROM `$table` WHERE id = ? AND {$activeDel} LIMIT 1");
    if (!$stmt) {
        return ['ok' => false, 'choice' => '', 'error' => 'خطای سرور در اعتبارسنجی محصول'];
    }
    mysqli_stmt_bind_param($stmt, 'i', $productId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$row) {
        return ['ok' => false, 'choice' => '', 'error' => 'محصول یافت نشد'];
    }

    $options = product_parse_option_list($row['list']);
    if (count($options) === 0) {
        // Product belongs to an option-capable table but has no configured choices.
        return ['ok' => true, 'choice' => '', 'error' => null];
    }

    $choice = is_string($choice) ? trim($choice) : '';
    if ($choice === '') {
        $kind = product_option_kind($table);
        $labels = product_option_labels();
        $msg = isset($labels[$kind]) ? $labels[$kind]['required_message'] : 'لطفاً گزینه محصول را انتخاب کنید';
        return ['ok' => false, 'choice' => '', 'error' => $msg];
    }

    $matched = product_option_matches($choice, $options);
    if ($matched === null) {
        return ['ok' => false, 'choice' => '', 'error' => 'گزینه انتخاب‌شده برای این محصول معتبر نیست'];
    }

    return ['ok' => true, 'choice' => $matched, 'error' => null];
}

function product_render_option_ui($table, $listRaw) {
    $kind = product_option_kind($table);
    if ($kind === null) {
        return '';
    }

    $options = product_parse_option_list($listRaw);
    $labels = product_option_labels();
    $meta = $labels[$kind];
    $requiredAttr = '1';

    if (count($options) === 0) {
        // Backend already allows empty choice when no options exist — do not block Add to Cart in JS.
        return '
        <div class="flex flex-col gap-y-3 product-option-wrap" data-option-kind="'.$kind.'" data-option-required="0">
            <h1 class="font-DanaDemiBold text-lg dark:text-gray-200 option-title">'.$meta['title_prefix'].'</h1>
            <p class="text-sm text-amber-600">گزینه مشخصی برای این محصول ثبت نشده؛ می‌توانید مستقیم به سبد اضافه کنید.</p>
            <p id="option-error" class="hidden text-sm text-red-500"></p>
            <input type="hidden" name="choice" id="selectedChoice" value="">
        </div>
        ';
    }

    $html = '
        <div class="flex flex-col gap-y-4 product-option-wrap" data-option-kind="'.$kind.'" data-option-required="'.$requiredAttr.'" data-required-message="'.htmlspecialchars($meta['required_message'], ENT_QUOTES, 'UTF-8').'">
            <h1 class="font-DanaDemiBold text-lg dark:text-gray-200 option-title">'.$meta['title_prefix'].' : <span class="option-selected-label text-gray-500">'.$meta['placeholder'].'</span></h1>
    ';

    if ($kind === 'color') {
        $html .= '<div class="flex flex-wrap items-center gap-3 child:rounded-full child:size-9 child:p-1">';
        foreach ($options as $opt) {
            $color = product_color_meta($opt);
            $label = htmlspecialchars($color['label'], ENT_QUOTES, 'UTF-8');
            $value = htmlspecialchars($opt, ENT_QUOTES, 'UTF-8');
            $css = $color['css'];
            $style = $color['style'] !== '' ? ' style="'.$color['style'].'"' : '';
            $html .= '
              <button type="button" class="option-select-btn color-select-btn ring-1 ring-gray-400 transition-all duration-300 ease-in-out" data-option-value="'.$value.'" data-option-label="'.$label.'" title="'.$label.'" aria-label="'.$label.'">
                <span class="'.$css.' w-full h-full rounded-full flex"'.$style.'></span>
              </button>';
        }
        $html .= '</div>';
    } else {
        $html .= '<div class="flex flex-wrap items-center gap-2">';
        foreach ($options as $opt) {
            $label = htmlspecialchars(product_format_option_label($kind, $opt), ENT_QUOTES, 'UTF-8');
            $value = htmlspecialchars($opt, ENT_QUOTES, 'UTF-8');
            $html .= '
              <button type="button" class="option-select-btn px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-DanaMedium text-gray-700 dark:text-gray-200 hover:border-blue-400 transition-all duration-200" data-option-value="'.$value.'" data-option-label="'.$label.'">
                '.$label.'
              </button>';
        }
        $html .= '</div>';
    }

    $html .= '
            <p id="option-error" class="hidden text-sm text-red-500"></p>
            <input type="hidden" name="choice" id="selectedChoice" value="">
        </div>
    ';

    return $html;
}

<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

/**
 * Collect real catalog items for the homepage showcase (no hardcoded demos).
 *
 * @return list<array>
 */
function home_featured_products(mysqli $db, int $limit = 8): array
{
    $types = ['POD SYSTEM', 'VAPE', 'NIC SALT', 'juice', 'IQOS', 'podyekbar', 'POD MOD', 'COIL'];
    $items = [];
    $seen = [];

    foreach ($types as $type) {
        $table = store_type_to_table($type);
        if ($table === '') {
            continue;
        }
        $result = store_list_products($db, $table, null, 'newest', null, null, 1, 3);
        foreach ($result['items'] as $row) {
            $key = $table . ':' . (int) $row['id'];
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $row['home_type'] = $type;
            $items[] = $row;
            if (count($items) >= $limit) {
                return $items;
            }
        }
    }

    return $items;
}

$featuredProducts = home_featured_products($db, 8);

$homeCategories = [
    [
        'type' => 'POD SYSTEM',
        'label' => 'پاد سیستم',
        'image' => 'images/home/home-cat-pod.jpg',
    ],
    [
        'type' => 'VAPE',
        'label' => 'ویپ',
        'image' => 'images/home/home-cat-vape.jpg',
    ],
    [
        'type' => 'IQOS',
        'label' => 'آیکاس',
        'image' => 'images/home/home-cat-iqos.jpg',
    ],
    [
        'type' => 'juice',
        'label' => 'جویس',
        'image' => 'images/home/home-cat-juice.jpg',
    ],
    [
        'type' => 'NIC SALT',
        'label' => 'نیکوتین سالت',
        'image' => 'images/home/home-cat-salt.jpg',
    ],
    [
        'type' => 'podyekbar',
        'label' => 'پاد یکبار مصرف',
        'image' => 'images/home/home-cat-disposable.jpg',
    ],
];
?>
<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>امیر اکسسوری | فروشگاه تخصصی پاد و ویپ</title>
    <meta name="description" content="امیر اکسسوری — فروشگاه تخصصی پاد سیستم، ویپ، سالت و لوازم جانبی با تمرکز روی کیفیت و تجربه خرید مدرن.">
    <link rel="stylesheet" href="./styles/app.css">
    <link rel="stylesheet" href="./styles/site.css">
    <link rel="stylesheet" href="./styles/home.css">
    <link rel="stylesheet" href="./swiper/swiper.css">
    <link rel="preload" as="image" href="./images/home/home-hero.jpg">
    <script type="text/javascript">
        if (
            localStorage.theme === "dark" ||
            (!("theme" in localStorage) &&
                window.matchMedia("(prefers-color-scheme: dark)").matches)
        ) {
            document.documentElement.classList.add("dark");
        } else {
            document.documentElement.classList.remove("dark");
        }
    </script>
</head>

<body class="home-page">
    <?php include('icons.php'); ?>
    <?php include('header.php'); ?>
    <?php include('mobile.php'); ?>
    </header>

    <main>
        <!-- HERO -->
        <section class="home-hero" aria-label="معرفی امیر اکسسوری">
            <div class="home-hero__media">
                <img src="./images/home/home-hero.jpg" alt="" width="1920" height="1080" decoding="async" fetchpriority="high">
            </div>
            <div class="home-hero__shade" aria-hidden="true"></div>
            <div class="home-hero__content">
                <p class="home-hero__brand"><em>امیر</em> اکسسوری</p>
                <h1 class="home-hero__title">تجربه‌ای دقیق و مدرن از دنیای پاد و ویپ</h1>
                <p class="home-hero__lead">
                    انتخاب محصولات اصل، نمایش شفاف قیمت و مسیری ساده تا سبد خرید — برای کسانی که کیفیت را جدی می‌گیرند.
                </p>
                <div class="home-hero__actions">
                    <a class="home-btn home-btn--primary" href="shop.php?type=<?= urlencode('POD SYSTEM') ?>">
                        ورود به فروشگاه
                        <svg><use href="#arrow"></use></svg>
                    </a>
                    <a class="home-btn home-btn--ghost" href="shop.php?type=VAPE">
                        مشاهده ویپ‌ها
                        <svg><use href="#shopping-bag"></use></svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- CATEGORIES -->
        <section class="home-section">
            <div class="home-shell">
                <div class="home-section__head home-reveal">
                    <div>
                        <p class="home-kicker">دسته‌بندی‌ها</p>
                        <h2 class="home-section__title">مسیر سریع به محصولات</h2>
                        <p class="home-section__sub">همان دسته‌بندی‌های فروشگاه، با ارائه بصری تازه</p>
                    </div>
                    <a class="home-link-more" href="shop.php?type=<?= urlencode('POD SYSTEM') ?>">
                        همه محصولات
                        <svg><use href="#arrow"></use></svg>
                    </a>
                </div>
                <div class="home-cats">
                    <?php foreach ($homeCategories as $cat): ?>
                        <a class="home-cat home-reveal"
                           href="shop.php?type=<?= urlencode($cat['type']) ?>">
                            <img src="./<?= e($cat['image']) ?>"
                                 alt="<?= e($cat['label']) ?>"
                                 width="640" height="860" loading="lazy" decoding="async">
                            <span class="home-cat__label"><?= e($cat['label']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- FEATURED PRODUCTS -->
        <section class="home-section" style="padding-top: 0;">
            <div class="home-shell">
                <div class="home-section__head home-reveal">
                    <div>
                        <p class="home-kicker">منتخب فروشگاه</p>
                        <h2 class="home-section__title">محصولات واقعی از موجودی فعلی</h2>
                        <p class="home-section__sub">قیمت و تصویر مستقیماً از کاتالوگ فروشگاه خوانده می‌شود</p>
                    </div>
                    <a class="home-link-more" href="shop.php?type=<?= urlencode('POD SYSTEM') ?>">
                        مشاهده فروشگاه
                        <svg><use href="#arrow"></use></svg>
                    </a>
                </div>

                <div class="home-products">
                    <?php if (!$featuredProducts): ?>
                        <div class="home-empty">فعلاً محصول فعالی برای نمایش وجود ندارد.</div>
                    <?php else: ?>
                        <?php foreach ($featuredProducts as $product): ?>
                            <?php
                            $pid = (int) $product['id'];
                            $ptype = (string) ($product['home_type'] ?? $product['type'] ?? 'POD SYSTEM');
                            $href = 'product-details.php?type=' . urlencode($ptype) . '&id=' . $pid;
                            $listPrice = (int) $product['price'];
                            $discount = (int) ($product['discount'] ?? 0);
                            $unit = store_product_unit_price($listPrice, $discount);
                            $img = (string) ($product['image'] ?? '');
                            $brand = trim((string) ($product['brand'] ?? ''));
                            ?>
                            <a class="home-product home-reveal" href="<?= e($href) ?>">
                                <div class="home-product__media">
                                    <img src="./images/products/<?= e($img) ?>"
                                         alt="<?= e((string) $product['title']) ?>"
                                         width="400" height="400" loading="lazy" decoding="async">
                                </div>
                                <div class="home-product__body">
                                    <?php if ($brand !== ''): ?>
                                        <span class="home-product__brand"><?= e($brand) ?></span>
                                    <?php endif; ?>
                                    <h3 class="home-product__title"><?= e((string) $product['title']) ?></h3>
                                    <div class="home-product__price">
                                        <strong><?= number_format($unit) ?></strong>
                                        <span>تومان</span>
                                        <?php if ($discount > 0 && $unit < $listPrice): ?>
                                            <del><?= number_format($listPrice) ?></del>
                                        <?php endif; ?>
                                    </div>
                                    <span class="home-product__cta">
                                        مشاهده محصول
                                        <svg><use href="#arrow"></use></svg>
                                    </span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- EDITORIAL (no invented discounts/prices) -->
        <section class="home-section" style="padding-top: 0;">
            <div class="home-shell">
                <article class="home-editorial home-reveal">
                    <div class="home-editorial__media">
                        <img src="./images/home/home-editorial.jpg" alt="" width="1600" height="900" loading="lazy" decoding="async">
                    </div>
                    <div class="home-editorial__shade" aria-hidden="true"></div>
                    <div class="home-editorial__content">
                        <p class="home-kicker">امیر اکسسوری</p>
                        <h2>خریدی شفاف، انتخابی مطمئن</h2>
                        <p>
                            از پاد سیستم تا سالت و لوازم جانبی — تمرکز ما روی ارائه منظم محصولات، مسیر خرید ساده و پشتیبانی واقعی است.
                            بدون شعارهای ساختگی؛ فقط تجربه فروشگاهی که کار می‌کند.
                        </p>
                        <a class="home-btn home-btn--primary" href="contact-us.php">
                            ارتباط با فروشگاه
                            <svg><use href="#arrow"></use></svg>
                        </a>
                    </div>
                </article>
            </div>
        </section>

        <!-- TRUST -->
        <section class="home-section" style="padding-top: 0;">
            <div class="home-shell">
                <div class="home-trust">
                    <div class="home-trust__item home-reveal">
                        <span class="home-trust__icon" aria-hidden="true">
                            <svg><use href="#rocket"></use></svg>
                        </span>
                        <div>
                            <h3>ارسال منظم سفارش‌ها</h3>
                            <p>پیگیری وضعیت سفارش از داشبورد کاربری</p>
                        </div>
                    </div>
                    <div class="home-trust__item home-reveal">
                        <span class="home-trust__icon" aria-hidden="true">
                            <svg><use href="#check-badge"></use></svg>
                        </span>
                        <div>
                            <h3>تأکید روی اصالت کالا</h3>
                            <p>محصولات از کاتالوگ واقعی فروشگاه نمایش داده می‌شوند</p>
                        </div>
                    </div>
                    <div class="home-trust__item home-reveal">
                        <span class="home-trust__icon" aria-hidden="true">
                            <svg><use href="#arrows-up-down"></use></svg>
                        </span>
                        <div>
                            <h3>بازگشت مطابق سیاست فروشگاه</h3>
                            <p>هماهنگی پشتیبانی برای موارد مشمول شرایط</p>
                        </div>
                    </div>
                    <div class="home-trust__item home-reveal">
                        <span class="home-trust__icon" aria-hidden="true">
                            <svg><use href="#phone"></use></svg>
                        </span>
                        <div>
                            <h3>پشتیبانی فروشگاهی</h3>
                            <p>از صفحه تماس با ما در دسترس است</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include('footer.php'); ?>

    <div class="overlay"></div>
    <div class="search-overlay"></div>

    <script src="./scripts/app.js"></script>
    <script src="./scripts/home.js"></script>
</body>

</html>

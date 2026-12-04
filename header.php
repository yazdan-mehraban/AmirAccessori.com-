<?php
require_once __DIR__ . '/includes/bootstrap.php';
$ok = false;
if (!isset($total_final) || !isset($total_price) || !isset($total_takhfif)) {
    $total_final = 0;
    $total_price = 0;
    $total_takhfif = 0;
    if (store_is_logged_in()) {
        $headerCart = store_cart_totals($db, store_user_id());
        $total_price = (int) $headerCart['subtotal'];
        $total_takhfif = (int) $headerCart['discount_total'];
        $total_final = (int) $headerCart['payable'];
    }
}
?>
<script>
window.STORE_CSRF = <?= json_encode(store_csrf_token(), JSON_UNESCAPED_UNICODE) ?>;
window.storeCartBusy = false;
window.storeFavBusy = false;

function storeRefreshCartUi() {
    if (typeof shopMain === 'function') {
        try { shopMain(); } catch (e) {}
    }
    if (typeof shopCardServer === 'function') {
        try { shopCardServer(); } catch (e) {}
    }
}

function storeNotify(message, icon) {
    if (typeof showAlert === 'function') {
        showAlert(icon === 'error' ? 'خطا' : (icon === 'warning' ? 'توجه' : 'موفق'), message, icon || 'success');
        return;
    }
    if (typeof Swal !== 'undefined') {
        Swal.fire({ icon: icon || 'success', title: message, confirmButtonText: 'باشه' });
        return;
    }
    alert(message);
}

function storeAdjustCart(sabadId, action, onDone) {
    if (window.storeCartBusy) return;
    window.storeCartBusy = true;
    var body = new URLSearchParams();
    body.set('cart_action', action);
    body.set('sabad_id', String(sabadId));
    body.set('csrf_token', window.STORE_CSRF || '');
    fetch('ajax.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'},
        body: body.toString(),
        credentials: 'same-origin'
    }).then(function (r) { return r.json(); }).then(function (data) {
        window.storeCartBusy = false;
        if (typeof onDone === 'function') onDone(data);
        storeRefreshCartUi();
    }).catch(function () {
        window.storeCartBusy = false;
    });
}

function storeAddToCart(opts, onDone) {
    opts = opts || {};
    if (window.storeCartBusy) return;
    window.storeCartBusy = true;
    var body = new URLSearchParams();
    body.set('cart_add', '1');
    body.set('product_id', String(opts.productId || ''));
    body.set('type', String(opts.type || ''));
    body.set('tedad', String(opts.tedad || 1));
    body.set('choice', String(opts.choice || ''));
    body.set('csrf_token', window.STORE_CSRF || '');
    fetch('ajax.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'},
        body: body.toString(),
        credentials: 'same-origin'
    }).then(function (r) { return r.json(); }).then(function (data) {
        window.storeCartBusy = false;
        if (!data || !data.ok) {
            if (data && data.error === 'login') {
                window.location.href = 'login.php';
                return;
            }
            if (data && data.needs_option) {
                var detailUrl = 'product-details.php?id=' + encodeURIComponent(opts.productId || '') +
                    '&type=' + encodeURIComponent(opts.type || '');
                storeNotify(data.message || 'لطفاً گزینه محصول را انتخاب کنید', 'warning');
                setTimeout(function () { window.location.href = detailUrl; }, 700);
                return;
            }
            storeNotify((data && data.message) || 'افزودن به سبد خرید ناموفق بود.', 'error');
            if (typeof onDone === 'function') onDone(data);
            return;
        }
        storeRefreshCartUi();
        storeNotify(data.message || 'محصول به سبد خرید اضافه شد.', 'success');
        if (typeof onDone === 'function') onDone(data);
    }).catch(function () {
        window.storeCartBusy = false;
        storeNotify('ارتباط با سرور برقرار نشد.', 'error');
        if (typeof onDone === 'function') onDone({ ok: false });
    });
}

function storeToggleFavorite(btn) {
    if (!btn || window.storeFavBusy) return;
    window.storeFavBusy = true;
    var productId = btn.getAttribute('data-product-id') || '';
    var type = btn.getAttribute('data-type') || '';
    var prevFavorited = btn.getAttribute('data-favorited') === '1';
    // Optimistic UI
    btn.setAttribute('data-favorited', prevFavorited ? '0' : '1');
    btn.classList.toggle('redheart', !prevFavorited);
    btn.style.backgroundColor = !prevFavorited ? 'red' : '';

    var body = new URLSearchParams();
    body.set('favorite_toggle', '1');
    body.set('product_id', productId);
    body.set('type', type);
    body.set('csrf_token', window.STORE_CSRF || '');
    fetch('ajax.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'},
        body: body.toString(),
        credentials: 'same-origin'
    }).then(function (r) { return r.json(); }).then(function (data) {
        window.storeFavBusy = false;
        if (!data || !data.ok) {
            btn.setAttribute('data-favorited', prevFavorited ? '1' : '0');
            btn.classList.toggle('redheart', prevFavorited);
            btn.style.backgroundColor = prevFavorited ? 'red' : '';
            if (data && data.error === 'login') {
                storeNotify(data.message || 'ابتدا وارد شوید.', 'warning');
                return;
            }
            storeNotify((data && data.message) || 'عملیات علاقه‌مندی ناموفق بود.', 'error');
            return;
        }
        btn.setAttribute('data-favorited', data.favorited ? '1' : '0');
        btn.classList.toggle('redheart', !!data.favorited);
        btn.style.backgroundColor = data.favorited ? 'red' : '';
    }).catch(function () {
        window.storeFavBusy = false;
        btn.setAttribute('data-favorited', prevFavorited ? '1' : '0');
        btn.classList.toggle('redheart', prevFavorited);
        btn.style.backgroundColor = prevFavorited ? 'red' : '';
        storeNotify('ارتباط با سرور برقرار نشد.', 'error');
    });
}

document.addEventListener('click', function (event) {
    var favBtn = event.target.closest('[data-fav-toggle]');
    if (favBtn) {
        event.preventDefault();
        storeToggleFavorite(favBtn);
        return;
    }
    var addBtn = event.target.closest('[data-add-cart]');
    if (addBtn) {
        event.preventDefault();
        storeAddToCart({
            productId: addBtn.getAttribute('data-product-id'),
            type: addBtn.getAttribute('data-type'),
            tedad: addBtn.getAttribute('data-tedad') || '1',
            choice: addBtn.getAttribute('data-choice') || ''
        });
        return;
    }
    var inc = event.target.closest('[data-cart-inc]');
    var dec = event.target.closest('[data-cart-dec]');
    if (inc) {
        event.preventDefault();
        storeAdjustCart(inc.getAttribute('data-cart-inc'), 'increase');
    } else if (dec) {
        event.preventDefault();
        storeAdjustCart(dec.getAttribute('data-cart-dec'), 'decrease');
    }
});
</script>
    <header class="header">
        <!-- Desktop -->
        <div class="container mt-5 hidden flex-col gap-y-6 lg:flex">
            <!-- TOPBAR -->
            <div class="flex-between">
                <!-- Search Box -->
                <div class="relative z-20">
                    <!-- INPUT -->
                    <div
                        class="search-btn-open flex gap-x-2 app-border bg-gray-50 dark:bg-gray-700 p-1 rounded-full cursor-pointer ring-blue-400 w-84 transition-all">
                        <svg class="size-6 p-1.5 flex-center text-gray-100 bg-blue-600 rounded-full w-9 h-9">
                            <use href="#search" />
                        </svg>
                        <input placeholder="جستجو در فروشگاه..." type="text" oninput="sendForSearch()" id="searchInput">
                    </div>
                    <!-- Search Modal -->
                    <div class="search-modal space-y-4">
                        <!-- Result -->
                        <div>
                            <span class="flex items-center text-sm gap-x-1 text-gray-600 dark:text-gray-200">
                                <p>نتیجه جستجو : <span class="font-DanaMedium text-blue-400" id="searchInputResult"></span></p>
                            </span>
                            <ul id="searchResults"
                                class="pt-4 text-gray-500 dark:text-gray-300 flex flex-col gap-y-4 child:flex-between child:cursor-pointer">
                                
                            </ul>
                        </div>
                        <!-- Trend -->
                        <div class="pt-4">
                            <span class="flex items-center gap-x-1 text-sm text-gray-500 dark:text-gray-200">
                                <svg class="size-4">
                                    <use href="#fire" />
                                </svg>
                                <p>جستجو های پرطرفدار :</p>
                            </span>
                            <ul class="w-full flex items-center gap-1.5 mt-3 child:search-modal-list-item">
                                <li>
                                    <a href="shop.php?type=POD SYSTEM">#پاد</a>
                                </li>
                                <li>
                                    <a href="shop.php?type=VAPE">#ویپ</a>
                                </li>
                                <li>
                                    <a href="shop.php?type=NIC SALT">#سالت</a>
                                </li>
                                <li>
                                    <a href="shop.php?type=juice">#جویس</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Logo -->
                <a href="index.php" class="flex flex-col text-center ml-20">
                    <span class="font-MorabbaMedium text-4xl flex items-center">
                        <span class="text-blue-500">امیر</span> اکسسوری
                    </span>
                    <p class="font-DanaMedium text-gray-400">PodSystem Store</p>
                </a>
                <!--  Action -->
                <div class="flex items-center gap-x-3">
                    <!-- LOGIN -->
                    <button class="hidden flex-center py-2 px-4  app-border rounded-full app-hover">
                        <a href="#" class="flex items-center gap-x-2">
                            <p>ورود | ثبت‌ نام</p>
                            <svg class="size-5">
                                <use href="#arrow-left-end" />
                            </svg>
                        </a>
                    </button>
                    <!-- Account Btn -->
                    <button class="group relative flex-center py-2 px-4 app-border rounded-full app-hover delay-75" id="accountButton"></button>
                    <button class="toggle-theme flex-center p-2 app-border rounded-full app-hover" id="sunButton"></button>
                    <button class="flex-center p-2 bg-blue-600 text-gray-100 rounded-full open-cart relative" id="shopButton"></button>
                    <div class="cart " id="cartMain">
                        <?php
                        if (store_is_logged_in()) {
                            $namefull = store_current_user()['name'];
                            $user_id = store_user_id();
                            $headerCartCount = store_cart_totals($db, $user_id);
                            $i = (int) $headerCartCount['count'];
                        echo '
                        <div
                            class="flex items-center justify-between pb-2 border-b-2 border-gray-200 dark:border-gray-600 text-gray-800 dark:text-gray-300">
                            <h2 class="font-DanaMedium text-lg">سبد خرید <span class="text-sm text-gray-400 font-Dana">
                                    ('.$i.'
                                    مورد)</span></h2>
                            <svg class="size-5 cursor-pointer close-cart mb-.5">
                                <use href="#x-mark" />
                            </svg>
                        </div>
                        ';
                        }else{
                            echo '
                            <div
                            class="flex items-center justify-between pb-2 border-b-2 border-gray-200 dark:border-gray-600 text-gray-800 dark:text-gray-300">
                            <h2 class="font-DanaMedium text-lg">سبد خرید <span class="text-sm text-gray-400 font-Dana">
                                    (0
                                    مورد)</span></h2>
                            <svg class="size-5 cursor-pointer close-cart mb-.5">
                                <use href="#x-mark" />
                            </svg>
                        </div>
                            ';
                        }
                        ?>
                        
                        <div class="flex flex-col divide-y-2 divide-gray-200 dark:divide-gray-600 my-4" id="products">

                        </div>
                        <div
                            class="w-[90%] fixed bottom-2 flex items-center justify-between border-t-2 border-gray-200 dark:border-gray-600 pt-4" id="footer">
                        </div>
                    <!-- Toggle theme -->
                    
                    </div>
                </div>
            </div>
            <!-- NAVBAR -->
            <div class="relative flex-between h-16 bg-gray-900 dark:bg-gray-800 rounded-full text-gray-200 px-10">
                <!-- MENU -->
                <ul class="flex items-center gap-x-8">
                    <li class="menu-item">
                        <a href="index.php" class="menu-item_link">
                            صفحه اصلی
                        </a>
                    </li>
                    <!-- MENU ITEM --- Mega Menu -->
                    <li class="menu-item megamenu-link">
                        <a href="" class="menu-item_link flex items-center justify-center gap-x-1">
                            دسته بندی ها
                            <svg class="size-4">
                                <use href="#chevron" />
                            </svg>
                        </a>
                        <div
                            class="megamenu">
                            <!-- RIGHT MENU -->
                            <ul class="megamenu_category">
                                <li class="megamenu_category-item active">

                                    <a href="">Podsystem | پاد سیستم</a>
                                </li>
                                <li class="megamenu_category-item ">

                                    <a href="">Vape | ویپ</a>
                                </li>
                                <li class="megamenu_category-item ">

                                    <a href=""> سیگار الکترونیک | e-cigaretts </a>
                                </li>
                                <li class="megamenu_category-item ">

                                    <a href=""> JUICE | جویس </a>
                                </li>
                                <li class="megamenu_category-item ">

                                    <a href=""> NIC SALT | سالت نیکوتین </a>
                                </li>
                                <li class="megamenu_category-item ">

                                    <a href=""> کویل و لوازم جانبی ویپ </a>
                                </li>
                            </ul>

                            <div class="megamenu_left">
                               <a href="shop.php" class="text-blue-400 flex items-center gap-x-0.5 text-sm mb-4">
                                مشاهده همه
                                <svg class="size-4 rotate-90">
                                    <use href="#chevron" />
                                </svg>
                               </a>
                                <ul class="megamenu_left-item active">
                                   <div class="megamenu_left-menu">
                                    <h2 class="megamenu_left-title">برندهای مختلف :</h2>
                                    <li>
                                        <a href="shop.php?type=podyekbar">پاد های یکبار مصرف</a>
                                    </li>
                                    <li>
                                        <a href="shop.php?type=POD SYSTEM&brand=UWELL">پاد یوول UWELL</a>
                                    </li>
                                    <li>
                                        <a href="shop.php?type=POD SYSTEM&brand=Geek Vape"> پاد گیک ویپ Geek Vape</a>
                                    </li>
                                    
                                    </div>
                                    <div class="megamenu_left-menu">
                                    <li>
                                        <a href="shop.php?type=POD SYSTEM&brand=VooPoo">پاد ووپو VooPoo</a>
                                    </li>
                                    <li>
                                        <a href="shop.php?type=POD SYSTEM&brand=Vaparesso"> پاد ویپورسو Vaporesso</a>
                                    </li>
                                    <li>
                                        <a href="shop.php?type=POD SYSTEM&brand=Lost Vape">پاد لاست ویپ Lost Vape</a>
                                    </li>
                                   </div>

                                   <div class="megamenu_left-menu">
                                    <li>
                                        <a href="shop.php?type=POD SYSTEM&brand=Aspire"> پاد اسپایر Aspire</a>
                                    </li>
                                    <li>
                                        <a href="shop.php?type=POD SYSTEM&brand=SMOKE"> پاد اسموک SMOKE</a>
                                    </li>
                                    <li>
                                        <a href="shop.php?type=POD SYSTEM&brand=HOTCIG"> پاد هاتسیگ HOTCIG</a>
                                    </li>
                                   </div>
                                   
                                </ul>
                                <ul class="megamenu_left-item ">
                                    <div class="megamenu_left-menu">
                                        <h2 class="megamenu_left-title">برندهای مختلف :</h2>
                                        <li><a href="shop.php?type=VAPE&brand=Vaporesso"> ویپورسو Vaporesso</a></li>
                                        <li><a href="shop.php?type=VAPE&brand=GeekVape"> گیک ویپ GeekVape </a></li>
                                        <li><a href="shop.php?type=VAPE&brand=SMOKE"> اسموک SMOKE </a></li>
                                    </div>
                                    <div class=megamenu_left-menu>
                                        <li><a href="shop.php?type=VAPE&brand=Vaporesso"> لاست ویپ Lost Vape</a></li>
                                        <li><a href="shop.php?type=VAPE&brand=Aspire"> اسپایر Aspire</a></li>
                                    </div>
                                    <div class=megamenu_left-menu>
                                        <li><a href="shop.php?type=VAPE&brand=VGOD"> وی گاد VGOD</a></li>
                                        <li><a href="shop.php?type=VAPE&brand=VooPoo"> ووپو VooPoo</a></li>
                                    </div>
                                </ul>
                                <ul class="megamenu_left-item ">
                                    <div class="megamenu_left-menu">
                                        <h2 class="megamenu_left-title">برندهای مختلف :</h2>
                                        <li><a href="shop.php?type=IQOS&brand=Iqos">Iqos | آیکاس</a></li>
                                        <li><a href="shop.php?type=IQOS&brand=Trigger"> تریگر Trigger </a></li>
                                        <li><a href="shop.php?type=IQOS&brand=IROD"> آیرود IROD </a></li>
                                    </div>
                                    <div class=megamenu_left-menu>
                                        <li><a href="shop.php?type=IQOS&brand=CTOM"> CTOM </a></li>
                                        <li><a href="shop.php?type=IQOS&brand=GeekVape"> گیک ویپ GeekVape</a></li>
                                    </div>
                                    <div class=megamenu_left-menu>
                                        <li><a href="shop.php?type=IQOS&brand=Heets">  هیتس Heets</a></li>
                                        <li><a href="shop.php?type=IQOS&brand=Nuso"> نوسو Nuso</a></li>
                                    </div>
                                </ul>
                                <ul class="megamenu_left-item">
                                    <div class="megamenu_left-menu">
                                        <h2 class="megamenu_left-title">برندهای مختلف :</h2>
                                        <li><a href="shop.php?type=juic&brand=NASTY"> نستی NASTY </a></li>
                                        <li><a href="shop.php?type=juice&brand=VGOD"> وی گاد VGOD</a></li>
                                        <li><a href="shop.php?type=juice&brand=Dr Vapes">دکتر ویپز Dr Vapes</a></li>
                                        <li><a href="shop.php?type=juice&brand=Roll Upz">رول آپز Roll Upz</a></li>
                                        <li><a href="shop.php?type=juice&brand=Pod Juice">پاد جویس Pod Juice</a></li>
                                    </div>
                                    <div class="megamenu_left-menu" >
                                        <li><a href="shop.php?type=juice&brand=Ripe Vapes">رایپ ویپز Ripe Vapes</a></li>
                                        <li><a href="shop.php?type=juice&brand=BLVK">بی ال وی کی BLVK</a></li>
                                        <li><a href="shop.php?type=juice&brand=Sams Vape">سامز ویپ Sams Vape</a></li>
                                        <li><a href="shop.php?type=juice&brand=Vape Distirllry">ویپ دیستلری Vape Distillry</a></li>
                                        <li><a href="shop.php?type=juice&brand=CloundNurdz">کلود نوردز CloudNurdz</a></li>
                                        <li><a href="shop.php?type=juice&brand=Gold Leaf">گلد لیف Gold Leaf</a></li>
                                    </div>
                                    <div class="megamenu_left-menu" >
                                        <li><a href="shop.php?type=juice&brand=NAKED">نیکد NAKED</a></li>
                                        <li><a href="shop.php?type=juice&brand=Ruthless">روتلس Ruthless</a></li>
                                        <li><a href="shop.php?type=juice&brand=Vapetasia"> ویپتازیا Vapetasia</a></li>
                                        <li><a href="shop.php?type=juice&brand=BAZOOKA"> بازوکا BAZOOKA</a></li>
                                        <li><a href="shop.php?type=juice&brand=MONSTER"> مانستر MONSTER</a></li>
                                        <li><a href="shop.php?type=juice&brand=Glasvapor"> گلس ویپ Glasvapor</a></li>
                                        <li><a href="shop.php?type=juice&brand=Dinner Lady"> Dinner Lady جویس دینرلیدی</a></li>
                                    </div>
                                    
                                </ul>
                                <ul class="megamenu_left-item">
                                    <div class="megamenu_left-menu">
                                        <h2 class="megamenu_left-title">برندهای مختلف :</h2>
                                        <li><a href="shop.php?type=NIC SALT&brand=Dr vapes saltnic">  سالت دکتر ویپ Dr vapes saltnic </a></li>
                                        <li><a href="shop.php?type=NIC SALT&brand=POD SALT">  پاد سالت POD SALT </a></li>
                                        <li><a href="shop.php?type=NIC SALT&brand=VGOD Saltic">  سالت ویگاد VGOD Saltnic </a></li>
                                        <li><a href="shop.php?type=NIC SALT&brand=Ripe Vapes Saltnic">  رایپ ویپز سالت Ripe Vapes Saltnic </a></li>
                                    </div>
                                    <div class="megamenu_left-menu" >
                                        <li><a href="shop.php?type=NIC SALT&brand=Nasty Saltnic">  نستی سالت Nasty Saltnic </a></li>
                                        <li><a href="shop.php?type=NIC SALT&brand=BLVK Saltnic">  بی ال وی کی سالت BLVK Saltnic </a></li>
                                        <li><a href="shop.php?type=NIC SALT&brand=Beyond">  Beyond بیوند </a></li>
                                        <li><a href="shop.php?type=NIC SALT&brand=Vapetasia">  ویپتازیا سالت Vapetasia </a></li>
                                    </div>
                                    <div class="megamenu_left-menu" >
                                        <li><a href="shop.php?type=NIC SALT&brand=French Dude">  فرنچ دود سالت French Dude </a></li>
                                        <li><a href="shop.php?type=NIC SALT&brand=Gold Leaf Saltnic">  گلدلیف سالت Gold Leaf Saltnic </a></li>
                                        <li><a href="shop.php?type=NIC SALT&brand=Naked Saltnic">  نیکد سالت Naked Saltnic </a></li>
                                        <li><a href="shop.php?type=NIC SALT&brand=Dinner Lady">  Dinner Lady سالت </a></li>
                                    </div>
                                </ul>
                                <ul class="megamenu_left-item">
                                    <div class="megamenu_left-menu">
                                        <h2 class="megamenu_left-title"> کویل ها </h2>
                                        <li><a href="shop.php?type=COIL"> مشاهده همه کویل ها </a></li>
                                        <li><a href="shop.php?type=COIL&brand=Vapersoo"> کویل ویپرسو </a></li>
                                        <li><a href="shop.php?type=COIL&brand=VGOD"> کویل ویگاد </a></li>
                                        <li><a href="shop.php?type=COIL&brand=SMOK"> کویل اسموک </a></li>
                                        <li><a href="shop.php?type=COIL&brand=Spire"> کویل اسپایر </a></li>
                                        <li><a href="shop.php?type=COIL&brand=LOST VAPE"> کویل لاست ویپ LOST VAPE </a></li>
                                        <li><a href="shop.php?type=COIL&brand=UWELL"> کویل یوول </a></li>
                                        <li><a href="shop.php?type=COIL&brand=GeekVape"> کویل گیک ویپ GEEK VAPE </a></li>
                                        <li><a href="shop.php?type=COIL&brand=sc mini"> اس ایکس مینی sx mini</a></li>
                                        <li><a href="shop.php?type=COIL&brand=Hostig"> کارتریج هاتسیگ </a></li>
                                        <li><a href="shop.php?type=COIL"> کویل وپو </a></li>
                                        <li><a href="shop.php?type=COIL&brand=VGOD"> ویگاد VGOD </a></li>
                                    </div>
                                    <div class="megamenu_left-menu" >
                                        <h2 class="megamenu_left-title"> باتری  </h2>
                                        <li><a href="shop.php"> مشاهده همه باتری ها </a></li> 
                                        <li><a href="shop.php"> باتری 18650 </a></li> 
                                        <li><a href="shop.php"> باتری 21700 </a></li> 
                                    </div>
                                    <div class="megamenu_left-menu" >
                                        <h2 class="megamenu_left-title"> لوازم جانبی </h2>
                                        <li><a href="shop.php"> کارتریج </a></li> 
                                        <li><a href="shop.php"> کیف ابزار </a></li> 
                                        <li><a href="shop.php"> کویل دست ساز Handcraft coil </a></li> 
                                        <li><a href="shop.php"> کوتون Cotton </a></li> 
                                        <li><a href="shop.php"> شیشه اتمایزر Tank Glass </a></li> 
                                        <li><a href="shop.php"> اتومایزر </a></li> 
                                        <li><a href="shop.php?type=پاد یکبار مصرف"> پاد یکبار مصرف </a></li> 
                                        <li><a href="shop.php?type=IQOS"> ایکاس IQOS </a></li> 
                                    </div>
                                </ul>
                            </div>
                        </div>
                    </li>

                    
                    <li class="menu-item">
                        <a href="articles.php" class="menu-item_link">
                            وبلاگ
                        </a>
                    </li>
                    <!-- MENU ITEM --- Solid submenu -->
                    <li class="menu-item group">
                        <a class="menu-item_link cursor-pointer">
                            منوی ساده
                            <svg class="size-4 group-hover:rotate-180 duration-300">
                                <use href="#chevron" />
                            </svg>
                        </a>
                        <ul class="solid-menu">
                            <li>
                                <a href="aboute-us.php">درباره ما</a>
                            </li>
                            <li>
                                <a href="questions.php">سوالات متداول</a>
                            </li>
                            <li>
                                <a href="contact-us.php">تماس با ما</a>
                            </li>
                            
                                <?php
                                if (store_is_logged_in()) {
                                    echo '<li><a href="shopping-cart.php">سبد خرید</a></li>';
                                }
                                ?>
                            
                        </ul>
                    </li>
                </ul>
                <!-- Addres -->
                
            </div>
        </div>
        <script>
            function shopMain(){
              var xmlhttp = new XMLHttpRequest();
              xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    try {
                        let data = JSON.parse(this.responseText);
                        var accountButton = document.getElementById('accountButton');
                        var sunButton = document.getElementById('sunButton');
                        var shopButton = document.getElementById('shopButton');
                        var products = document.getElementById('products');
                        var footer = document.getElementById('footer');
                        if (accountButton) accountButton.innerHTML = data.val1 || '';
                        if (sunButton) sunButton.innerHTML = data.val2 || '';
                        if (shopButton) shopButton.innerHTML = data.val3 || '';
                        if (products) products.innerHTML = Array.isArray(data.val4) ? data.val4.join('') : (data.val4 || '');
                        if (footer) footer.innerHTML = data.val5 || '';
                    } catch (err) {
                        console.error(err);
                    }
                }
              };
              xmlhttp.open("GET", "ajax.php?shop-menu=1", true);
              xmlhttp.send();
            }
            shopMain();
            function increase(id){ storeAdjustCart(id, 'increase'); }
            function decrease(id){ storeAdjustCart(id, 'decrease'); }
            function sendToServer(id, action){
                storeAdjustCart(id, action === 'decrease' ? 'decrease' : 'increase');
            }
            function sendForSearch(){
                var searchInput = document.getElementById('searchInput').value;
                document.getElementById('searchInputResult').innerHTML=searchInput;
                var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById('searchResults').innerHTML = this.responseText;
            }
            };
            xmlhttp.open("GET", "ajax.php?searchInput=" + encodeURIComponent(searchInput), true);
            xmlhttp.send();
            }
        </script>
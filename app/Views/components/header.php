<?php
$currentPage = service('uri')->getSegment(1) ?: 'home';

$activeNav = static function (string $page) use ($currentPage): string {
    return $currentPage === $page ? 'is-current' : '';
};

// Wishlist: jumlah + 5 produk terbaru untuk dropdown
$headerUserId = (int) session()->get('user_id');
$wishlistCount = 0;
$wishlistPreview = [];
$cartCount = 0;
$headerShowSoon = $headerShowSoon ?? false; // tautan Messages & Sell now (halamannya belum ada)

if ($headerUserId > 0) {
    $wishlistModel = new \App\Models\WishlistModel();
    $wishlistCount = $wishlistModel->countForUser($headerUserId);
    $wishlistPreview = $wishlistModel->getProductsForUser($headerUserId, 5);
    $cartCount = (new \App\Libraries\CartService())->count($headerUserId);
}

$headerUsername = (string) session()->get('username');
$headerEmail = (string) session()->get('email');
$headerFullName = trim((string) session()->get('full_name'));
$headerQuery = service('request')->getUri()->getQuery();
$headerHere = '/' . ltrim(uri_string(), '/') . ($headerQuery !== '' ? '?' . $headerQuery : '');

$wishlistImage = static function (?string $path): string {
    $path = (string) $path;
    if ($path === '') {
        return base_url('assets/images/products/clothes-1.jpg');
    }
    return preg_match('#^https?://#i', $path) ? $path : base_url($path);
};
?>

<header class="mz-header">

    <!-- ANNOUNCEMENT -->
    <div class="mz-announcement">
        INDEPENDENT CLOTHING &amp; APPAREL MARKETPLACE
    </div>

    <!-- HEADER MAIN -->
    <div class="mz-header-main">
        <div class="mz-container mz-header-row">

            <a href="<?= site_url('/') ?>"
               class="mz-wordmark"
               aria-label="MuazaGo home">
                MuazaGo
            </a>

            <form class="mz-search"
                  action="<?= site_url('catalog') ?>"
                  method="get"
                  role="search">

                <input
                    type="search"
                    name="q"
                    placeholder="Search for products, brands, or sellers..."
                    aria-label="Search products, brands, or sellers"
                >

                <button type="submit" aria-label="Search">
                    <ion-icon name="search-outline"></ion-icon>
                </button>
            </form>

            <div class="mz-header-actions" aria-label="Account shortcuts">

                <a href="#messages" class="mz-icon-button" aria-label="Messages">
                    <ion-icon name="chatbubble-outline"></ion-icon>
                </a>

                <a href="#notifications" class="mz-icon-button" aria-label="Notifications">
                    <ion-icon name="notifications-outline"></ion-icon>
                </a>

                <!-- WISHLIST DROPDOWN -->
                <div class="mz-wishlist-menu" data-wishlist-menu>

                    <button type="button"
                        class="mz-icon-button"
                        aria-label="Wishlist"
                        aria-haspopup="true"
                        aria-expanded="false"
                        data-header-wishlist
                        data-wishlist-trigger>

                        <ion-icon name="heart-outline"></ion-icon>

                        <span class="mz-header-count"
                            data-wishlist-count
                            <?= $wishlistCount < 1 ? 'hidden' : '' ?>>
                            <?= $wishlistCount ?>
                        </span>
                    </button>

                    <div class="mz-wishlist-dropdown" data-wishlist-dropdown hidden>

                        <div class="mz-wishlist-dropdown-head">
                            <strong>Wishlist</strong>
                            <a href="<?= site_url('wishlist') ?>">See all</a>
                        </div>

                        <?php if ($wishlistPreview !== []): ?>
                            <ul class="mz-wishlist-dropdown-list">
                                <?php foreach ($wishlistPreview as $item): ?>
                                    <li>
                                        <a href="<?= site_url('product/' . (int) $item['id']) ?>">
                                            <img src="<?= esc($wishlistImage($item['image'] ?? '')) ?>"
                                                 alt="<?= esc($item['name']) ?>">
                                            <span>
                                                <strong><?= esc($item['name']) ?></strong>
                                                <small>$<?= number_format((float) $item['price'], 2) ?></small>
                                            </span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="mz-wishlist-dropdown-empty">
                                <?= $headerUserId > 0
                                    ? 'Your wishlist is empty.'
                                    : 'Log in to see your saved items.' ?>
                            </p>
                        <?php endif; ?>

                    </div>
                </div>

                <a href="<?= site_url('cart') ?>"
                    class="mz-icon-button"
                    aria-label="Shopping bag"
                    data-header-cart>

                    <ion-icon name="bag-handle-outline"></ion-icon>

                    <span class="mz-header-count"
                        data-cart-count
                        <?= $cartCount < 1 ? 'hidden' : '' ?>>
                        <?= $cartCount ?>
                    </span>
                </a>

                <!-- ACCOUNT MENU -->
                <div class="mz-account-menu" data-account-menu>

                    <button type="button"
                        class="mz-icon-button <?= $headerUserId > 0 ? 'mz-account-pill' : '' ?>"
                        aria-label="Account"
                        aria-haspopup="true"
                        aria-expanded="false"
                        data-account-trigger>
                        <?php if ($headerUserId > 0): ?>
                            <span class="mz-account-avatar"><?= esc(strtoupper(mb_substr($headerUsername !== '' ? $headerUsername : 'U', 0, 1))) ?></span>
                            <span class="mz-account-name"><?= esc($headerUsername) ?></span>
                            <ion-icon name="chevron-down-outline" class="mz-account-caret"></ion-icon>
                        <?php else: ?>
                            <ion-icon name="person-outline"></ion-icon>
                        <?php endif; ?>
                    </button>

                    <div class="mz-account-dropdown" data-account-dropdown hidden>

                        <?php if ($headerUserId > 0): ?>

                            <div class="mz-account-head">
                                <strong><?= esc($headerFullName !== '' ? $headerFullName : ($headerUsername !== '' ? $headerUsername : 'My account')) ?></strong>
                                <?php if ($headerUsername !== ''): ?><small>@<?= esc($headerUsername) ?></small><?php endif; ?>
                            </div>

                            <a href="<?= site_url('profile') ?>">
                                <ion-icon name="person-outline"></ion-icon> My Profile
                            </a>

<?php if ($headerShowSoon): ?>
                            <a href="#messages">
                                <ion-icon name="chatbubble-outline"></ion-icon> Messages
                            </a>
<?php endif; ?>

                            <a href="<?= site_url('orders') ?>">
                                <ion-icon name="bag-handle-outline"></ion-icon> My Orders
                            </a>

<?php if ($headerShowSoon): ?>
                            <a href="#sell-now">
                                <ion-icon name="storefront-outline"></ion-icon> Sell now
                            </a>
<?php endif; ?>

                            <div class="mz-account-divider"></div>

                            <form method="post" action="<?= site_url('logout') ?>">
                                <?= csrf_field() ?>
                                <button type="submit">
                                    <ion-icon name="log-out-outline"></ion-icon> Sign Out
                                </button>
                            </form>

                        <?php else: ?>

                            <div class="mz-account-head">
                                <strong>Welcome to MuazaGo</strong>
                                <small>Sign in to check out faster and save your favorites.</small>
                            </div>

                            <a href="<?= site_url('login') . '?redirect=' . rawurlencode($headerHere) ?>">
                                <ion-icon name="log-in-outline"></ion-icon> Sign in / Register
                            </a>

                        <?php endif; ?>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- MAIN NAVIGATION -->
    <nav class="mz-navigation" aria-label="Main navigation">

        <div class="mz-container mz-navigation-inner">

            <!-- HOME -->
            <a href="<?= site_url('/') ?>"
               class="mz-nav-link <?= $activeNav('home') ?>">
                Home
            </a>

            <!-- CATEGORIES + MEGA MENU -->
            <div class="mz-nav-item mz-has-mega">

                <a href="<?= site_url('catalog') ?>"
                   class="mz-nav-link mz-category-trigger <?= $activeNav('catalog') ?>"
                   aria-haspopup="true">

                    Categories
                    <ion-icon name="chevron-up-outline"></ion-icon>

                </a>

                <div class="mz-mega-menu">

                    <!-- LEFT CATEGORY LIST -->
                    <div class="mz-mega-category-list">

                        <a href="<?= site_url('catalog') . '?category=clothes' ?>"
                           class="is-active">

                            <img src="<?= base_url('assets/images/icons/tee.svg') ?>"
                                 alt="" width="22" height="22">

                            <span>Clothes</span>

                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </a>

                        <a href="<?= site_url('catalog') . '?category=clothes' ?>">
                            <img src="<?= base_url('assets/images/icons/dress.svg') ?>"
                                 alt="" width="22" height="22">
                            <span>Dresses</span>
                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </a>

                        <a href="<?= site_url('catalog') . '?category=clothes' ?>">
                            <img src="<?= base_url('assets/images/icons/dress.svg') ?>"
                                 alt="" width="22" height="22">
                            <span>Dress &amp; Frock</span>
                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </a>

                        <a href="<?= site_url('catalog') . '?category=clothes' ?>">
                            <img src="<?= base_url('assets/images/icons/coat.svg') ?>"
                                 alt="" width="22" height="22">
                            <span>Hoodies &amp; Sweatshirts</span>
                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </a>

                        <a href="<?= site_url('catalog') . '?category=jacket' ?>">
                            <img src="<?= base_url('assets/images/icons/jacket.svg') ?>"
                                 alt="" width="22" height="22">
                            <span>Jacket</span>
                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </a>

                        <a href="<?= site_url('catalog') . '?category=mens-fashion' ?>">
                            <img src="<?= base_url('assets/images/icons/tee.svg') ?>"
                                 alt="" width="22" height="22">
                            <span>Shirt</span>
                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </a>

                        <a href="<?= site_url('catalog') . '?category=clothes' ?>">
                            <img src="<?= base_url('assets/images/icons/shorts.svg') ?>"
                                 alt="" width="22" height="22">
                            <span>Shorts &amp; Jeans</span>
                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </a>

                        <a href="<?= site_url('catalog') . '?category=clothes' ?>">
                            <img src="<?= base_url('assets/images/icons/dress.svg') ?>"
                                 alt="" width="22" height="22">
                            <span>Skirts</span>
                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </a>

                        <a href="<?= site_url('catalog') . '?category=clothes' ?>">
                            <img src="<?= base_url('assets/images/icons/tee.svg') ?>"
                                 alt="" width="22" height="22">
                            <span>T-Shirts</span>
                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </a>

                        <a href="<?= site_url('catalog') . '?category=clothes' ?>">
                            <img src="<?= base_url('assets/images/icons/tee.svg') ?>"
                                 alt="" width="22" height="22">
                            <span>Tops</span>
                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </a>

                    </div>

                    <!-- SUBCATEGORIES -->
                    <div class="mz-mega-subcategories">

                        <span class="mz-mega-eyebrow">CLOTHES</span>

                        <h3>
                            Clothes
                            <ion-icon name="chevron-forward-outline"></ion-icon>
                        </h3>

                        <a href="<?= site_url('catalog') ?>">
                            View all
                        </a>

                        <ul>
                            <li>
                                <a href="<?= site_url('catalog') . '?category=clothes' ?>">
                                    T-Shirts &amp; Tops
                                </a>
                            </li>

                            <li>
                                <a href="<?= site_url('catalog') . '?category=mens-fashion' ?>">
                                    Shirts
                                </a>
                            </li>

                            <li>
                                <a href="<?= site_url('catalog') . '?category=clothes' ?>">
                                    Hoodies &amp; Sweaters
                                </a>
                            </li>

                            <li>
                                <a href="<?= site_url('catalog') . '?category=jacket' ?>">
                                    Jackets &amp; Outerwear
                                </a>
                            </li>

                            <li>
                                <a href="<?= site_url('catalog') . '?category=clothes' ?>">
                                    Pants &amp; Trousers
                                </a>
                            </li>

                            <li>
                                <a href="<?= site_url('catalog') . '?category=clothes' ?>">
                                    Dresses &amp; Skirts
                                </a>
                            </li>
                        </ul>

                    </div>

                    <!-- FEATURED PRODUCT -->
                    <a href="<?= site_url('catalog') ?>"
                       class="mz-mega-feature">

                        <span class="mz-mega-feature-image">
                            <img
                                src="<?= base_url('assets/images/products/shirt-1.jpg') ?>"
                                alt="Navy blue shirt"
                            >
                        </span>

                        <span class="mz-mega-eyebrow">
                            TRENDING NOW
                        </span>

                        <strong>Clothes</strong>

                        <small>
                            Everyday style for every look
                        </small>

                        <span class="mz-mega-shop">
                            Shop now
                            <ion-icon name="arrow-forward-outline"></ion-icon>
                        </span>

                    </a>

                    <!-- MEGA MENU PROMOTIONS -->
                    <div class="mz-mega-promos">

                        <!-- MEN -->
                        <a href="<?= site_url('mens-fashion') ?>"
                           class="mz-mega-promo mz-promo-peach">

                            <span>
                                <strong>Men's Fashion</strong>
                                <small>Gaya pria untuk sehari-hari</small>
                                <i>
                                    <ion-icon name="arrow-forward-outline"></ion-icon>
                                </i>
                            </span>

                            <img
                                src="<?= base_url('assets/images/products/jacket-1.jpg') ?>"
                                alt="Men's jacket"
                            >

                        </a>

                        <!-- WOMEN -->
                        <a href="<?= site_url('womens-fashion') ?>"
                           class="mz-mega-promo mz-promo-pink">

                            <span>
                                <strong>Women's Fashion</strong>
                                <small>Ekspresikan gaya Anda</small>
                                <i>
                                    <ion-icon name="arrow-forward-outline"></ion-icon>
                                </i>
                            </span>

                            <img
                                src="<?= base_url('assets/images/products/clothes-2.jpg') ?>"
                                alt="Women's top"
                            >

                        </a>

                        <!-- STREETWEAR -->
                        <a href="<?= site_url('streetwear-drops') ?>"
                           class="mz-mega-promo mz-promo-lilac">

                            <span>
                                <strong>Streetwear Drops</strong>
                                <small>Urban dan trendi</small>
                                <i>
                                    <ion-icon name="arrow-forward-outline"></ion-icon>
                                </i>
                            </span>

                            <img
                                src="<?= base_url('assets/images/products/2.jpg') ?>"
                                alt="Streetwear hoodie"
                            >

                        </a>

                        <!-- VINTAGE -->
                        <a href="<?= site_url('vintage-archive') ?>"
                           class="mz-mega-promo mz-promo-cream">

                            <span>
                                <strong>Vintage Archive</strong>
                                <small>Retro &amp; timeless</small>
                                <i>
                                    <ion-icon name="arrow-forward-outline"></ion-icon>
                                </i>
                            </span>

                            <img
                                src="<?= base_url('assets/images/products/jacket-2.jpg') ?>"
                                alt="Vintage jacket"
                            >

                        </a>

                    </div>

                </div>
            </div>

            <!-- PROMOTIONS -->
            <a href="<?= site_url('promotions') ?>"
               class="mz-nav-link <?= $activeNav('promotions') ?>">
                Promotions
            </a>

            <!-- MEN'S FASHION -->
            <a href="<?= site_url('mens-fashion') ?>"
               class="mz-nav-link <?= $activeNav('mens-fashion') ?>">
                Men's Fashion
            </a>

            <!-- WOMEN'S FASHION -->
            <a href="<?= site_url('womens-fashion') ?>"
               class="mz-nav-link <?= $activeNav('womens-fashion') ?>">
                Women's Fashion
            </a>

            <!-- STREETWEAR -->
            <a href="<?= site_url('streetwear-drops') ?>"
               class="mz-nav-link <?= $activeNav('streetwear-drops') ?>">
                Streetwear Drops
            </a>

            <!-- VINTAGE -->
            <a href="<?= site_url('vintage-archive') ?>"
               class="mz-nav-link <?= $activeNav('vintage-archive') ?>">
                Vintage Archive
            </a>

        </div>
    </nav>

</header>

<script>
window.MZ = {
    loggedIn: <?= $headerUserId > 0 ? 'true' : 'false' ?>,
    loginUrl: <?= json_encode(site_url('login')) ?>,
    cartUrl: <?= json_encode(site_url('cart')) ?>,
    cartAddUrl: <?= json_encode(site_url('cart/add')) ?>,
    buyNowUrl: <?= json_encode(site_url('cart/buy-now')) ?>,
    variantsUrl: <?= json_encode(site_url('product')) ?>
};
</script>

<script>
// Dropdown header (wishlist & akun): satu terbuka pada satu waktu
(function () {
    const menus = ['wishlist', 'account'].map(function (name) {
        const root = document.querySelector('[data-' + name + '-menu]');
        if (!root) return null;
        return {
            root: root,
            trigger: root.querySelector('[data-' + name + '-trigger]'),
            panel: root.querySelector('[data-' + name + '-dropdown]')
        };
    }).filter(Boolean);

    function setOpen(menu, open) {
        menu.panel.hidden = !open;
        menu.trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    menus.forEach(function (menu) {
        menu.trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            const willOpen = menu.panel.hidden;
            menus.forEach(function (m) { setOpen(m, false); });
            setOpen(menu, willOpen);
        });
    });

    document.addEventListener('click', function (e) {
        menus.forEach(function (m) { if (!m.root.contains(e.target)) setOpen(m, false); });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        menus.forEach(function (m) {
            if (!m.panel.hidden) { setOpen(m, false); m.trigger.focus(); }
        });
    });
})();
</script>

<script>
// Kunci form POST setelah kiriman pertama. Semua form di satu halaman memakai token CSRF
// yang sama, jadi kiriman kedua (klik dobel, Enter, atau form lain) pasti ditolak 403.
(function () {
    let sending = false;

    document.addEventListener('submit', function (e) {
        if (e.defaultPrevented || e.target.method !== 'post') return; // misalnya konfirmasi dibatalkan

        if (sending) {
            e.preventDefault();
            return;
        }

        sending = true;
        if (e.submitter) e.submitter.disabled = true;
    });

    // Halaman yang dipulihkan lewat tombol Back masih terkunci dan memakai token lama
    window.addEventListener('pageshow', function (e) {
        if (e.persisted && sending) window.location.reload();
    });
})();
</script>

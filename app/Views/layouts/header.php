    <div class="preloader" aria-hidden="true">
        <div class="loading-brand">
            <img src="/assets/images/logo-dg.png?v=2" width="400" height="164" alt="">
            <div class="loading-track"></div>
        </div>
    </div>

    <!-- Topbar Section Start -->
    <div class="topbar light-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-3 col-6">
                    <!-- Topbar Social List Start -->
                    <div class="topbar-info-list">
                        <ul>
                            <li><a href="tel:<?= htmlspecialchars(\App\Models\Setting::get('contact_phone_tel', '+447466548996')) ?>"><img src="/assets/images/icon-phone-primary.svg" alt=""><?= htmlspecialchars(\App\Models\Setting::get('contact_phone_display', '07466 548996')) ?></a></li>
                        </ul>
                    </div>
                    <!-- Topbar Social List End --> 
                </div>

                <div class="col-lg-6 col-0">
                    <!-- Topbar Info Content Start -->
                    <div class="topbar-info-content">
                        <p><?= htmlspecialchars(\App\Models\EditorialContent::text('topbar.message')) ?> <a href="<?= \App\Core\Lang::url('/boutique') ?>"><?= htmlspecialchars(\App\Models\EditorialContent::text('topbar.cta')) ?></a></p>
                    </div>
                    <!-- Topbar Info Content End -->
                </div>

                <div class="col-lg-3 col-6">
                    <!-- Header Action Details Start -->
                    <div class="header-action-details">
                        <ul>
                            <li>
                                <button class="header-action-trigger" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal" data-control-tooltip aria-label="<?= htmlspecialchars(\App\Core\Lang::t('shop.search')) ?>">
                                    <img src="/assets/images/icon-search-primary.svg" alt="">
                                </button>
                                <div class="modal fade" id="exampleModal" role="dialog" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('shop.search')) ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('shop.login_close')) ?>">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                            <form class="modal-search-form" action="<?= \App\Core\Lang::url('/boutique') ?>" method="get" role="search">
                                                <label class="visually-hidden" for="search"><?= htmlspecialchars(\App\Core\Lang::t('shop.search')) ?></label>
                                                <input type="search" name="q" class="form-control" id="search" maxlength="100" placeholder="<?= htmlspecialchars(\App\Core\Lang::t('shop.search')) ?>" required>
                                                <button type="submit" class="modal-search-btn" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('shop.search')) ?>"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="header-action-item">
                                <a href="<?= \App\Core\Lang::url('/compte/liste-envies') ?>" class="js-wishlist-badge-link header-action-trigger" data-control-tooltip aria-label="<?= htmlspecialchars(\App\Core\Lang::t('wishlist.title')) ?>"><img src="/assets/images/icon-wishlist-primary.svg" alt="">
                                <?php $currentUser = \App\Core\Auth::user(); ?>
                                <?php if ($currentUser !== null): $wishlistCount = \App\Models\Wishlist::countForUser((int) $currentUser['id']); ?>
                                <?php if ($wishlistCount > 0): ?>
                                <span class="header-action-count js-wishlist-badge"><?= $wishlistCount ?></span>
                                <?php endif; ?>
                                <?php endif; ?>
                                </a>
                            </li>
                            <li class="header-account">
                                <?php if ($currentUser === null): ?>
                                    <?php $headerLoginReturnTo = \App\Core\Auth::safeRedirectTarget($_SERVER['REQUEST_URI'] ?? null, \App\Core\Lang::url('/compte')); ?>
                                    <a class="header-account-trigger header-action-trigger" data-control-tooltip href="<?= \App\Core\Lang::url('/compte/connexion') . '?return_to=' . rawurlencode($headerLoginReturnTo) ?>" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('shop.login_title')) ?>">
                                        <img src="/assets/images/icon-user-primary.svg" alt="">
                                    </a>
                                <?php else: ?>
                                    <details>
                                        <summary class="header-account-trigger header-action-trigger"
                                                data-control-tooltip aria-label="<?= htmlspecialchars(\App\Core\Lang::t('nav.account')) ?>">
                                            <img src="/assets/images/icon-user-primary.svg" alt="">
                                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                                        </summary>
                                        <div class="header-account-dropdown">
                                            <a class="dropdown-item" href="<?= \App\Core\Lang::url('/compte') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.account')) ?></a>
                                            <a class="dropdown-item" href="<?= \App\Core\Lang::url('/compte/commandes') ?>"><?= htmlspecialchars(\App\Core\Lang::t('account.orders_title')) ?></a>
                                            <form method="post" action="<?= \App\Core\Lang::url('/compte/deconnexion') ?>">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                                <button type="submit" class="dropdown-item"><?= htmlspecialchars(\App\Core\Lang::t('nav.logout')) ?></button>
                                            </form>
                                        </div>
                                    </details>
                                <?php endif; ?>
                            </li>
                            <li class="header-action-item">
                                <a href="<?= \App\Core\Lang::url('/panier') ?>" class="js-cart-badge-link header-action-trigger" data-control-tooltip aria-label="<?= htmlspecialchars(\App\Core\Lang::t('cart.title')) ?>"><img src="/assets/images/icon-cart-primary.svg" alt="">
                                <?php $cartCount = \App\Services\CartService::peekCount(); ?>
                                <?php if ($cartCount > 0): ?>
                                <span class="header-action-count js-cart-badge"><?= $cartCount ?></span>
                                <?php endif; ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- Header Action Details End -->
                </div>
                <!-- Topbar Content Box End -->
            </div>
        </div>
    </div>
    <!-- Topbar Section End -->

    <!-- Header Start -->
	<header class="main-header">
		<div class="header-sticky">
			<nav class="navbar navbar-expand-lg">
                <div class="container">
                    <!-- Logo Start -->
                    <a class="navbar-brand" href="<?= \App\Core\Lang::url('/') ?>">
                        <img src="/assets/images/logo-dg.png?v=2" alt="The Grace Collections by D&amp;G">
                    </a>
                    <!-- Logo End -->

                    <!-- Main Menu Start -->
                    <div class="main-menu">
                        <!-- Navbar Collapse Start -->
                        <div class="collapse navbar-collapse">
                            <div class="nav-menu-wrapper">
                                <ul class="navbar-nav mr-auto" id="menu">
                                    <?php foreach (\App\Models\StoreNavigation::links('menu') as $menuLink): ?>
                                    <li class="nav-item<?= !empty($menuLink['mega']) ? ' mega-menu submenu position-static' : '' ?>">
                                        <a class="nav-link" href="<?= htmlspecialchars(\App\Models\StoreNavigation::href($menuLink['url'])) ?>"><?= htmlspecialchars($menuLink['label']) ?></a>
                                        <?php if (!empty($menuLink['mega'])): ?>
                                        <!-- Dropdown Menu Start -->
                                        <ul class="dropdown-menu">
                                            <!-- Mega Menu Box Start -->
                                            <li class="mega-menu-box">
                                                <?php $megaLinks = \App\Models\StoreNavigation::links('mega'); ?>
                                                <div class="mega-menu-links-box">
                                                    <!-- Mega Menu Link Start -->
                                                    <div class="mega-menu-link">
                                                        <h2><?= htmlspecialchars(\App\Core\Lang::t('nav.shop_by_category')) ?></h2>
                                                        <ul>
                                                            <?php foreach ($megaLinks as $link): ?>
                                                            <li><a href="<?= htmlspecialchars(\App\Models\StoreNavigation::href($link['url'])) ?>"><?= htmlspecialchars($link['label']) ?></a></li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    </div>
                                                    <!-- Mega Menu Link End -->
                                                </div>

                                                <!-- Mega Menu Items List Start -->
                                                <div class="mega-menu-items-list">
                                                    <?php
                                                        $megaMenuHighlights = [
                                                            ['slug' => 'cuisine-table', 'image' => '/assets/images/products/7-8-piece-gold-stainless-steel-serving-cutlery-set-salad-servers-forks-spoons/1.jpg'],
                                                            ['slug' => 'maison-decoration', 'image' => '/assets/images/products/torc-candle-luxury-collection-diffuser-900ml/1.jpg'],
                                                            ['slug' => 'epicerie', 'image' => '/assets/images/products/snickers-chocolate-bars-48g-48-units-100-cocoa/1.jpg'],
                                                        ];
                                                    ?>
                                                    <?php foreach ($megaMenuHighlights as $highlight): ?>
                                                    <?php if (!in_array('/boutique?categorie=' . $highlight['slug'], array_column($megaLinks, 'url'), true)) continue; ?>
                                                    <!-- Mega Menu Item Start -->
                                                    <div class="mega-menu-item">
                                                        <!-- Mega Menu Item Image Start -->
                                                        <div class="mega-menu-item-image">
                                                            <a href="<?= \App\Core\Lang::url('/boutique') ?>?categorie=<?= $highlight['slug'] ?>" data-cursor-text="View">
                                                                <figure class="image-anime">
                                                                    <img src="<?= $highlight['image'] ?>" alt="">
                                                                </figure>
                                                            </a>
                                                        </div>
                                                        <!-- Mega Menu Item Image End -->

                                                        <!-- Mega Menu Item Content Start -->
                                                        <div class="mega-menu-item-content">
                                                            <h2><a href="<?= \App\Core\Lang::url('/boutique') ?>?categorie=<?= $highlight['slug'] ?>"><?= htmlspecialchars(\App\Core\Lang::t('category.' . $highlight['slug'])) ?></a></h2>
                                                            <p><?= htmlspecialchars(\App\Core\Lang::t('category.' . $highlight['slug'] . '.blurb')) ?></p>
                                                        </div>
                                                        <!-- Mega Menu Item Content End -->
                                                    </div>
                                                    <!-- Mega Menu Item End -->
                                                    <?php endforeach; ?>
                                                </div>
                                                <!-- Mega Menu Items List End -->
                                            </li>
                                            <!-- Mega Menu Box End -->
                                        </ul>
                                        <!-- Dropdown Menu End -->
                                        <?php endif; ?>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        <div class="navbar-toggle"></div>
                        <!-- Navbar Collapse End -->
                    </div>
                    <!-- Main Menu End -->
                    <button class="btn language-trigger" type="button" data-bs-toggle="modal" data-bs-target="#languageSelector"
                            aria-haspopup="dialog" aria-controls="languageSelector"
                            data-control-tooltip aria-label="<?= htmlspecialchars(\App\Core\Lang::t('nav.choose_language')) ?>">
                        <span><?= htmlspecialchars(\App\Core\Lang::t('nav.language')) ?></span>
                        <i class="fa-solid fa-globe" aria-hidden="true"></i>
                    </button>
                </div>
            </nav>
			<div class="responsive-menu"></div>
		</div>
	</header>
	<!-- Header End -->

    <?php
    $languagePath = \App\Core\Lang::canonicalPath(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $languageQuery = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_QUERY);
    ?>
    <div class="modal fade language-modal" id="languageSelector" tabindex="-1" aria-labelledby="languageSelectorTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="languageSelectorTitle"><?= htmlspecialchars(\App\Core\Lang::t('nav.choose_language')) ?></h2>
                    <button type="button" class="language-close" data-bs-dismiss="modal" aria-label="<?= \App\Core\Lang::current() === 'fr' ? 'Fermer' : 'Close' ?>">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="modal-body language-options">
                    <?php foreach (['en' => 'English', 'fr' => 'Français'] as $language => $label): ?>
                        <?php $isCurrentLanguage = \App\Core\Lang::current() === $language; ?>
                        <a class="language-option"
                           href="<?= htmlspecialchars(\App\Core\Lang::switchUrl($languagePath, $language) . ($languageQuery ? '?' . $languageQuery : '')) ?>"
                           lang="<?= $language ?>" hreflang="<?= $language ?>"<?= $isCurrentLanguage ? ' aria-current="true"' : '' ?>>
                            <img src="/assets/images/flag-<?= $language === 'en' ? 'gb' : 'fr' ?>.svg" alt="" width="26" height="19">
                            <span><?= $label ?></span>
                            <?php if ($isCurrentLanguage): ?><i class="fa-solid fa-check" aria-hidden="true"></i><?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

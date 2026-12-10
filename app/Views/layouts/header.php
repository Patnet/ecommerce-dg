    <!-- Preloader Start -->
	<div class="preloader">
		<div class="loading-container">
			<div class="loading"></div>
			<div id="loading-icon"><img src="/assets/images/loader.svg" alt=""></div>
		</div>
	</div>
	<!-- Preloader End -->

    <!-- Topbar Section Start -->
    <div class="topbar light-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-3 col-7">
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
                        <p><?= htmlspecialchars(\App\Core\Lang::t('topbar.message')) ?> <a href="<?= \App\Core\Lang::url('/boutique') ?>"><?= htmlspecialchars(\App\Core\Lang::t('topbar.cta')) ?></a></p>
                    </div>
                    <!-- Topbar Info Content End -->
                </div>

                <div class="col-lg-3 col-5">
                    <!-- Header Action Details Start -->
                    <div class="header-action-details">
                        <ul>
                            <li class="lang-switch-item">
                                <?php $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; ?>
                                <div class="lang-flags">
                                    <a href="<?= htmlspecialchars(\App\Core\Lang::switchUrl($currentPath, 'en')) ?>" class="lang-flag<?= \App\Core\Lang::current() === 'en' ? ' active' : '' ?>" aria-label="English" title="English">
                                        <img src="/assets/images/flag-gb.svg" alt="English">
                                    </a>
                                    <a href="<?= htmlspecialchars(\App\Core\Lang::switchUrl($currentPath, 'fr')) ?>" class="lang-flag<?= \App\Core\Lang::current() === 'fr' ? ' active' : '' ?>" aria-label="Français" title="Français">
                                        <img src="/assets/images/flag-fr.svg" alt="Français">
                                    </a>
                                </div>
                            </li>
                            <li>
                                <button type="button" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                    <img src="/assets/images/icon-search-primary.svg" alt="">
                                </button>
                                <div class="modal fade" id="exampleModal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                            <div class="modal-search-form">
                                                <input type="text" name="search" class="form-control" id="search" placeholder="Search Your Product">
                                                <button type="submit" class="modal-search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="header-action-item">
                                <a href="<?= \App\Core\Lang::url('/compte/liste-envies') ?>" class="js-wishlist-badge-link"><img src="/assets/images/icon-wishlist-primary.svg" alt="">
                                <?php $currentUser = \App\Core\Auth::user(); ?>
                                <?php if ($currentUser !== null): $wishlistCount = \App\Models\Wishlist::countForUser((int) $currentUser['id']); ?>
                                <?php if ($wishlistCount > 0): ?>
                                <span class="header-action-count js-wishlist-badge"><?= $wishlistCount ?></span>
                                <?php endif; ?>
                                <?php endif; ?>
                                </a>
                            </li>
                            <li><a href="<?= \App\Core\Lang::url('/compte') ?>"><img src="/assets/images/icon-user-primary.svg" alt=""></a></li>
                            <li class="header-action-item">
                                <a href="<?= \App\Core\Lang::url('/panier') ?>" class="js-cart-badge-link"><img src="/assets/images/icon-cart-primary.svg" alt="">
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
                        <img src="/assets/images/logo-dg.png" alt="The Grace Collections by D&amp;G">
                    </a>
                    <!-- Logo End -->

                    <!-- Main Menu Start -->
                    <div class="main-menu">
                        <!-- Navbar Collapse Start -->
                        <div class="collapse navbar-collapse">
                            <div class="nav-menu-wrapper">
                                <ul class="navbar-nav mr-auto" id="menu">
                                    <li class="nav-item"><a class="nav-link" href="<?= \App\Core\Lang::url('/') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.home')) ?></a></li>
                                    <li class="nav-item mega-menu submenu position-static">
                                        <a class="nav-link" href="<?= \App\Core\Lang::url('/boutique') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.shop')) ?></a>
                                        <!-- Dropdown Menu Start -->
                                        <ul class="dropdown-menu">
                                            <!-- Mega Menu Box Start -->
                                            <li class="mega-menu-box">
                                                <?php $categories = \App\Models\Category::tree(); ?>
                                                <div class="mega-menu-links-box">
                                                    <!-- Mega Menu Link Start -->
                                                    <div class="mega-menu-link">
                                                        <h2><?= htmlspecialchars(\App\Core\Lang::t('nav.shop_by_category')) ?></h2>
                                                        <ul>
                                                            <?php foreach ($categories as $category): ?>
                                                            <li><a href="<?= \App\Core\Lang::url('/boutique') ?>?categorie=<?= urlencode($category['slug']) ?>"><?= htmlspecialchars(\App\Core\Lang::t('category.' . $category['slug'])) ?></a></li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    </div>
                                                    <!-- Mega Menu Link End -->
                                                </div>

                                                <!-- Mega Menu Items List Start -->
                                                <div class="mega-menu-items-list">
                                                    <!-- Mega Menu Item Start -->
                                                    <div class="mega-menu-item">
                                                        <!-- Mega Menu Item Image Start -->
                                                        <div class="mega-menu-item-image">
                                                            <a href="<?= \App\Core\Lang::url('/boutique') ?>?categorie=cuisine-table" data-cursor-text="View">
                                                                <figure class="image-anime">
                                                                    <img src="/assets/images/mega-menu-item-image-1.jpg" alt="">
                                                                </figure>
                                                            </a>
                                                        </div>
                                                        <!-- Mega Menu Item Image End -->

                                                        <!-- Mega Menu Item Content Start -->
                                                        <div class="mega-menu-item-content">
                                                            <h2><a href="<?= \App\Core\Lang::url('/boutique') ?>?categorie=cuisine-table"><?= htmlspecialchars(\App\Core\Lang::t('category.cuisine-table')) ?></a></h2>
                                                            <p><?= htmlspecialchars(\App\Core\Lang::t('category.cuisine-table.blurb')) ?></p>
                                                        </div>
                                                        <!-- Mega Menu Item Content End -->
                                                    </div>
                                                    <!-- Mega Menu Item End -->

                                                    <!-- Mega Menu Item Start -->
                                                    <div class="mega-menu-item">
                                                        <!-- Mega Menu Item Image Start -->
                                                        <div class="mega-menu-item-image">
                                                            <a href="<?= \App\Core\Lang::url('/boutique') ?>?categorie=maison-decoration" data-cursor-text="View">
                                                                <figure class="image-anime">
                                                                    <img src="/assets/images/mega-menu-item-image-2.jpg" alt="">
                                                                </figure>
                                                            </a>
                                                        </div>
                                                        <!-- Mega Menu Item Image End -->

                                                        <!-- Mega Menu Item Content Start -->
                                                        <div class="mega-menu-item-content">
                                                            <h2><a href="<?= \App\Core\Lang::url('/boutique') ?>?categorie=maison-decoration"><?= htmlspecialchars(\App\Core\Lang::t('category.maison-decoration')) ?></a></h2>
                                                            <p><?= htmlspecialchars(\App\Core\Lang::t('category.maison-decoration.blurb')) ?></p>
                                                        </div>
                                                        <!-- Mega Menu Item Content End -->
                                                    </div>
                                                    <!-- Mega Menu Item End -->

                                                    <!-- Mega Menu Item Start -->
                                                    <div class="mega-menu-item big-offer-box">
                                                        <!-- Mega Menu Item Image Start -->
                                                        <div class="mega-menu-item-image">
                                                            <figure>
                                                                <img src="/assets/images/mega-menu-item-image-3.jpg" alt="">
                                                            </figure>
                                                        </div>
                                                        <!-- Mega Menu Item Image End -->

                                                        <!-- Mega Menu Item Content Start -->
                                                        <div class="mega-menu-item-content">
                                                            <span>-<?= htmlspecialchars(\App\Core\Lang::t('nav.special_offer')) ?>-</span>
                                                            <h2><?= htmlspecialchars(\App\Core\Lang::t('nav.big_sale')) ?></h2>
                                                            <h3><?= htmlspecialchars(\App\Core\Lang::t('nav.big_sale_discount')) ?></h3>
                                                        </div>
                                                        <!-- Mega Menu Item Content End -->
                                                    </div>
                                                    <!-- Mega Menu Item End -->
                                                </div>
                                                <!-- Mega Menu Items List End -->
                                            </li>
                                            <!-- Mega Menu Box End -->
                                        </ul>
                                        <!-- Dropdown Menu End -->
                                    </li>
                                    <li class="nav-item"><a class="nav-link" href="<?= \App\Core\Lang::url('/boutique') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.best_sellers')) ?></a></li>
                                    <li class="nav-item"><a class="nav-link" href="<?= \App\Core\Lang::url('/blog') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.blog')) ?></a></li>
                                    <li class="nav-item"><a class="nav-link" href="<?= \App\Core\Lang::url('/a-propos') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.about')) ?></a></li>
                                    <li class="nav-item"><a class="nav-link" href="<?= \App\Core\Lang::url('/contact') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.contact_us')) ?></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="navbar-toggle"></div>
                        <!-- Navbar Collapse End -->
                    </div>
                    <!-- Main Menu End -->
                </div>
            </nav>
			<div class="responsive-menu"></div>
		</div>
	</header>
	<!-- Header End -->

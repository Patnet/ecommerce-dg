<?php
/**
 * @var array $products
 * @var array $categories
 * @var string $selectedCategorySlug
 * @var string $selectedCategoryName
 * @var string $search
 * @var string $sort
 * @var int $currentPage
 * @var int $lastLoadedPage
 * @var int $totalPages
 * @var int $totalResults
 * @var array $wishlistedProductIds
 */
$selectedCategoryName = $selectedCategoryName ?? '';
$buildUrl = function (array $overrides) use ($selectedCategorySlug, $sort, $search) {
    $params = [
        'categorie' => $selectedCategorySlug !== '' ? $selectedCategorySlug : null,
        'q' => $search !== '' ? $search : null,
        'sort' => $sort !== 'default' ? $sort : null,
        'page' => null,
    ];
    $params = array_merge($params, $overrides);
    $params = array_filter($params, fn ($v) => $v !== null && $v !== '');

    return \App\Core\Lang::url('/boutique') . ($params === [] ? '' : '?' . http_build_query($params));
};
?>
    <header class="compact-page-heading">
        <div class="container">
            <h1><?= htmlspecialchars(\App\Core\Lang::t('nav.shop')) ?></h1>
            <nav aria-label="<?= htmlspecialchars(\App\Core\Lang::t('nav.breadcrumb')) ?>">
                <ol class="breadcrumb store-breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= \App\Core\Lang::url('/') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.home')) ?></a></li>
                    <li class="breadcrumb-item<?= $selectedCategoryName === '' ? ' active' : '' ?>" id="shop-breadcrumb-shop" tabindex="-1"<?= $selectedCategoryName === '' ? ' aria-current="page"' : '' ?>>
                        <a href="<?= \App\Core\Lang::url('/boutique') ?>"<?= $selectedCategoryName === '' ? ' hidden' : '' ?>><?= htmlspecialchars(\App\Core\Lang::t('nav.shop')) ?></a>
                        <span<?= $selectedCategoryName === '' ? '' : ' hidden' ?>><?= htmlspecialchars(\App\Core\Lang::t('nav.shop')) ?></span>
                    </li>
                    <li class="breadcrumb-item active" id="shop-breadcrumb-category" aria-current="page"<?= $selectedCategoryName === '' ? ' hidden' : '' ?>><?= htmlspecialchars($selectedCategoryName) ?></li>
                </ol>
            </nav>
        </div>
    </header>

    <!-- Page Products Section Start -->
    <div class="page-products">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-4">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar">
                        <button type="button" class="shop-filter-toggle" aria-expanded="false" aria-controls="shop-filter-panel" hidden>
                            <img src="/assets/images/icon-filter.svg" alt="">
                            <span><?= htmlspecialchars(\App\Core\Lang::t('shop.filter_toggle')) ?></span>
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div id="shop-filter-panel">
                            <!-- Page Category Filter Header Start -->
                            <div class="product-category-filter-header wow fadeInUp">
                                <div class="product-category-filter-title">
                                    <img src="/assets/images/icon-filter.svg" alt="">
                                    <h2><?= htmlspecialchars(\App\Core\Lang::t('shop.filter_by')) ?></h2>
                                </div>
                                <div class="product-category-filter-clear-btn" id="shop-clear-all" style="<?= $selectedCategorySlug !== '' ? '' : 'display:none' ?>">
                                    <a href="<?= \App\Core\Lang::url('/boutique') ?>"><?= htmlspecialchars(\App\Core\Lang::t('shop.clear_all')) ?></a>
                                </div>
                            </div>
                            <!-- Page Category Filter Header End -->

                            <!-- Product Category Item List Start -->
                            <div class="product-category-item-list">
                                <!-- Product Category Item Start -->
                                <div class="product-category-item wow fadeInUp" data-wow-delay="0.2s">
                                    <h2 class="product-category-item-title"><?= htmlspecialchars(\App\Core\Lang::t('nav.shop_by_category')) ?></h2>
                                    <ul>
                                        <?php foreach ($categories as $category): ?>
                                        <li>
                                            <input type="checkbox" class="shop-category-filter" id="cat-<?= htmlspecialchars($category['slug']) ?>" <?= $category['slug'] === $selectedCategorySlug ? 'checked' : '' ?> data-url-select="<?= htmlspecialchars($buildUrl(['categorie' => $category['slug']])) ?>" data-url-clear="<?= htmlspecialchars($buildUrl(['categorie' => null])) ?>">
                                            <label class="shop-category-label" for="cat-<?= htmlspecialchars($category['slug']) ?>">
                                                <span><?= htmlspecialchars(\App\Core\Lang::t('category.' . $category['slug'], $category['name'])) ?></span>
                                                <span class="shop-category-count">(<?= (int) $category['product_count'] ?>)</span>
                                            </label>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <!-- Product Category Item End -->
                            </div>
                            <!-- Product Category Item List End -->
                        </div>
                    </div>
                    <!-- Page Single Sidebar End -->
                </div>

                <div class="col-xl-9 col-lg-8">
                    <!-- Product item List Box Start -->
                    <?= \App\Core\View::render('partials/shop-results', [
                        'products' => $products,
                        'selectedCategorySlug' => $selectedCategorySlug,
                        'selectedCategoryName' => $selectedCategoryName,
                        'search' => $search,
                        'sort' => $sort,
                        'currentPage' => $currentPage,
                        'lastLoadedPage' => $lastLoadedPage,
                        'totalPages' => $totalPages,
                        'totalResults' => $totalResults,
                        'wishlistedProductIds' => $wishlistedProductIds,
                    ]) ?>
                    <!-- Product item List Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Products End -->

    <section class="shop-compare-dock" data-compare-url="<?= \App\Core\Lang::url('/comparer') ?>" hidden
             aria-label="<?= htmlspecialchars(\App\Core\Lang::t('compare.title')) ?>">
        <div class="shop-compare-summary">
            <strong><?= htmlspecialchars(\App\Core\Lang::t('compare.title')) ?></strong>
            <span class="shop-compare-count" aria-live="polite"></span>
            <span class="shop-compare-names"></span>
        </div>
        <div class="shop-compare-buttons">
            <button type="button" class="shop-compare-clear" data-confirm-removal="clearComparison"><?= htmlspecialchars(\App\Core\Lang::t('compare.clear')) ?></button>
            <a class="shop-compare-open" hidden>
                <span><?= htmlspecialchars(\App\Core\Lang::t('product.compare_tooltip')) ?></span>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </section>
    <script src="/assets/js/product-compare.js" defer></script>
    <?php require __DIR__ . '/../partials/shop-auth-modal.php'; ?>

    <!-- Shop filters: intercept sort/pagination/category clicks and refresh
         only the results box via fetch, so filtering never reloads the page. -->
    <script>
    (function () {
        var resultsBox = document.querySelector('.page-products');
        if (!resultsBox) {
            return;
        }

        var filterToggle = resultsBox.querySelector('.shop-filter-toggle');
        filterToggle.hidden = false;
        filterToggle.addEventListener('click', function () {
            var isOpen = filterToggle.getAttribute('aria-expanded') === 'true';
            filterToggle.setAttribute('aria-expanded', String(!isOpen));
        });

        var languageModal = document.getElementById('languageSelector');
        var scrollKey = 'shop-language-scroll';

        function languageDestination(option) {
            var destination = new URL(option.href);
            destination.search = window.location.search;
            destination.hash = '';
            return destination;
        }

        function readShopPosition() {
            var header = document.querySelector('header.main-header');
            var visibleTop = Math.max(0, header?.getBoundingClientRect().bottom ?? 0);
            var card = Array.from(resultsBox.querySelectorAll('.product-item[id]')).find(function (item) {
                var bounds = item.getBoundingClientRect();
                return bounds.bottom > visibleTop && bounds.top < window.innerHeight;
            });
            return {
                cardId: card?.id,
                offset: card?.getBoundingClientRect().top,
                scrollY: window.scrollY
            };
        }

        function restoreShopPosition(position) {
            window.requestAnimationFrame(function () {
                var card = position.cardId && document.getElementById(position.cardId);
                var top = card
                    ? window.scrollY + card.getBoundingClientRect().top - position.offset
                    : position.scrollY;
                window.scrollTo({ top, behavior: 'instant' });
            });
        }

        var languageScrollPosition;
        languageModal?.addEventListener('show.bs.modal', function () {
            languageScrollPosition = readShopPosition();
            languageModal.querySelectorAll('.language-option').forEach(function (option) {
                option.href = languageDestination(option).href;
            });
        });

        languageModal?.addEventListener('click', function (event) {
            var option = event.target.closest('.language-option');
            if (!option || event.defaultPrevented || event.button !== 0 ||
                event.metaKey || event.ctrlKey || event.shiftKey || event.altKey ||
                option.hasAttribute('aria-current') || !languageScrollPosition) {
                return;
            }

            var destination = languageDestination(option);
            try {
                sessionStorage.setItem(scrollKey, JSON.stringify({
                    ...languageScrollPosition,
                    destination: destination.pathname + destination.search
                }));
            } catch {
                if (languageScrollPosition.cardId) destination.hash = languageScrollPosition.cardId;
            }
            option.href = destination.href;
        });

        window.addEventListener('load', function () {
            var position;
            try {
                position = JSON.parse(sessionStorage.getItem(scrollKey));
                sessionStorage.removeItem(scrollKey);
            } catch {
                return;
            }

            if (position?.destination !== window.location.pathname + window.location.search) {
                return;
            }

            restoreShopPosition(position);
        }, { once: true });

        window.addEventListener('pageshow', function (event) {
            var position = history.state?.shopPosition;
            if (position && (event.persisted || performance.getEntriesByType('navigation')[0]?.type === 'back_forward')) {
                restoreShopPosition(position);
            }
        });

        function toFragmentUrl(url) {
            var fragment = new URL(url, window.location.href);
            return fragment.pathname + '/resultats' + fragment.search;
        }

        var activeRequest;
        var renderedShopUrl = window.location.pathname + window.location.search;

        var shopCrumb = document.getElementById('shop-breadcrumb-shop');
        var categoryCrumb = document.getElementById('shop-breadcrumb-category');

        function updateFilters(results) {
            var category = results.dataset.categorySlug;
            var hasCategory = category !== '';
            shopCrumb.querySelector('a').hidden = !hasCategory;
            shopCrumb.querySelector('span').hidden = hasCategory;
            shopCrumb.classList.toggle('active', !hasCategory);
            if (hasCategory) {
                shopCrumb.removeAttribute('aria-current');
            } else {
                shopCrumb.setAttribute('aria-current', 'page');
            }
            categoryCrumb.textContent = results.dataset.categoryName;
            categoryCrumb.hidden = !hasCategory;

            document.getElementById('shop-clear-all').style.display = category ? '' : 'none';
            document.querySelectorAll('.shop-category-filter').forEach(function (checkbox) {
                checkbox.checked = checkbox.id === 'cat-' + category;
            });
        }

        function appendProducts(current, next) {
            var list = current.querySelector('.product-item-list');
            var ids = new Set(Array.from(list.children, function (card) { return card.dataset.productId; }));
            var cards = Array.from(next.querySelectorAll('.product-item-list > .product-item')).filter(function (card) {
                return !ids.has(card.dataset.productId);
            });
            list.append(...cards);
            current.querySelector('.shop-load-more').replaceWith(next.querySelector('.shop-load-more'));
            list.querySelectorAll('[data-shop-product-link]').forEach(function (link) {
                var productUrl = new URL(link.href);
                productUrl.searchParams.set('shop_page', current.dataset.page);
                productUrl.searchParams.set('shop_through', next.dataset.lastPage);
                link.href = productUrl.pathname + productUrl.search + productUrl.hash;
            });
            var shopUrl = new URL(window.location.href);
            shopUrl.searchParams.set('through', next.dataset.lastPage);
            shopUrl.hash = '';
            history.replaceState(history.state, '', shopUrl);
            renderedShopUrl = shopUrl.pathname + shopUrl.search;
            cards[0]?.querySelector('.product-item-image a')?.focus({ preventScroll: true });
        }

        async function loadResults(url, { append = false, pushState = true, showTransition = false } = {}) {
            activeRequest?.abort();
            var controller = new AbortController();
            activeRequest = controller;
            var root = document.documentElement;
            root.classList.toggle('is-shop-sorting', showTransition);
            var transition = showTransition ? new Promise(function (resolve) {
                window.setTimeout(resolve, 320);
            }) : null;

            try {
                var response = await fetch(toFragmentUrl(url), { signal: controller.signal });
                if (!response.ok) {
                    throw new Error();
                }
                var fragment = new DOMParser().parseFromString(await response.text(), 'text/html');
                var next = fragment.querySelector('.product-item-list-box');
                if (!next) {
                    throw new Error();
                }
                await transition;
                if (controller.signal.aborted) {
                    return;
                }
                var current = document.querySelector('.product-item-list-box');
                if (append) {
                    appendProducts(current, next);
                    return;
                }
                current.replaceWith(next);
                updateFilters(next);
                if (pushState) {
                    history.pushState({}, '', url);
                }
                renderedShopUrl = window.location.pathname + window.location.search;
            } catch (error) {
                if (!controller.signal.aborted) {
                    window.location.assign(url);
                }
            } finally {
                if (activeRequest === controller) {
                    root.classList.remove('is-shop-sorting');
                }
            }
        }

        function handleShopLink(event) {
            if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
                return;
            }

            var productLink = event.target.closest('[data-shop-product-link]');
            if (productLink && !productLink.hasAttribute('data-bs-toggle')) {
                history.replaceState({ ...history.state, shopPosition: readShopPosition() }, '');
                return;
            }

            var link = event.target.closest('.shop-pagination a, .shop-load-more a, #shop-clear-all a, #shop-breadcrumb-shop a');
            if (!link) return;
            event.preventDefault();
            if (link.getAttribute('aria-disabled') === 'true') {
                return;
            }
            var append = Boolean(link.closest('.shop-load-more'));
            var stop = append ? window.ctaPending?.start(link) : null;
            if (append) {
                link.setAttribute('aria-disabled', 'true');
            }
            loadResults(link.href, { append }).finally(function () {
                stop?.();
                link.removeAttribute('aria-disabled');
                if (shopCrumb.contains(link) && link.hidden) {
                    shopCrumb.focus();
                }
            });
        }

        resultsBox.addEventListener('click', handleShopLink);
        shopCrumb.addEventListener('click', handleShopLink);

        resultsBox.addEventListener('change', function (e) {
            if (e.target && e.target.id === 'sorting_list') {
                loadResults(e.target.value, { showTransition: true });
            }
        });

        document.querySelectorAll('.shop-category-filter').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                document.querySelectorAll('.shop-category-filter').forEach(function (other) {
                    if (other !== checkbox) {
                        other.checked = false;
                    }
                });
                var url = checkbox.checked ? checkbox.dataset.urlSelect : checkbox.dataset.urlClear;
                loadResults(url);
            });
        });

        window.addEventListener('popstate', async function (event) {
            if (renderedShopUrl !== window.location.pathname + window.location.search) {
                var destination = window.location.href;
                await loadResults(destination, { pushState: false });
                if (event.state?.shopPosition && destination === window.location.href) {
                    restoreShopPosition(event.state.shopPosition);
                }
            }
        });
    })();
    </script>

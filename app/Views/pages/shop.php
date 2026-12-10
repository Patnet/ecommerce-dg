<?php
/**
 * @var array $products
 * @var array $categories
 * @var string $selectedCategorySlug
 * @var string $sort
 * @var int $currentPage
 * @var int $totalPages
 * @var int $totalResults
 * @var array $wishlistedProductIds
 */
$buildUrl = function (array $overrides) use ($selectedCategorySlug, $sort) {
    $params = [
        'categorie' => $selectedCategorySlug !== '' ? $selectedCategorySlug : null,
        'sort' => $sort !== 'default' ? $sort : null,
        'page' => null,
    ];
    $params = array_merge($params, $overrides);
    $params = array_filter($params, fn ($v) => $v !== null && $v !== '');

    return \App\Core\Lang::url('/boutique') . ($params === [] ? '' : '?' . http_build_query($params));
};
?>
    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('nav.shop')) ?></h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= \App\Core\Lang::url('/') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.home')) ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars(\App\Core\Lang::t('nav.shop')) ?></li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Products Section Start -->
    <div class="page-products">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-4">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar">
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
                                        <label for="cat-<?= htmlspecialchars($category['slug']) ?>"><?= htmlspecialchars(\App\Core\Lang::t('category.' . $category['slug'])) ?></label>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <!-- Product Category Item End -->
                        </div>
                        <!-- Product Category Item List End -->
                    </div>
                    <!-- Page Single Sidebar End -->
                </div>

                <div class="col-xl-9 col-lg-8">
                    <!-- Product item List Box Start -->
                    <?= \App\Core\View::render('partials/shop-results', [
                        'products' => $products,
                        'selectedCategorySlug' => $selectedCategorySlug,
                        'sort' => $sort,
                        'currentPage' => $currentPage,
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

    <!-- Shop filters: intercept sort/pagination/category clicks and refresh
         only the results box via fetch, so filtering never reloads the page. -->
    <script>
    (function () {
        var resultsBox = document.querySelector('.page-products');
        if (!resultsBox) {
            return;
        }

        function toFragmentUrl(url) {
            return url.replace(/\/boutique(\?|$)/, '/boutique/resultats$1');
        }

        function updateClearAllVisibility(url) {
            var clearAll = document.getElementById('shop-clear-all');
            if (!clearAll) {
                return;
            }
            var hasCategory = /(\?|&)categorie=/.test(url);
            clearAll.style.display = hasCategory ? '' : 'none';
        }

        function loadResults(url, pushState) {
            fetch(toFragmentUrl(url))
                .then(function (response) { return response.text(); })
                .then(function (html) {
                    var current = document.querySelector('.product-item-list-box');
                    if (!current) {
                        return;
                    }
                    var temp = document.createElement('div');
                    temp.innerHTML = html;
                    var next = temp.querySelector('.product-item-list-box');
                    if (next) {
                        current.replaceWith(next);
                    }
                    updateClearAllVisibility(url);
                    if (pushState) {
                        history.pushState({}, '', url);
                    }
                });
        }

        resultsBox.addEventListener('click', function (e) {
            var link = e.target.closest('.page-pagination a');
            if (link) {
                e.preventDefault();
                loadResults(link.getAttribute('href'), true);
                return;
            }

            var clearLink = e.target.closest('#shop-clear-all a');
            if (clearLink) {
                e.preventDefault();
                document.querySelectorAll('.shop-category-filter').forEach(function (cb) {
                    cb.checked = false;
                });
                loadResults(clearLink.getAttribute('href'), true);
            }
        });

        resultsBox.addEventListener('change', function (e) {
            if (e.target && e.target.id === 'sorting_list') {
                loadResults(e.target.value, true);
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
                loadResults(url, true);
            });
        });

        window.addEventListener('popstate', function () {
            loadResults(window.location.href, false);
        });
    })();
    </script>

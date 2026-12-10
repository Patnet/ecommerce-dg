<?php
/**
 * @var array $products
 * @var array $categories
 * @var string $selectedCategorySlug
 * @var string $sort
 * @var int $currentPage
 * @var int $totalPages
 * @var int $totalResults
 */
$currentUser = \App\Core\Auth::user();
$wishlistedProductIds = $currentUser !== null
    ? array_column(\App\Models\Wishlist::forUser((int) $currentUser['id']), 'id')
    : [];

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
                            <?php if ($selectedCategorySlug !== ''): ?>
                            <div class="product-category-filter-clear-btn">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>"><?= htmlspecialchars(\App\Core\Lang::t('shop.clear_all')) ?></a>
                            </div>
                            <?php endif; ?>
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
                                        <input type="checkbox" id="cat-<?= htmlspecialchars($category['slug']) ?>" <?= $category['slug'] === $selectedCategorySlug ? 'checked' : '' ?> onclick="window.location.href='<?= htmlspecialchars($buildUrl($category['slug'] === $selectedCategorySlug ? ['categorie' => null] : ['categorie' => $category['slug']])) ?>'">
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
                    <div class="product-item-list-box">
                        <!-- Product Category Filter Header Start -->
                        <div class="product-category-filter-header wow fadeInUp">
                            <div class="product-category-filter-title">
                                <h2><?= htmlspecialchars(sprintf(\App\Core\Lang::t('shop.showing_results'), $totalResults)) ?></h2>
                            </div>
                            <div class="product-category-result-info">
                                <div class="product-category-sorting-list">
                                    <select name="sorting_list" class="form-control form-select" id="sorting_list" onchange="window.location.href=this.value">
                                        <option value="<?= htmlspecialchars($buildUrl(['sort' => null])) ?>" <?= $sort === 'default' ? 'selected' : '' ?>><?= htmlspecialchars(\App\Core\Lang::t('shop.sort_default')) ?></option>
                                        <option value="<?= htmlspecialchars($buildUrl(['sort' => 'price_asc'])) ?>" <?= $sort === 'price_asc' ? 'selected' : '' ?>><?= htmlspecialchars(\App\Core\Lang::t('shop.sort_price_asc')) ?></option>
                                        <option value="<?= htmlspecialchars($buildUrl(['sort' => 'price_desc'])) ?>" <?= $sort === 'price_desc' ? 'selected' : '' ?>><?= htmlspecialchars(\App\Core\Lang::t('shop.sort_price_desc')) ?></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <!-- Product Category Filter Header End -->

                        <?php if ($products === []): ?>
                        <p class="wow fadeInUp"><?= htmlspecialchars(\App\Core\Lang::t('shop.empty')) ?></p>
                        <?php else: ?>
                        <!-- Products Item List Start -->
                        <div class="product-item-list">
                            <?php foreach ($products as $index => $product): ?>
                            <?php
                                $productUrl = \App\Core\Lang::url('/produit/' . $product['slug']);
                                $displayPriceCents = $product['sale_price_cents'] ?? $product['price_cents'];
                                $image = \App\Models\ProductImage::forProduct((int) $product['id'])[0]['url'] ?? '/assets/images/product-image-1.jpg';
                                $reviews = \App\Models\Product::approvedReviews((int) $product['id']);
                                $averageRating = $reviews === [] ? 5 : (int) round(array_sum(array_column($reviews, 'rating')) / count($reviews));
                            ?>
                            <!-- Product Item Start -->
                            <div class="product-item wow fadeInUp" data-wow-delay="<?= ($index % 9) * 0.2 ?>s">
                                <div class="product-item-header">
                                    <div class="product-item-image">
                                        <a href="<?= $productUrl ?>">
                                            <figure>
                                                <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                            </figure>
                                        </a>
                                    </div>
                                    <div class="product-item-action">
                                        <ul>
                                            <li>
                                                <form method="post" action="<?= \App\Core\Lang::url('/compte/liste-envies/basculer') ?>">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                                    <input type="hidden" name="redirect" value="<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? \App\Core\Lang::url('/boutique')) ?>">
                                                    <button type="submit" class="<?= in_array($product['id'], $wishlistedProductIds, true) ? 'active' : '' ?>"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></button>
                                                </form>
                                            </li>
                                            <li><a href="<?= $productUrl ?>"><img src="/assets/images/icon-preview-primary.svg" alt=""></a></li>
                                            <li><a href="<?= $productUrl ?>"><img src="/assets/images/icon-cart-primary.svg" alt=""></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="product-item-content">
                                    <span class="product-item-rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fa-solid fa-star<?= $i > $averageRating ? '-o' : '' ?>"></i>
                                        <?php endfor; ?>
                                    </span>
                                    <h2 class="product-item-title"><a href="<?= $productUrl ?>"><?= htmlspecialchars($product['name']) ?></a></h2>
                                    <h3>
                                        £<?= number_format($displayPriceCents / 100, 2) ?>
                                        <?php if ($product['sale_price_cents'] !== null): ?>
                                        <span>£<?= number_format($product['price_cents'] / 100, 2) ?></span>
                                        <?php endif; ?>
                                    </h3>
                                </div>
                            </div>
                            <!-- Product Item End -->
                            <?php endforeach; ?>
                        </div>
                        <!-- Products Item List End -->
                        <?php endif; ?>

                        <?php if ($totalPages > 1): ?>
                        <!-- Page Pagination Start -->
                        <div class="page-pagination wow fadeInUp" data-wow-delay="0.4s">
                            <ul class="pagination">
                                <?php if ($currentPage > 1): ?>
                                <li><a href="<?= htmlspecialchars($buildUrl(['page' => $currentPage - 1])) ?>"><i class="fa-solid fa-angle-left"></i></a></li>
                                <?php endif; ?>
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="<?= $i === $currentPage ? 'active' : '' ?>"><a href="<?= htmlspecialchars($buildUrl(['page' => $i])) ?>"><?= $i ?></a></li>
                                <?php endfor; ?>
                                <?php if ($currentPage < $totalPages): ?>
                                <li><a href="<?= htmlspecialchars($buildUrl(['page' => $currentPage + 1])) ?>"><i class="fa-solid fa-angle-right"></i></a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <!-- Page Pagination End -->
                        <?php endif; ?>
                    </div>
                    <!-- Product item List Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Products End -->

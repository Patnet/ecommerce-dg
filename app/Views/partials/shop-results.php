<?php
/**
 * @var array $products
 * @var array $categories (unused here, kept for interface symmetry with shop.php)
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
$wishlistRedirect = \App\Core\Lang::url('/boutique');
$wishlistedProductIds = array_map('intval', $wishlistedProductIds);
$shopGuest = !\App\Core\Auth::check();
$loginAttributes = $shopGuest ? ' data-bs-toggle="modal" data-bs-target="#shopLogin" aria-haspopup="dialog"' : '';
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
$productContext = http_build_query(array_filter([
    'shop_q' => $search !== '' ? $search : null,
    'shop_sort' => $sort !== 'default' ? $sort : null,
    'shop_page' => $currentPage,
    'shop_through' => $lastLoadedPage > $currentPage ? $lastLoadedPage : null,
    'shop_catalog' => $selectedCategorySlug === '' ? 1 : null,
]));
?>
<!-- Product item List Box Start -->
<div class="product-item-list-box"
     data-category-slug="<?= htmlspecialchars($selectedCategorySlug) ?>"
     data-category-name="<?= htmlspecialchars($selectedCategoryName) ?>"
     data-page="<?= $currentPage ?>" data-last-page="<?= $lastLoadedPage ?>">
    <!-- Product Category Filter Header Start -->
    <div class="product-category-filter-header">
        <div class="product-category-filter-title">
            <h2><?= htmlspecialchars(sprintf(\App\Core\Lang::t('shop.showing_results'), $totalResults)) ?></h2>
        </div>
        <div class="product-category-result-info">
            <?php if ($totalPages > 1 && $currentPage <= $totalPages): ?>
                <nav class="shop-pagination" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('shop.pagination')) ?>">
                    <ul>
                        <?php $previousPage = 0; ?>
                        <?php foreach (array_unique([1, ...range(max(1, $currentPage - 1), min($totalPages, $currentPage + 1)), $totalPages]) as $page): ?>
                            <?php if ($page > $previousPage + 1): ?><li aria-hidden="true">…</li><?php endif; ?>
                            <li>
                                <a href="<?= htmlspecialchars($buildUrl(['page' => $page])) ?>"
                                   aria-label="<?= htmlspecialchars(sprintf(\App\Core\Lang::t('shop.page_number'), $page)) ?>"
                                   <?= $page === $currentPage ? 'aria-current="page"' : '' ?>><?= $page ?></a>
                            </li>
                            <?php $previousPage = $page; ?>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            <?php endif; ?>
            <div class="product-category-sorting-list">
                <select name="sorting_list" class="form-control form-select" id="sorting_list">
                    <option value="<?= htmlspecialchars($buildUrl(['sort' => null])) ?>" <?= $sort === 'default' ? 'selected' : '' ?>><?= htmlspecialchars(\App\Core\Lang::t('shop.sort_default')) ?></option>
                    <option value="<?= htmlspecialchars($buildUrl(['sort' => 'price_asc'])) ?>" <?= $sort === 'price_asc' ? 'selected' : '' ?>><?= htmlspecialchars(\App\Core\Lang::t('shop.sort_price_asc')) ?></option>
                    <option value="<?= htmlspecialchars($buildUrl(['sort' => 'price_desc'])) ?>" <?= $sort === 'price_desc' ? 'selected' : '' ?>><?= htmlspecialchars(\App\Core\Lang::t('shop.sort_price_desc')) ?></option>
                </select>
            </div>
        </div>
    </div>
    <!-- Product Category Filter Header End -->
    <?php if ($search !== ''): ?>
        <p><?= htmlspecialchars(sprintf(\App\Core\Lang::t('shop.search_results_for'), $search)) ?>
            <a class="text-decoration-underline" href="<?= htmlspecialchars($buildUrl(['q' => null])) ?>"><?= htmlspecialchars(\App\Core\Lang::t('shop.clear_search')) ?></a>
        </p>
    <?php endif; ?>

    <?php if ($products === []): ?>
    <p class="wow fadeInUp"><?= htmlspecialchars(\App\Core\Lang::t('shop.empty')) ?></p>
    <?php else: ?>
    <!-- Products Item List Start -->
    <div class="product-item-list">
        <?php foreach ($products as $product): ?>
        <?php
            $productUrl = \App\Core\Lang::url('/produit/' . rawurlencode($product['slug']))
                . ($productContext === '' ? '' : '?' . $productContext);
            $displayPriceCents = $product['sale_price_cents'] ?? $product['price_cents'];
            $image = \App\Models\ProductImage::forProduct((int) $product['id'])[0]['url'] ?? '/assets/images/product-image-1.jpg';
            $reviews = \App\Models\Product::approvedReviews((int) $product['id']);
            $averageRating = $reviews === [] ? 5 : (int) round(array_sum(array_column($reviews, 'rating')) / count($reviews));
        ?>
        <!-- Product Item Start -->
        <div class="product-item" id="shop-product-<?= (int) $product['id'] ?>" data-product-id="<?= (int) $product['id'] ?>">
            <div class="product-item-header">
                <div class="product-item-image">
                    <a data-shop-product-link href="<?= htmlspecialchars($productUrl) ?>">
                        <figure>
                            <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        </figure>
                    </a>
                </div>
                <button type="button" class="shop-compare-toggle" data-compare-slug="<?= htmlspecialchars($product['slug']) ?>"
                        data-compare-name="<?= htmlspecialchars($product['name']) ?>"
                        aria-label="<?= htmlspecialchars(\App\Core\Lang::t('product.compare_tooltip') . ' · ' . $product['name']) ?>"
                        aria-pressed="false" title="<?= htmlspecialchars(\App\Core\Lang::t('product.compare_tooltip')) ?>">
                    <img src="/assets/images/icon-compare-primary.svg" alt="" width="22" height="22">
                </button>
                <?php require __DIR__ . '/product-card-actions.php'; ?>
            </div>
            <div class="product-item-content">
                <span class="product-item-rating">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="fa-solid fa-star<?= $i > $averageRating ? '-o' : '' ?>"></i>
                    <?php endfor; ?>
                </span>
                <h2 class="product-item-title"><a data-shop-product-link href="<?= htmlspecialchars($productUrl) ?>"><?= htmlspecialchars($product['name']) ?></a></h2>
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

    <div class="product-learn-more-btn shop-load-more"<?= $lastLoadedPage >= $totalPages ? ' hidden' : '' ?>>
        <?php if ($lastLoadedPage < $totalPages): ?>
            <a class="btn-default" href="<?= htmlspecialchars($buildUrl(['page' => $lastLoadedPage + 1])) ?>">
                <?= htmlspecialchars(\App\Core\Lang::t('shop.load_more')) ?>
            </a>
        <?php endif; ?>
    </div>
</div>
<!-- Product item List Box End -->

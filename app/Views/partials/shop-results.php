<?php
/**
 * @var array $products
 * @var array $categories (unused here, kept for interface symmetry with shop.php)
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
<!-- Product item List Box Start -->
<div class="product-item-list-box">
    <!-- Product Category Filter Header Start -->
    <div class="product-category-filter-header wow fadeInUp">
        <div class="product-category-filter-title">
            <h2><?= htmlspecialchars(sprintf(\App\Core\Lang::t('shop.showing_results'), $totalResults)) ?></h2>
        </div>
        <div class="product-category-result-info">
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
                    <?php
                        $isWishlisted = in_array($product['id'], $wishlistedProductIds, true);
                        $wishlistTooltipLabel = \App\Core\Lang::t($isWishlisted ? 'wishlist.remove_tooltip' : 'wishlist.add_tooltip');
                    ?>
                    <ul>
                        <li>
                            <?= tooltip($wishlistTooltipLabel, '<form method="post" class="js-ajax-wishlist" action="' . \App\Core\Lang::url('/compte/liste-envies/basculer') . '">
                                <input type="hidden" name="csrf_token" value="' . htmlspecialchars(\App\Core\Csrf::token()) . '">
                                <input type="hidden" name="product_id" value="' . (int) $product['id'] . '">
                                <input type="hidden" name="redirect" value="' . htmlspecialchars(\App\Core\Lang::url('/boutique')) . '">
                                <button type="submit" class="' . ($isWishlisted ? 'active' : '') . '"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></button>
                            </form>') ?>
                        </li>
                        <li><?= tooltip(\App\Core\Lang::t('product.quick_view_tooltip'), '<a href="' . $productUrl . '"><img src="/assets/images/icon-preview-primary.svg" alt=""></a>') ?></li>
                        <li><?= tooltip(\App\Core\Lang::t('product.view_product_tooltip'), '<a href="' . $productUrl . '"><img src="/assets/images/icon-cart-primary.svg" alt=""></a>') ?></li>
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

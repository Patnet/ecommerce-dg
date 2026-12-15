<?php
/**
 * @var array $product
 * @var array|null $category
 * @var string|null $categoryUrl
 * @var string $catalogUrl
 * @var array $images
 * @var array $variants
 * @var string|null $reviewAuthorName
 * @var array $reviews
 * @var array $relatedProducts
 */

$galleryImages = $images === [] ? [['url' => '/assets/images/product-image-1.jpg']] : $images;
$productGuest = !\App\Core\Auth::check();
$productLoginAttributes = $productGuest ? ' data-bs-toggle="modal" data-bs-target="#shopLogin" aria-haspopup="dialog"' : '';

$displayPriceCents = $product['sale_price_cents'] ?? $product['price_cents'];
$averageRating = $reviews === [] ? 5 : round(array_sum(array_column($reviews, 'rating')) / count($reviews));

$variantGroups = [];
foreach ($variants as $variant) {
    $variantGroups[$variant['name']][] = $variant;
}

$selectedVariant = \App\Models\ProductVariant::storefrontDefault($variants);
$soldOut = $selectedVariant !== null && (int) $selectedVariant['stock_qty'] <= 0;
$defaultCheckedVariantId = $selectedVariant === null || $soldOut ? null : (int) $selectedVariant['id'];
$displayPriceCents += (int) ($selectedVariant['price_delta_cents'] ?? 0);
$regularPriceCents = (int) $product['price_cents'] + (int) ($selectedVariant['price_delta_cents'] ?? 0);
require __DIR__ . '/../partials/product-structured-data.php';
?>
    <!-- Page Product Single Start -->
    <div class="page-product-single">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Product Single Content Start -->
                    <div class="page-product-single-content">
                        <!-- Product Single Breadcrumb List Start -->
                        <div class="product-single-breadcrumb-list">
                            <nav aria-label="<?= htmlspecialchars(\App\Core\Lang::t('nav.breadcrumb')) ?>">
                                <ol class="breadcrumb store-breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?= \App\Core\Lang::url('/') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.home')) ?></a></li>
                                    <li class="breadcrumb-item"><a href="<?= htmlspecialchars($catalogUrl) ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.shop')) ?></a></li>
                                    <?php if ($category !== null): ?>
                                        <li class="breadcrumb-item">
                                            <a href="<?= htmlspecialchars($categoryUrl) ?>"><?= htmlspecialchars(\App\Core\Lang::t('category.' . $category['slug'], $category['name'])) ?></a>
                                        </li>
                                    <?php endif; ?>
                                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
                                </ol>
                            </nav>
                        </div>
                        <!-- Product Single Breadcrumb List End -->

                        <!-- Product Single Info Box Start -->
                        <div class="product-single-info-box">
                            <section class="product-single-image-box" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('product.gallery')) ?>">
                                <div class="swiper product-single-image-item">
                                    <div class="swiper-wrapper">
                                        <?php foreach ($galleryImages as $image): ?>
                                            <div class="swiper-slide">
                                                <figure><img src="<?= htmlspecialchars($image['url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>"></figure>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if (count($galleryImages) > 1): ?>
                                        <button class="product-gallery-arrow product-gallery-prev" type="button" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('product.previous_photo')) ?>">
                                            <i class="fa-solid fa-angle-left" aria-hidden="true"></i>
                                        </button>
                                        <button class="product-gallery-arrow product-gallery-next" type="button" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('product.next_photo')) ?>">
                                            <i class="fa-solid fa-angle-right" aria-hidden="true"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                                <?php if (count($galleryImages) > 1): ?>
                                    <div class="product-gallery-thumbs">
                                        <?php foreach ($galleryImages as $index => $image): ?>
                                            <button type="button" data-gallery-index="<?= $index ?>"
                                                    aria-label="<?= htmlspecialchars(sprintf(\App\Core\Lang::t('product.photo_number'), $index + 1)) ?>"
                                                    aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>">
                                                <img src="<?= htmlspecialchars($image['url']) ?>" alt="" loading="lazy">
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </section>

                            <!-- Product Single Info Content Start -->
                            <div class="product-single-info-content">
                                <!-- Product Single title Start -->
                                <div class="product-single-title wow fadeInUp">
                                    <h1><?= htmlspecialchars($product['name']) ?></h1>
                                    <p><span class="product-single-rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fa-solid fa-star<?= $i > $averageRating ? '-o' : '' ?>"></i>
                                        <?php endfor; ?>
                                    </span><?= htmlspecialchars(sprintf(\App\Core\Lang::t('product.reviews_count'), count($reviews))) ?></p>
                                </div>
                                <!-- Product Single title End -->

                                <!-- Product Single Description Start -->
                                <div class="product-single-description wow fadeInUp" data-wow-delay="0.2s">
                                    <p><?= htmlspecialchars(mb_strimwidth(\App\Services\ProductDescription::plainText((string) $product['description']), 0, 280, '...')) ?></p>
                                </div>
                                <!-- Product Single Description End -->

                                <!-- Product Single Price Start -->
                                <div class="product-single-price wow fadeInUp" data-wow-delay="0.2s">
                                    <h2>
                                        <b class="product-current-price" data-product-price>£<?= number_format($displayPriceCents / 100, 2) ?></b>
                                        <?php if ($product['sale_price_cents'] !== null): ?>
                                        <sub data-product-regular-price>£<?= number_format($regularPriceCents / 100, 2) ?></sub>
                                        <?php endif; ?>
                                    </h2>
                                    <span><?= htmlspecialchars(\App\Core\Lang::t('product.tax_note')) ?></span>
                                </div>
                                <!-- Product Single Price End -->

                                <?php if ($soldOut): ?>
                                    <p class="product-stock-notice"><i class="fa-solid fa-box-open" aria-hidden="true"></i> <?= htmlspecialchars(\App\Core\Lang::t('product.sold_out_message')) ?></p>
                                <?php endif; ?>

                                <?php foreach ($variantGroups as $groupName => $options): ?>
                                <!-- Product Single Variant Group Start -->
                                <div class="product-single-finishing-types">
                                    <h3><?= htmlspecialchars($groupName) ?> :</h3>
                                    <ul>
                                        <?php foreach ($options as $option): ?>
                                        <li>
                                            <input type="radio" id="variant-<?= (int) $option['id'] ?>" name="variant_id" form="add-to-cart-form"
                                                   data-price-cents="<?= (int) ($product['sale_price_cents'] ?? $product['price_cents']) + (int) $option['price_delta_cents'] ?>"
                                                   data-regular-price-cents="<?= (int) $product['price_cents'] + (int) $option['price_delta_cents'] ?>" value="<?= (int) $option['id'] ?>" <?= (int) $option['id'] === $defaultCheckedVariantId ? 'checked' : '' ?> <?= $option['stock_qty'] <= 0 ? 'disabled' : '' ?>>
                                            <label for="variant-<?= (int) $option['id'] ?>"><?= htmlspecialchars($option['value']) ?><?= $option['stock_qty'] <= 0 ? ' ' . htmlspecialchars(\App\Core\Lang::t('product.out_of_stock')) : '' ?></label>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <!-- Product Single Variant Group End -->
                                <?php endforeach; ?>

                                <!-- Product Single Content Body Start -->
                                <div class="product-single-content-body">
                                    <?php if (!$soldOut): ?>
                                    <form id="add-to-cart-form" class="js-ajax-cart-add" method="post" action="<?= \App\Core\Lang::url('/panier/ajouter') ?>">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                        <input type="hidden" name="redirect" value="<?= htmlspecialchars(\App\Core\Lang::url('/produit/' . $product['slug'])) ?>">
                                        <div class="qty-box">
                                            <button type="button" class="qty-btn minus" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('product.quantity_less')) ?>"><i class="fa-solid fa-minus" aria-hidden="true"></i></button>
                                            <input type="text" class="qty-input" name="qty" value="01" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('account.quantity')) ?>" readonly>
                                            <button type="button" class="qty-btn plus" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('product.quantity_more')) ?>"><i class="fa-solid fa-plus" aria-hidden="true"></i></button>
                                        </div>
                                        <div class="product-single-content-btn">
                                            <button type="<?= $productGuest ? 'button' : 'submit' ?>"<?= $productLoginAttributes ?> class="btn-default btn-accent"><?= htmlspecialchars(\App\Core\Lang::t('product.add_to_cart')) ?></button>
                                        </div>
                                    </form>
                                    <?php endif; ?>
                                    <div class="product-single-action">
                                        <ul>
                                            <?php
                                                $isWishlisted = in_array($product['id'], $wishlistedProductIds, true);
                                                $wishlistTooltipLabel = \App\Core\Lang::t('wishlist.title');
                                            ?>
                                            <li>
                                                <?= tooltip($wishlistTooltipLabel, '<form method="post" class="js-ajax-wishlist" action="' . \App\Core\Lang::url('/compte/liste-envies/basculer') . '">
                                                    <input type="hidden" name="csrf_token" value="' . htmlspecialchars(\App\Core\Csrf::token()) . '">
                                                    <input type="hidden" name="product_id" value="' . (int) $product['id'] . '">
                                                    <input type="hidden" name="redirect" value="' . htmlspecialchars(\App\Core\Lang::url('/produit/' . $product['slug'])) . '">
                                                    <button type="' . ($productGuest ? 'button' : 'submit') . '" data-save-wishlist' . $productLoginAttributes . ' class="' . ($isWishlisted ? 'active' : '') . '" aria-label="' . htmlspecialchars($wishlistTooltipLabel) . '" aria-pressed="' . ($isWishlisted ? 'true' : 'false') . '"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></button>
                                                </form>') ?>
                                            </li>
                                            <?php if ($comparisonChoices !== []): ?>
                                            <li>
                                                <?php $compareLabel = \App\Core\Lang::t('product.compare_tooltip'); ?>
                                                <?= tooltip($compareLabel, '<button type="button" class="product-compare-trigger" data-bs-toggle="modal" data-bs-target="#productCompare" aria-haspopup="dialog" aria-label="'
                                                    . htmlspecialchars($compareLabel) . '"><img src="/assets/images/icon-compare-primary.svg" alt=""></button>') ?>
                                            </li>
                                            <?php endif; ?>
                                            <li><?= tooltip(\App\Core\Lang::t('whatsapp.tooltip'), '<a href="#" aria-label="' . htmlspecialchars(\App\Core\Lang::t('whatsapp.tooltip')) . '" data-bs-toggle="modal" data-bs-target="#whatsappModal"><i class="fa-brands fa-whatsapp"></i></a>') ?></li>
                                        </ul>
                                    </div>
                                </div>

                                <?php
                                $whatsappConfigured = \App\Services\WhatsAppService::make()->isConfigured();
                                $whatsappShareLink = \App\Services\WhatsAppService::shareLink($product);
                                ?>
                                <div class="modal fade whatsapp-modal" id="whatsappModal" tabindex="-1" aria-hidden="true" aria-labelledby="whatsappModalTitle">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h2 class="modal-title" id="whatsappModalTitle"><?= htmlspecialchars(\App\Core\Lang::t('whatsapp.modal_title')) ?></h2>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('shop.login_close')) ?>"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="whatsapp-modal-product"><strong><?= htmlspecialchars($product['name']) ?></strong></p>
                                                <?php if ($whatsappConfigured): ?>
                                                    <form method="post" class="js-ajax-whatsapp" data-error="<?= htmlspecialchars(\App\Core\Lang::t('whatsapp.fallback')) ?>" action="<?= \App\Core\Lang::url('/produit/whatsapp') ?>">
                                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                                        <div class="form-group">
                                                            <label for="whatsappSharePhone"><?= htmlspecialchars(\App\Core\Lang::t('whatsapp.phone_label')) ?></label>
                                                            <input type="tel" id="whatsappSharePhone" name="phone" placeholder="+44 7700 900123" autocomplete="off" maxlength="30" required>
                                                        </div>
                                                        <button type="submit" class="btn-default btn-accent w-100">
                                                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> <?= htmlspecialchars(\App\Core\Lang::t('whatsapp.submit')) ?>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                            <div class="modal-footer">
                                                <a class="btn-default<?= $whatsappConfigured ? '' : ' btn-accent' ?> w-100" href="<?= htmlspecialchars($whatsappShareLink) ?>" target="_blank" rel="noopener">
                                                    <?= htmlspecialchars(\App\Core\Lang::t('whatsapp.fallback_button')) ?>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Product Single Content Body End -->

                                <?php if (false): // Payment icons hidden for now, pending final decision (matches footer) ?>
                                <!-- Product Single Payment Method Start -->
                                <div class="product-single-payment-method wow fadeInUp" data-wow-delay="0.6s">
                                    <h3><?= htmlspecialchars(\App\Core\Lang::t('product.payment_methods')) ?></h3>
                                    <ul>
                                        <li><a href="#"><img src="/assets/images/icon-payment-option-4.svg" alt="PayPal"></a></li>
                                        <li><a href="#"><img src="/assets/images/icon-payment-option-5.svg" alt="Visa"></a></li>
                                        <li><a href="#"><img src="/assets/images/icon-payment-option-6.svg" alt="Mastercard"></a></li>
                                    </ul>
                                </div>
                                <!-- Product Single Payment Method End -->
                                <?php endif; ?>
                            </div>
                            <!-- Product Single Info Content End -->
                        </div>
                        <!-- Product Single Info Box End -->

                        <!-- Product Single Info Start -->
                        <div class="product-single-review-box wow fadeInUp" data-wow-delay="0.2s">
                            <!-- Product Single Box Start -->
                            <div class="product-single-review-tab tab-content" id="missionvision">
                                <!-- Product Step Nav start -->
                                <div class="product-step-nav">
                                    <ul class="nav nav-tabs" id="mvTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="first-tab" data-bs-toggle="tab" data-bs-target="#first" type="button" role="tab" aria-controls="first" aria-selected="true"><?= htmlspecialchars(\App\Core\Lang::t('product.tab_description')) ?></button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="second-tab" data-bs-toggle="tab" data-bs-target="#second" type="button" role="tab" aria-controls="second" aria-selected="false"><?= htmlspecialchars(\App\Core\Lang::t('product.tab_additional_info')) ?></button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="third-tab" data-bs-toggle="tab" data-bs-target="#third" type="button" role="tab" aria-controls="third" aria-selected="false"><?= htmlspecialchars(sprintf(\App\Core\Lang::t('product.tab_reviews'), count($reviews))) ?></button>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Product Step Nav End -->

                                <!-- Product Tab Item Box Start -->
                                <div class="product-tab-item-box tab-pane fade show active" id="first" role="tabpanel">
                                    <div class="product-tab-item-content">
                                        <?= \App\Services\ProductDescription::render((string) $product['description']) ?>
                                    </div>
                                </div>
                                <!-- Product Tab Item End -->

                                <!-- Product Tab Item Box Start -->
                                <div class="product-tab-item-box tab-pane fade" id="second" role="tabpanel">
                                    <div class="product-additional-content">
                                        <!-- Product Additional Content Title Start -->
                                        <div class="product-additional-content-title">
                                            <h2><?= htmlspecialchars(\App\Core\Lang::t('product.tab_additional_info')) ?></h2>
                                        </div>
                                        <!-- Product Additional Content Title End -->

                                        <!-- Product Additional Info Table Start -->
                                        <div class="product-additional-info-table">
                                            <table>
                                                <tr>
                                                    <td><b><?= htmlspecialchars(\App\Core\Lang::t('product.price_label')) ?></b></td>
                                                    <td>£<?= number_format($product['price_cents'] / 100, 2) ?></td>
                                                </tr>
                                                <?php foreach ($variantGroups as $groupName => $options): ?>
                                                <tr>
                                                    <td><b><?= htmlspecialchars($groupName) ?></b></td>
                                                    <td><?= htmlspecialchars(implode(', ', array_column($options, 'value'))) ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </table>
                                        </div>
                                        <!-- Product Additional Info Table End -->
                                    </div>
                                </div>
                                <!-- Product Tab Item Box End -->

                                <!-- Product Tab Item Box Start -->
                                <div class="product-tab-item-box tab-pane fade" id="third" role="tabpanel">
                                    <div class="product-review-form-content">
                                        <!-- Customer Review List Start -->
                                        <div class="customer-review-list">
                                            <?php if ($reviews === []): ?>
                                            <p><?= htmlspecialchars(\App\Core\Lang::t('product.no_reviews')) ?></p>
                                            <?php endif; ?>
                                            <?php foreach ($reviews as $review): ?>
                                            <!-- Customer Review Item Start -->
                                            <div class="customer-review-item">
                                                <?= \App\Core\View::render('partials/customer-avatar', [
                                                    'avatarToken' => $review['avatar_token'],
                                                    'avatarName' => $review['author_name'],
                                                ]) ?>
                                                <div class="customer-review-item-body">
                                                    <div class="customer-review-item-content">
                                                        <p><span><?= htmlspecialchars($review['author_name']) ?></span> - <?= date('M j, Y', strtotime($review['created_at'])) ?></p>
                                                        <p><?= htmlspecialchars($review['body']) ?></p>
                                                    </div>
                                                    <div class="customer-review-item-rating">
                                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fa-solid fa-star<?= $i > $review['rating'] ? '-o' : '' ?>"></i>
                                                        <?php endfor; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Customer Review Item End -->
                                            <?php endforeach; ?>
                                        </div>
                                        <!-- Customer Review List End -->

                                        <!-- Contact Form Start -->
                                        <div class="review-form">
                                            <div class="review-form-content">
                                                <h3><?= htmlspecialchars(\App\Core\Lang::t('product.add_review_title')) ?></h3>
                                                <p><?= htmlspecialchars(\App\Core\Lang::t('product.add_review_note')) ?></p>
                                            </div>
                                            <form id="reviewForm" class="js-ajax-review" method="POST" action="<?= \App\Core\Lang::url('/produit/' . $product['slug'] . '/avis') ?>">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                                <div class="row">
                                                    <div class="form-group col-md-12 mb-4">
                                                        <label class="form-label"><?= htmlspecialchars(\App\Core\Lang::t('product.your_rating')) ?></label>
                                                        <div class="review-form-rating">
                                                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                                            <input type="radio" id="rating-<?= $i ?>" name="rating" value="<?= $i ?>" <?= $i === 5 ? 'checked' : '' ?>>
                                                            <label for="rating-<?= $i ?>"><i class="fa-solid fa-star"></i></label>
                                                            <?php endfor; ?>
                                                        </div>
                                                    </div>

                                                    <div class="form-group col-md-12 mb-4">
                                                        <input type="text" name="review" class="form-control" id="review" placeholder="<?= htmlspecialchars(\App\Core\Lang::t('product.review_placeholder')) ?>" required>
                                                        <div class="help-block with-errors"></div>
                                                    </div>

                                                    <div class="form-group col-md-12 mb-4">
                                                        <?php if ($reviewAuthorName !== null): ?>
                                                            <label class="form-label" for="review-author"><?= htmlspecialchars(\App\Core\Lang::t('product.review_author')) ?></label>
                                                            <input type="text" class="form-control" id="review-author" value="<?= htmlspecialchars($reviewAuthorName) ?>" readonly>
                                                        <?php else: ?>
                                                            <input type="text" name="name" class="form-control" id="review-author" placeholder="<?= htmlspecialchars(\App\Core\Lang::t('product.full_name_placeholder')) ?>" maxlength="190" required>
                                                        <?php endif; ?>
                                                        <div class="help-block with-errors"></div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <button type="submit" class="btn-default btn-accent"><?= htmlspecialchars(\App\Core\Lang::t('contact.form_submit')) ?></button>
                                                        <div id="msgSubmit" class="h3 d-none mb-0"></div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <!-- Contact Form End -->
                                    </div>
                                </div>
                                <!-- Product Tab Item Box End -->
                            </div>
                            <!-- Product Single Box End -->
                        </div>
                        <!-- Product Single Info End -->
                    </div>
                    <!-- Page Product Single Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Products Single End -->

    <?php require __DIR__ . '/../partials/product-questions.php'; ?>

    <?php if ($relatedProducts !== []): ?>
    <!-- Related Product Section Start -->
    <div class="related-products">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp"><?= htmlspecialchars(\App\Core\Lang::t('product.you_may_also_like')) ?></span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('product.related_products')) ?></h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Products Item List Start -->
                    <div class="product-item-list">
                        <?php foreach ($relatedProducts as $related): ?>
                        <?php
                            $relatedImages = \App\Models\ProductImage::forProduct($related['id']);
                            $relatedImage = $relatedImages[0]['url'] ?? '/assets/images/product-image-1.jpg';
                            $relatedPrice = $related['sale_price_cents'] ?? $related['price_cents'];
                            $relatedReviews = \App\Models\Product::approvedReviews((int) $related['id']);
                            $relatedAverageRating = $relatedReviews === [] ? 5 : (int) round(array_sum(array_column($relatedReviews, 'rating')) / count($relatedReviews));
                        ?>
                        <!-- Product Item Start -->
                        <div class="product-item wow fadeInUp">
                            <div class="product-item-header">
                                <div class="product-item-image">
                                    <a href="<?= \App\Core\Lang::url('/produit/' . $related['slug']) ?>">
                                        <figure>
                                            <img src="<?= htmlspecialchars($relatedImage) ?>" alt="<?= htmlspecialchars($related['name']) ?>">
                                        </figure>
                                    </a>
                                </div>
                                <div class="product-item-action">
                                    <?php
                                        $relatedIsWishlisted = in_array($related['id'], $wishlistedProductIds, true);
                                        $relatedWishlistTooltipLabel = \App\Core\Lang::t($relatedIsWishlisted ? 'wishlist.remove_tooltip' : 'wishlist.add_tooltip');
                                        $relatedUrl = \App\Core\Lang::url('/produit/' . $related['slug']);
                                    ?>
                                    <ul>
                                        <li>
                                            <?= tooltip($relatedWishlistTooltipLabel, '<form method="post" class="js-ajax-wishlist" action="' . \App\Core\Lang::url('/compte/liste-envies/basculer') . '">
                                                <input type="hidden" name="csrf_token" value="' . htmlspecialchars(\App\Core\Csrf::token()) . '">
                                                <input type="hidden" name="product_id" value="' . (int) $related['id'] . '">
                                                <input type="hidden" name="redirect" value="' . htmlspecialchars(\App\Core\Lang::url('/produit/' . $product['slug'])) . '">
                                                <button type="submit" class="' . ($relatedIsWishlisted ? 'active' : '') . '"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></button>
                                            </form>') ?>
                                        </li>
                                        <li><?= tooltip(\App\Core\Lang::t('product.quick_view_tooltip'), '<a href="' . $relatedUrl . '"><img src="/assets/images/icon-preview-primary.svg" alt=""></a>') ?></li>
                                        <li><?= tooltip(\App\Core\Lang::t('product.view_product_tooltip'), '<a href="' . $relatedUrl . '"><img src="/assets/images/icon-cart-primary.svg" alt=""></a>') ?></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="product-item-content">
                                <span class="product-item-rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fa-solid fa-star<?= $i > $relatedAverageRating ? '-o' : '' ?>"></i>
                                    <?php endfor; ?>
                                </span>
                                <h2 class="product-item-title"><a href="<?= \App\Core\Lang::url('/produit/' . $related['slug']) ?>"><?= htmlspecialchars($related['name']) ?></a></h2>
                                <h3>
                                    £<?= number_format($relatedPrice / 100, 2) ?>
                                    <?php if ($related['sale_price_cents'] !== null): ?>
                                    <span>£<?= number_format($related['price_cents'] / 100, 2) ?></span>
                                    <?php endif; ?>
                                </h3>
                            </div>
                        </div>
                        <!-- Product Item End -->
                        <?php endforeach; ?>
                    </div>
                    <!-- Products Item List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Related Product Section End -->
    <?php endif; ?>

<?php if ($productGuest): ?>
    <?php require __DIR__ . '/../partials/shop-auth-modal.php'; ?>
<?php else: ?>
    <script src="/assets/js/shop-auth.js?v=cta-pending" defer></script>
<?php endif; ?>
<?php if ($comparisonChoices !== []): ?>
    <?php
    $compareAnchor = $product;
    $compareModalTitle = 'compare.title';
    require __DIR__ . '/../partials/product-compare-modal.php';
    ?>
<?php endif; ?>

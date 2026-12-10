<?php
/**
 * @var array $product
 * @var array $images
 * @var array $variants
 * @var array $reviews
 * @var array $relatedProducts
 */

$displayPriceCents = $product['sale_price_cents'] ?? $product['price_cents'];
$averageRating = $reviews === [] ? 5 : round(array_sum(array_column($reviews, 'rating')) / count($reviews));

$variantGroups = [];
foreach ($variants as $variant) {
    $variantGroups[$variant['name']][] = $variant;
}

// Default-check the first in-stock option (falling back to the first option
// if every option is out of stock) so a disabled "checked" radio never
// leaves the group with nothing selected on submit.
$defaultCheckedVariantId = null;
foreach ($variantGroups as $options) {
    foreach ($options as $option) {
        if ($option['stock_qty'] > 0) {
            $defaultCheckedVariantId = (int) $option['id'];
            break 2;
        }
    }
}
if ($defaultCheckedVariantId === null && $variants !== []) {
    $defaultCheckedVariantId = (int) $variants[0]['id'];
}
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
                            <nav class="wow fadeInUp">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?= \App\Core\Lang::url('/') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.home')) ?></a></li>
                                    <li class="breadcrumb-item"><a href="<?= \App\Core\Lang::url('/boutique') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.shop')) ?></a></li>
                                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
                                </ol>
                            </nav>
                        </div>
                        <!-- Product Single Breadcrumb List End -->

                        <!-- Product Single Info Box Start -->
                        <div class="product-single-info-box">
                            <!-- Product Single Image Box Start -->
                            <div class="product-single-image-box wow fadeInUp">
                                <!-- Product Single Image Item Start -->
                                <div class="swiper product-single-image-item">
                                    <div class="swiper-wrapper">
                                        <?php if ($images === []): ?>
                                        <div class="swiper-slide">
                                            <figure class="imgae-anime">
                                                <img src="/assets/images/product-image-1.jpg" alt="<?= htmlspecialchars($product['name']) ?>">
                                            </figure>
                                        </div>
                                        <?php else: ?>
                                        <?php foreach ($images as $image): ?>
                                        <div class="swiper-slide">
                                            <figure class="imgae-anime">
                                                <img src="<?= htmlspecialchars($image['url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                            </figure>
                                        </div>
                                        <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <!-- Product Single Image Item End -->

                                <!-- Product Single Image Slider Start -->
                                <div class="swiper product-single-image-slider">
                                    <div class="swiper-wrapper">
                                        <?php if ($images === []): ?>
                                        <div class="swiper-slide">
                                            <figure>
                                                <img src="/assets/images/product-image-1.jpg" alt="<?= htmlspecialchars($product['name']) ?>">
                                            </figure>
                                        </div>
                                        <?php else: ?>
                                        <?php foreach ($images as $image): ?>
                                        <div class="swiper-slide">
                                            <figure>
                                                <img src="<?= htmlspecialchars($image['url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                            </figure>
                                        </div>
                                        <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <!-- Product Single Image Slider End -->
                            </div>
                            <!-- Product Single Image Box End -->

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
                                    <p><?= htmlspecialchars(mb_strimwidth((string) $product['description'], 0, 280, '...')) ?></p>
                                </div>
                                <!-- Product Single Description End -->

                                <!-- Product Single Price Start -->
                                <div class="product-single-price wow fadeInUp" data-wow-delay="0.2s">
                                    <h2>
                                        £<?= number_format($displayPriceCents / 100, 2) ?>
                                        <?php if ($product['sale_price_cents'] !== null): ?>
                                        <sub>£<?= number_format($product['price_cents'] / 100, 2) ?></sub>
                                        <?php endif; ?>
                                    </h2>
                                    <span><?= htmlspecialchars(\App\Core\Lang::t('product.tax_note')) ?></span>
                                </div>
                                <!-- Product Single Price End -->

                                <?php foreach ($variantGroups as $groupName => $options): ?>
                                <!-- Product Single Variant Group Start -->
                                <div class="product-single-finishing-types wow fadeInUp" data-wow-delay="0.4s">
                                    <h3><?= htmlspecialchars($groupName) ?> :</h3>
                                    <ul>
                                        <?php foreach ($options as $option): ?>
                                        <li>
                                            <input type="radio" id="variant-<?= (int) $option['id'] ?>" name="variant_id" form="add-to-cart-form" value="<?= (int) $option['id'] ?>" <?= (int) $option['id'] === $defaultCheckedVariantId ? 'checked' : '' ?> <?= $option['stock_qty'] <= 0 ? 'disabled' : '' ?>>
                                            <label for="variant-<?= (int) $option['id'] ?>"><?= htmlspecialchars($option['value']) ?><?= $option['stock_qty'] <= 0 ? ' ' . htmlspecialchars(\App\Core\Lang::t('product.out_of_stock')) : '' ?></label>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <!-- Product Single Variant Group End -->
                                <?php endforeach; ?>

                                <!-- Product Single Content Body Start -->
                                <div class="product-single-content-body wow fadeInUp" data-wow-delay="0.4s">
                                    <form id="add-to-cart-form" class="js-ajax-cart-add" method="post" action="<?= \App\Core\Lang::url('/panier/ajouter') ?>">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                        <input type="hidden" name="redirect" value="<?= htmlspecialchars(\App\Core\Lang::url('/produit/' . $product['slug'])) ?>">
                                        <div class="qty-box">
                                            <button type="button" class="qty-btn minus"><i class="fa-solid fa-minus"></i></button>
                                            <input type="text" class="qty-input" name="qty" value="01" readonly>
                                            <button type="button" class="qty-btn plus"><i class="fa-solid fa-plus"></i></button>
                                        </div>
                                        <div class="product-single-content-btn">
                                            <button type="submit" class="btn-default btn-accent"><?= htmlspecialchars(\App\Core\Lang::t('product.add_to_cart')) ?></button>
                                        </div>
                                    </form>
                                    <div class="product-single-action">
                                        <ul>
                                            <?php
                                                $isWishlisted = in_array($product['id'], $wishlistedProductIds, true);
                                                $wishlistTooltipLabel = \App\Core\Lang::t($isWishlisted ? 'wishlist.remove_tooltip' : 'wishlist.add_tooltip');
                                            ?>
                                            <li>
                                                <?= tooltip($wishlistTooltipLabel, '<form method="post" class="js-ajax-wishlist" action="' . \App\Core\Lang::url('/compte/liste-envies/basculer') . '">
                                                    <input type="hidden" name="csrf_token" value="' . htmlspecialchars(\App\Core\Csrf::token()) . '">
                                                    <input type="hidden" name="product_id" value="' . (int) $product['id'] . '">
                                                    <input type="hidden" name="redirect" value="' . htmlspecialchars(\App\Core\Lang::url('/produit/' . $product['slug'])) . '">
                                                    <button type="submit" class="' . ($isWishlisted ? 'active' : '') . '"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></button>
                                                </form>') ?>
                                            </li>
                                            <li><?= tooltip(\App\Core\Lang::t('product.compare_tooltip'), '<a href="#"><i class="fa-solid fa-code-compare"></i></a>') ?></li>
                                            <li><?= tooltip(\App\Core\Lang::t('whatsapp.tooltip'), '<a href="#" data-bs-toggle="modal" data-bs-target="#whatsappModal"><i class="fa-brands fa-whatsapp"></i></a>') ?></li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- WhatsApp Inquiry Modal Start -->
                                <div class="modal fade whatsapp-modal" id="whatsappModal" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"><?= htmlspecialchars(\App\Core\Lang::t('whatsapp.modal_title')) ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="post" class="js-ajax-whatsapp" action="<?= \App\Core\Lang::url('/produit/whatsapp') ?>">
                                                <div class="modal-body">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                                    <p class="whatsapp-modal-product">
                                                        <?= htmlspecialchars(\App\Core\Lang::t('whatsapp.modal_intro')) ?>
                                                        <strong><?= htmlspecialchars($product['name']) ?></strong>
                                                    </p>
                                                    <div class="form-group">
                                                        <label><?= htmlspecialchars(\App\Core\Lang::t('whatsapp.name_label')) ?></label>
                                                        <input type="text" name="name" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label><?= htmlspecialchars(\App\Core\Lang::t('whatsapp.phone_label')) ?></label>
                                                        <input type="tel" name="phone" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn-default btn-accent w-100">
                                                        <i class="fa-brands fa-whatsapp"></i> <?= htmlspecialchars(\App\Core\Lang::t('whatsapp.submit')) ?>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- WhatsApp Inquiry Modal End -->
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
                                        <?php foreach (explode("\n", wordwrap((string) $product['description'], 600, "\n", false)) as $paragraph): ?>
                                        <?php if (trim($paragraph) !== ''): ?>
                                        <p><?= htmlspecialchars($paragraph) ?></p>
                                        <?php endif; ?>
                                        <?php endforeach; ?>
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
                                                <div class="icon-box">
                                                    <img src="/assets/images/author-1.jpg" alt="">
                                                </div>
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
                                                        <input type="text" name="name" class="form-control" id="name" placeholder="<?= htmlspecialchars(\App\Core\Lang::t('product.full_name_placeholder')) ?>" required>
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

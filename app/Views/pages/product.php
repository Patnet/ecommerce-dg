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
                                    <li class="breadcrumb-item"><a href="<?= \App\Core\Lang::url('/') ?>">Home</a></li>
                                    <li class="breadcrumb-item"><a href="<?= \App\Core\Lang::url('/boutique') ?>">Shop</a></li>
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
                                    </span>(<?= count($reviews) ?> Reviews)</p>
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
                                    <span>Inclusive of all taxes*</span>
                                </div>
                                <!-- Product Single Price End -->

                                <?php foreach ($variantGroups as $groupName => $options): ?>
                                <!-- Product Single Variant Group Start -->
                                <div class="product-single-finishing-types wow fadeInUp" data-wow-delay="0.4s">
                                    <h3><?= htmlspecialchars($groupName) ?> :</h3>
                                    <ul>
                                        <?php foreach ($options as $index => $option): ?>
                                        <li>
                                            <input type="radio" id="variant-<?= (int) $option['id'] ?>" name="variant-<?= htmlspecialchars($groupName) ?>" value="<?= (int) $option['id'] ?>" <?= $index === 0 ? 'checked' : '' ?> <?= $option['stock_qty'] <= 0 ? 'disabled' : '' ?>>
                                            <label for="variant-<?= (int) $option['id'] ?>"><?= htmlspecialchars($option['value']) ?><?= $option['stock_qty'] <= 0 ? ' (Out of stock)' : '' ?></label>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <!-- Product Single Variant Group End -->
                                <?php endforeach; ?>

                                <!-- Product Single Content Body Start -->
                                <div class="product-single-content-body wow fadeInUp" data-wow-delay="0.4s">
                                    <div class="qty-box">
                                        <button class="qty-btn minus"><i class="fa-solid fa-minus"></i></button>
                                        <input type="text" class="qty-input" value="01" readonly>
                                        <button class="qty-btn plus"><i class="fa-solid fa-plus"></i></button>
                                    </div>
                                    <div class="product-single-content-btn">
                                        <a href="<?= \App\Core\Lang::url('/panier') ?>" class="btn-default btn-accent">Add To Cart</a>
                                    </div>
                                    <div class="product-single-action">
                                        <ul>
                                            <li>
                                                <form method="post" action="<?= \App\Core\Lang::url('/compte/liste-envies/basculer') ?>">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                                    <input type="hidden" name="redirect" value="<?= htmlspecialchars(\App\Core\Lang::url('/produit/' . $product['slug'])) ?>">
                                                    <button type="submit" class="<?= in_array($product['id'], $wishlistedProductIds, true) ? 'active' : '' ?>"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></button>
                                                </form>
                                            </li>
                                            <li><a href="#"><img src="/assets/images/icon-compare-primary.svg" alt=""></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- Product Single Content Body End -->

                                <!-- Product Single Payment Method Start -->
                                <div class="product-single-payment-method wow fadeInUp" data-wow-delay="0.6s">
                                    <h3>Payment Methods:</h3>
                                    <ul>
                                        <li><a href="#"><img src="/assets/images/icon-payment-option-1.svg" alt=""></a></li>
                                        <li><a href="#"><img src="/assets/images/icon-payment-option-2.svg" alt=""></a></li>
                                        <li><a href="#"><img src="/assets/images/icon-payment-option-3.svg" alt=""></a></li>
                                        <li><a href="#"><img src="/assets/images/icon-payment-option-4.svg" alt=""></a></li>
                                        <li><a href="#"><img src="/assets/images/icon-payment-option-5.svg" alt=""></a></li>
                                        <li><a href="#"><img src="/assets/images/icon-payment-option-6.svg" alt=""></a></li>
                                    </ul>
                                </div>
                                <!-- Product Single Payment Method End -->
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
                                            <button class="nav-link active" id="first-tab" data-bs-toggle="tab" data-bs-target="#first" type="button" role="tab" aria-controls="first" aria-selected="true">Product Description</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="second-tab" data-bs-toggle="tab" data-bs-target="#second" type="button" role="tab" aria-controls="second" aria-selected="false">Additional Information</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="third-tab" data-bs-toggle="tab" data-bs-target="#third" type="button" role="tab" aria-controls="third" aria-selected="false">Reviews (<?= count($reviews) ?>)</button>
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
                                            <h2>Additional Information</h2>
                                        </div>
                                        <!-- Product Additional Content Title End -->

                                        <!-- Product Additional Info Table Start -->
                                        <div class="product-additional-info-table">
                                            <table>
                                                <tr>
                                                    <td><b>Price</b></td>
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
                                            <p>No reviews yet &mdash; be the first to share yours.</p>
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
                                                <h3>Add a review</h3>
                                                <p>Your email address will not be published. Required fields are marked Your rating</p>
                                            </div>
                                            <form id="reviewForm" action="#" method="POST" data-toggle="validator">
                                                <div class="row">
                                                    <div class="form-group col-md-12 mb-4">
                                                        <input type="text" name="review" class="form-control" id="review" placeholder="Your review" required>
                                                        <div class="help-block with-errors"></div>
                                                    </div>

                                                    <div class="form-group col-md-6 mb-4">
                                                        <input type="text" name="name" class="form-control" id="name" placeholder="Full Name" required>
                                                        <div class="help-block with-errors"></div>
                                                    </div>

                                                    <div class="form-group col-md-6 mb-4">
                                                        <input type="email" name ="email" class="form-control" id="email" placeholder="Email" required>
                                                        <div class="help-block with-errors"></div>
                                                    </div>

                                                    <div class="form-group review-form-note">
                                                        <input type="checkbox" id="note" name="note">
                                                        <label for="note" class="form-label">Save my name, email & website in this browser for the next time I comment.</label>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <button type="submit" class="btn-default btn-accent">Submit Message</button>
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
                        <span class="section-sub-title wow fadeInUp">You may also like</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Related Products</h2>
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
                                    <ul>
                                        <li>
                                            <form method="post" action="<?= \App\Core\Lang::url('/compte/liste-envies/basculer') ?>">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                                                <input type="hidden" name="product_id" value="<?= (int) $related['id'] ?>">
                                                <input type="hidden" name="redirect" value="<?= htmlspecialchars(\App\Core\Lang::url('/produit/' . $product['slug'])) ?>">
                                                <button type="submit" class="<?= in_array($related['id'], $wishlistedProductIds, true) ? 'active' : '' ?>"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></button>
                                            </form>
                                        </li>
                                        <li><a href="<?= \App\Core\Lang::url('/produit/' . $related['slug']) ?>"><img src="/assets/images/icon-preview-primary.svg" alt=""></a></li>
                                        <li><a href="<?= \App\Core\Lang::url('/panier') ?>"><img src="/assets/images/icon-cart-primary.svg" alt=""></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="product-item-content">
                                <span class="product-item-rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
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

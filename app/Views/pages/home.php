    <!-- Hero Section Start -->
    <div class="hero dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-7 col-md-9">
                    <!-- Hero Content Start -->
                    <div class="hero-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <span class="section-sub-title wow fadeInUp"><?= htmlspecialchars(\App\Core\Lang::t('home.hero_subtitle')) ?></span>
                            <h1 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('home.hero_tagline_1')) ?></h1>
                            <p class="wow fadeInUp" data-wow-delay="0.2s"><?= htmlspecialchars(\App\Core\Lang::t('home.hero_description')) ?></p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Hero Content Button Start -->
                        <div class="hero-content-btn wow fadeInUp" data-wow-delay="0.4s">
                            <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="btn-default btn-highlighted"><?= htmlspecialchars(\App\Core\Lang::t('home.shop_now')) ?></a>
                        </div>
                        <!-- Hero Content Button End -->
                    </div>
                    <!-- Hero Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Section End -->

    <!-- Our Category Section Start -->
    <div class="our-category">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Shop By Categories</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Our Handcrafted Collections</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Category Item List Start -->
                    <div class="category-item-list">
                        <!-- Category Item Start -->
                        <div class="category-item wow fadeInUp">
                            <div class="category-item-image">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="/assets/images/category-item-image-1.jpg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="category-item-content">
                                <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Clay Pots</a></h3>
                            </div>
                        </div>
                        <!-- Category Item End -->

                        <!-- Category Item Start -->
                        <div class="category-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="category-item-image">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="/assets/images/category-item-image-2.jpg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="category-item-content">
                                <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Handwoven Baskets</a></h3>
                            </div>
                        </div>
                        <!-- Category Item End -->

                        <!-- Category Item Start -->
                        <div class="category-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="category-item-image">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="/assets/images/category-item-image-3.jpg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="category-item-content">
                                <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Decorative Vases</a></h3>
                            </div>
                        </div>
                        <!-- Category Item End -->

                        <!-- Category Item Start -->
                        <div class="category-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="category-item-image">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="/assets/images/category-item-image-4.jpg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="category-item-content">
                                <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Artisan Candles</a></h3>
                            </div>
                        </div>
                        <!-- Category Item End -->

                        <!-- Category Item Start -->
                        <div class="category-item wow fadeInUp" data-wow-delay="0.8s">
                            <div class="category-item-image">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="/assets/images/category-item-image-5.jpg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="category-item-content">
                                <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Handcrafted Lamps</a></h3>
                            </div>
                        </div>
                        <!-- Category Item End -->

                        <!-- Category Item Start -->
                        <div class="category-item wow fadeInUp" data-wow-delay="1s">
                            <div class="category-item-image">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="/assets/images/category-item-image-6.jpg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="category-item-content">
                                <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Indoor Planters</a></h3>
                            </div>
                        </div>
                        <!-- Category Item End -->
                    </div>
                    <!-- Category Item List End -->
                </div>

                <div class="col-lg-12">
                    <!-- Category Highlighted Item List Start -->
                    <div class="category-highlighted-item-list">
                        <!-- Category Highlighted Item Start -->
                        <div class="category-highlighted-item wow fadeInUp">
                            <div class="category-highlighted-item-image">
                                <figure>
                                    <img src="/assets/images/category-highlighted-item-image-1.jpg" alt="">
                                </figure>
                            </div>
                            <div class="category-highlighted-item-body">
                                <div class="section-title">
                                    <span class="section-sub-title">Flat 30% Discount</span>
                                    <h2><a href="<?= \App\Core\Lang::url('/boutique') ?>">Handmade Pottery For Modern Homes</a></h2>
                                </div>
                                <div class="category-highlighted-item-btn">
                                    <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="btn-default">Shop Now</a>
                                </div>
                            </div>
                        </div>
                        <!-- Category Highlighted Item End -->

                        <!-- Category Highlighted Item Start -->
                        <div class="category-highlighted-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="category-highlighted-item-image">
                                <figure>
                                    <img src="/assets/images/category-highlighted-item-image-2.jpg" alt="">
                                </figure>
                            </div>
                            <div class="category-highlighted-item-body">
                                <div class="section-title">
                                    <span class="section-sub-title">Flat 50% Discount</span>
                                    <h2><a href="<?= \App\Core\Lang::url('/boutique') ?>">Authentic Craftsmanship In Every Piece</a></h2>
                                </div>
                                <div class="category-highlighted-item-btn">
                                    <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="btn-default">Shop Now</a>
                                </div>
                            </div>
                        </div>
                        <!-- Category Highlighted Item End -->
                    </div>
                    <!-- Category Highlighted Item List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Category Section End -->

    <!-- Our Products Section Start -->
    <div class="our-products">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Top Rated Products</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Top-Rated Handcraft Creations</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Products Item List Start -->
                    <div class="product-item-list">
                        <!-- Product Item Start -->
                        <div class="product-item wow fadeInUp">
                            <div class="product-item-header">
                                <div class="product-item-image">
                                    <a href="<?= \App\Core\Lang::url('/boutique') ?>">
                                        <figure>
                                            <img src="/assets/images/product-image-1.jpg" alt="">
                                        </figure>
                                    </a>
                                </div>
                                <div class="product-item-action">
                                    <ul>
                                        <li><a href="/compte/liste-envies"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></a></li>
                                        <li><a href="#"><img src="/assets/images/icon-preview-primary.svg" alt=""></a></li>
                                        <li><a href="/panier"><img src="/assets/images/icon-cart-primary.svg" alt=""></a></li>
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
                                <h2 class="product-item-title"><a href="<?= \App\Core\Lang::url('/boutique') ?>">Traditional Handmade Trays</a></h2>
                                <h3>$20.99 <span>$25.99</span></h3>
                            </div>
                        </div>
                        <!-- Product Item End -->

                        <!-- Product Item Start -->
                        <div class="product-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="product-item-header">
                                <div class="product-item-image">
                                    <a href="<?= \App\Core\Lang::url('/boutique') ?>">
                                        <figure>
                                            <img src="/assets/images/product-image-2.jpg" alt="">
                                        </figure>
                                    </a>
                                </div>
                                <div class="product-item-action">
                                    <ul>
                                        <li><a href="/compte/liste-envies"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></a></li>
                                        <li><a href="#"><img src="/assets/images/icon-preview-primary.svg" alt=""></a></li>
                                        <li><a href="/panier"><img src="/assets/images/icon-cart-primary.svg" alt=""></a></li>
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
                                <h2 class="product-item-title"><a href="<?= \App\Core\Lang::url('/boutique') ?>">Artisan Brass Singing Bowls</a></h2>
                                <h3>$25.99 <span>$30.99</span></h3>
                            </div>
                        </div>
                        <!-- Product Item End -->

                        <!-- Product Item Start -->
                        <div class="product-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="product-item-header">
                                <div class="product-item-image">
                                    <a href="<?= \App\Core\Lang::url('/boutique') ?>">
                                        <figure>
                                            <img src="/assets/images/product-image-3.jpg" alt="">
                                        </figure>
                                    </a>
                                </div>
                                <div class="product-item-action">
                                    <ul>
                                        <li><a href="/compte/liste-envies"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></a></li>
                                        <li><a href="#"><img src="/assets/images/icon-preview-primary.svg" alt=""></a></li>
                                        <li><a href="/panier"><img src="/assets/images/icon-cart-primary.svg" alt=""></a></li>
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
                                <h2 class="product-item-title"><a href="<?= \App\Core\Lang::url('/boutique') ?>">Rustic Handmade Clay Vases</a></h2>
                                <h3>$15.99 <span>$18.99</span></h3>
                            </div>
                        </div>
                        <!-- Product Item End -->

                        <!-- Product Item Start -->
                        <div class="product-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="product-item-header">
                                <div class="product-item-image">
                                    <a href="<?= \App\Core\Lang::url('/boutique') ?>">
                                        <figure>
                                            <img src="/assets/images/product-image-4.jpg" alt="">
                                        </figure>
                                    </a>
                                </div>
                                <div class="product-item-action">
                                    <ul>
                                        <li><a href="/compte/liste-envies"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></a></li>
                                        <li><a href="#"><img src="/assets/images/icon-preview-primary.svg" alt=""></a></li>
                                        <li><a href="/panier"><img src="/assets/images/icon-cart-primary.svg" alt=""></a></li>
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
                                <h2 class="product-item-title"><a href="<?= \App\Core\Lang::url('/boutique') ?>">Premium Handmade Wax Candle</a></h2>
                                <h3>$18.99 <span>$22.99</span></h3>
                            </div>
                        </div>
                        <!-- Product Item End -->
                    </div>
                    <!-- Products Item List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Products Section End -->

    <!-- Our Collection Section Start -->
    <div class="our-collection light-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Seasonal Collections</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Top Picks for Every Season</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Our Collection Item Boxes Start -->
                    <div class="our-collection-item-boxes">
                        <!-- Collection Item List Start -->
                        <div class="collection-item-list list-1">
                            <!-- Collection Item Start -->
                            <div class="collection-item wow fadeInUp">
                                <div class="collection-item-image">
                                    <figure>
                                        <img src="/assets/images/collection-item-image-1.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="collection-item-body">
                                    <div class="collection-item-content">
                                        <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Artisan Home Decor</a></h3>
                                        <p>Save Up to 30% Today on Everything</p>
                                    </div>
                                    <div class="collection-item-btn">
                                        <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="readmore-btn">Explore Now</a>
                                    </div>
                                </div>
                            </div>
                            <!-- Collection Item End -->

                            <!-- Collection Item Start -->
                            <div class="collection-item wow fadeInUp" data-wow-delay="0.2s">
                                <div class="collection-item-image">
                                    <figure>
                                        <img src="/assets/images/collection-item-image-2.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="collection-item-body">
                                    <div class="collection-item-content">
                                        <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Traditional Craft Heritage</a></h3>
                                        <p>Authentic Crafts, Exclusive Offers</p>
                                    </div>
                                    <div class="collection-item-btn">
                                        <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="readmore-btn">Explore Now</a>
                                    </div>
                                </div>
                            </div>
                            <!-- Collection Item End -->
                        </div>
                        <!-- Collection Item List End -->

                        <!-- Collection Item List Start -->
                        <div class="collection-item-list">
                            <!-- Collection Item Start -->
                            <div class="collection-item highlighted-item wow fadeInUp" data-wow-delay="0.4s">
                                <div class="collection-item-image">
                                    <figure>
                                        <img src="/assets/images/collection-highlighted-item-image.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="collection-item-body">
                                    <div class="collection-item-content">
                                        <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Handcrafted Collection</a></h3>
                                        <p>Exclusive Handmade Offers on Premium Artisan Creations</p>
                                    </div>
                                    <div class="collection-item-btn">
                                        <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="readmore-btn">Explore Now</a>
                                    </div>
                                </div>
                            </div>
                            <!-- Collection Item End -->
                        </div>
                        <!-- Collection Item List End -->

                        <!-- Collection Item List Start -->
                        <div class="collection-item-list">
                            <!-- Collection Item Start -->
                            <div class="collection-item wow fadeInUp" data-wow-delay="0.6s">
                                <div class="collection-item-image">
                                    <figure>
                                        <img src="/assets/images/collection-item-image-3.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="collection-item-body">
                                    <div class="collection-item-content">
                                        <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Handmade Pottery</a></h3>
                                        <p>Limited Edition, Special Price</p>
                                    </div>
                                    <div class="collection-item-btn">
                                        <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="readmore-btn">Explore Now</a>
                                    </div>
                                </div>
                            </div>
                            <!-- Collection Item End -->

                            <!-- Collection Item Start -->
                            <div class="collection-item wow fadeInUp" data-wow-delay="0.8s">
                                <div class="collection-item-image">
                                    <figure>
                                        <img src="/assets/images/collection-item-image-4.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="collection-item-body">
                                    <div class="collection-item-content">
                                        <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Eco-Friendly Handmade</a></h3>
                                        <p>Sustainable Crafts, Special Savings</p>
                                    </div>
                                    <div class="collection-item-btn">
                                        <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="readmore-btn">Explore Now</a>
                                    </div>
                                </div>
                            </div>
                            <!-- Collection Item End -->
                        </div>
                        <!-- Collection Item List End -->
                    </div>
                    <!-- Our Collection Item Boxes End -->
                </div>

                <div class="col-lg-12">
                    <!-- Section Footer Text Start -->
                    <div class="section-footer-text wow fadeInUp" data-wow-delay="0.4s"> 
                        <p><span>Free</span> Shop beautifully handcrafted decor and gifts made by skilled artisans. <a href="<?= \App\Core\Lang::url('/boutique') ?>">View Collection</a></p>
                    </div>
                    <!-- Section Footer Text End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Collection Section End -->

    <!-- Our Discount Section Start -->
    <div class="our-discounts">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Flat Discount</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Most Loved Hand Creations</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Discount Item List Start -->
                    <div class="discount-item-list">
                        <!-- Discount Item Start -->
                        <div class="discount-item wow fadeInUp">
                            <div class="discount-item-image">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" data-cursor-text="View">
                                    <figure>
                                        <img src="/assets/images/discount-item-image-1.jpg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="discount-item-content">
                                <h3>50% OFF</h3>
                                <p>Hand-Painted Pottery</p>
                            </div>
                        </div>
                        <!-- Discount Item End -->

                        <!-- Discount Item Start -->
                        <div class="discount-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="discount-item-image">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" data-cursor-text="View">
                                    <figure>
                                        <img src="/assets/images/discount-item-image-2.jpg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="discount-item-content">
                                <h3>35% OFF</h3>
                                <p>Embroidered Tote Bags</p>
                            </div>
                        </div>
                        <!-- Discount Item End -->

                        <!-- Discount Item Start -->
                        <div class="discount-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="discount-item-image">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" data-cursor-text="View">
                                    <figure>
                                        <img src="/assets/images/discount-item-image-3.jpg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="discount-item-content">
                                <h3>25% OFF</h3>
                                <p>Handcrafted Creations</p>
                            </div>
                        </div>
                        <!-- Discount Item End -->
                    </div>
                    <!-- Discount Item List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Discount Section End -->

    <!-- Limited Offer Section Start -->
    <div class="limited-offer">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Limited Offers</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Exclusive Artisan Collection</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Limited Offer Box Start -->
                    <div class="limited-offer-box">
                        <!-- Limited Offer Content Box Start -->
                        <div class="limited-offer-content-box wow fadeInUp">
                            <!-- Limited Offer Image Start -->
                            <div class="limited-offer-image">
                                <figure>
                                    <img src="/assets/images/limited-offer-image.jpg" alt="">
                                </figure>
                            </div>
                            <!-- Limited Offer Image End -->

                            <!-- Limited Offer Body Start -->
                            <div class="limited-offer-body">
                                <!-- Section Title Start -->
                                <div class="section-title">
                                    <span class="section-sub-title">Limited Offers</span>
                                    <h2><a href="<?= \App\Core\Lang::url('/boutique') ?>">Handmade Treasures</a></h2>
                                    <p>Explore unique artisan-crafted decor and accessories that bring warmth, authenticity, and elegance to every space.</p>
                                </div>
                                <!-- Section Title End -->

                                <!-- Limited Offer Countdown Start -->
                                <div class="limited-offer-countdown">
                                    <div class="countdown" data-date="2027-08-4 23:59:59">
                                        <div class="counter-box"><span class="days">00</span><p>Days</p></div>
                                        <div class="counter-box"><span class="hours">00</span><p>Hours</p></div>
                                        <div class="counter-box"><span class="minutes">00</span><p>Minutes</p></div>
                                        <div class="counter-box"><span class="seconds">00</span><p>Second</p></div>
                                    </div>
                                </div>
                                <!-- Limited Offer Countdown End -->
                            </div>
                            <!-- Limited Offer Body End -->
                        </div>
                        <!-- Limited Offer Content Box End -->

                        <!-- Products Item List Start -->
                        <div class="product-item-list">
                            <!-- Product Item Start -->
                            <div class="product-item wow fadeInUp">
                                <div class="product-item-header">
                                    <div class="product-item-image">
                                        <a href="<?= \App\Core\Lang::url('/boutique') ?>">
                                            <figure>
                                                <img src="/assets/images/product-image-5.jpg" alt="">
                                            </figure>
                                        </a>
                                    </div>
                                    <div class="product-item-action">
                                        <ul>
                                            <li><a href="/compte/liste-envies"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></a></li>
                                            <li><a href="#"><img src="/assets/images/icon-preview-primary.svg" alt=""></a></li>
                                            <li><a href="/panier"><img src="/assets/images/icon-cart-primary.svg" alt=""></a></li>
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
                                    <h2 class="product-item-title"><a href="<?= \App\Core\Lang::url('/boutique') ?>">Artisan Terracotta Plant Pot</a></h2>
                                    <h3>$14.99 <span>$22.99</span></h3>
                                </div>
                            </div>
                            <!-- Product Item End -->

                            <!-- Product Item Start -->
                            <div class="product-item wow fadeInUp" data-wow-delay="0.2s">
                                <div class="product-item-header">
                                    <div class="product-item-image">
                                        <a href="<?= \App\Core\Lang::url('/boutique') ?>">
                                            <figure>
                                                <img src="/assets/images/product-image-6.jpg" alt="">
                                            </figure>
                                        </a>
                                    </div>
                                    <div class="product-item-action">
                                        <ul>
                                            <li><a href="/compte/liste-envies"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></a></li>
                                            <li><a href="#"><img src="/assets/images/icon-preview-primary.svg" alt=""></a></li>
                                            <li><a href="/panier"><img src="/assets/images/icon-cart-primary.svg" alt=""></a></li>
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
                                    <h2 class="product-item-title"><a href="<?= \App\Core\Lang::url('/boutique') ?>">Handcrafted Rustic Clay Pot</a></h2>
                                    <h3>$28.99 <span>$35.99</span></h3>
                                </div>
                            </div>
                            <!-- Product Item End -->

                            <!-- Product Item Start -->
                            <div class="product-item wow fadeInUp" data-wow-delay="0.4s">
                                <div class="product-item-header">
                                    <div class="product-item-image">
                                        <a href="<?= \App\Core\Lang::url('/boutique') ?>">
                                            <figure>
                                                <img src="/assets/images/product-image-7.jpg" alt="">
                                            </figure>
                                        </a>
                                    </div>
                                    <div class="product-item-action">
                                        <ul>
                                            <li><a href="/compte/liste-envies"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></a></li>
                                            <li><a href="#"><img src="/assets/images/icon-preview-primary.svg" alt=""></a></li>
                                            <li><a href="/panier"><img src="/assets/images/icon-cart-primary.svg" alt=""></a></li>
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
                                    <h2 class="product-item-title"><a href="<?= \App\Core\Lang::url('/boutique') ?>">Natural Woven Storage Basket</a></h2>
                                    <h3>$12.99 <span>$17.99</span></h3>
                                </div>
                            </div>
                            <!-- Product Item End -->

                            <!-- Product Item Start -->
                            <div class="product-item wow fadeInUp" data-wow-delay="0.6s">
                                <div class="product-item-header">
                                    <div class="product-item-image">
                                        <a href="<?= \App\Core\Lang::url('/boutique') ?>">
                                            <figure>
                                                <img src="/assets/images/product-image-8.jpg" alt="">
                                            </figure>
                                        </a>
                                    </div>
                                    <div class="product-item-action">
                                        <ul>
                                            <li><a href="/compte/liste-envies"><img src="/assets/images/icon-wishlist-primary.svg" alt=""></a></li>
                                            <li><a href="#"><img src="/assets/images/icon-preview-primary.svg" alt=""></a></li>
                                            <li><a href="/panier"><img src="/assets/images/icon-cart-primary.svg" alt=""></a></li>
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
                                    <h2 class="product-item-title"><a href="<?= \App\Core\Lang::url('/boutique') ?>">Handcrafted Table Decor Set</a></h2>
                                    <h3>$35.99 <span>$42.99</span></h3>
                                </div>
                            </div>
                            <!-- Product Item End -->
                        </div>
                        <!-- Products Item List End -->
                    </div>
                    <!-- Limited Offer Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Limited Offer Section End -->

    <!-- Intro Video Section Start -->
    <div class="intro-video-box dark-section">
        <div class="container-fluid">
            <div class="row no-gutters">
                <div class="col-lg-12">
                    <!-- Intro Video Start -->
                    <div class="intro-video">
                        <!-- Intro Video Image Start -->
                        <div class="intro-video-image">
                            <figure>
                                <img src="/assets/images/intro-video-image.jpg" alt="">
                            </figure>
                        </div>
                        <!-- Intro Video Image End -->

                        <!-- Video Play Button Start -->
                        <div class="video-play-button" data-cursor-text="Play">
                            <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video">
                                <span class="bg-effect"><i class="fa-solid fa-play"></i></span>
                            </a>
                        </div>
                        <!-- Video Play Button End -->
                    </div>
                    <!-- Intro Video End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Intro Video Section End -->

    <!-- Our Offers Section Start -->
    <div class="our-offers">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Offer Item List Start -->
                    <div class="offer-item-list">
                        <!-- Offer Item Start -->
                        <div class="offer-item wow fadeInUp">
                            <div class="offer-item-body">
                                <div class="offer-item-content">
                                    <span>Up to 20% off</span>
                                    <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Timeless Handcrafted Shoulder Bags</a></h3>
                                </div>
                                <div class="offer-item-btn">
                                    <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="readmore-btn">Shop Collection</a>
                                </div>
                            </div>
                            <div class="offer-item-image">
                                <figure>
                                    <img src="/assets/images/offer-item-image-1.jpg" alt="">
                                </figure>
                            </div>
                        </div>
                        <!-- Offer Item End -->

                        <!-- Offer Item Start -->
                        <div class="offer-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="offer-item-body">
                                <div class="offer-item-content">
                                    <span>Up to 40% off</span>
                                    <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Sustainable Eco Friendly Crafts Collection</a></h3>
                                </div>
                                <div class="offer-item-btn">
                                    <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="readmore-btn">Shop Collection</a>
                                </div>
                            </div>
                            <div class="offer-item-image">
                                <figure>
                                    <img src="/assets/images/offer-item-image-2.jpg" alt="">
                                </figure>
                            </div>
                        </div>
                        <!-- Offer Item End -->

                        <!-- Offer Item Start -->
                        <div class="offer-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="offer-item-body">
                                <div class="offer-item-content">
                                    <span>Up to 30% off</span>
                                    <h3><a href="<?= \App\Core\Lang::url('/boutique') ?>">Elegant Brass Handicrafts Collection</a></h3>
                                </div>
                                <div class="offer-item-btn">
                                    <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="readmore-btn">Shop Collection</a>
                                </div>
                            </div>
                            <div class="offer-item-image">
                                <figure>
                                    <img src="/assets/images/offer-item-image-3.jpg" alt="">
                                </figure>
                            </div>
                        </div>
                        <!-- Offer Item End -->
                    </div>
                    <!-- Offer Item List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Offer Section End -->

    <!-- Our Testimonials Section Start -->
    <div class="our-testimonials">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Happy Customer</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">What Our Customers Say</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Testimonial Slider Start -->
                    <div class="testimonial-slider">
                        <div class="swiper">
                            <div class="swiper-wrapper" data-cursor-text="Drag">
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <!-- Testimonial Item Start -->
                                    <div class="testimonial-item">
                                        <div class="testimonial-item-author">
                                            <div class="testimonial-author-image">
                                                <figure class="image-anime">
                                                    <img src="/assets/images/author-1.jpg" alt="">
                                                </figure>
                                            </div>
                                            <div class="testimonial-author-content">
                                                <h2>Priya Sharma</h2>
                                                <p>Small Business Owner</p>
                                            </div>
                                        </div>
                                        <div class="testimonial-item-body">
                                            <p>"The craftsmanship is exceptional. Every handmade piece feels unique, artistic touch to my home."</p>
                                            <span class="testimonial-review-rating">
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Testimonial Item End -->
                                </div>
                                <!-- Testimonial Slide End -->

                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <!-- Testimonial Item Start -->
                                    <div class="testimonial-item">
                                        <div class="testimonial-item-author">
                                            <div class="testimonial-author-image">
                                                <figure class="image-anime">
                                                    <img src="/assets/images/author-2.jpg" alt="">
                                                </figure>
                                            </div>
                                            <div class="testimonial-author-content">
                                                <h2>Rahul Mehta</h2>
                                                <p>Home Décor Enthusiast</p>
                                            </div>
                                        </div>
                                        <div class="testimonial-item-body">
                                            <p>"Beautiful quality and attention to detail. The products arrived perfectly packaged better in person."</p>
                                            <span class="testimonial-review-rating">
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Testimonial Item End -->
                                </div>
                                <!-- Testimonial Slide End -->

                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <!-- Testimonial Item Start -->
                                    <div class="testimonial-item">
                                        <div class="testimonial-item-author">
                                            <div class="testimonial-author-image">
                                                <figure class="image-anime">
                                                    <img src="/assets/images/author-3.jpg" alt="">
                                                </figure>
                                            </div>
                                            <div class="testimonial-author-content">
                                                <h2>Ananya Verma</h2>
                                                <p>Handmade Craft Collector</p>
                                            </div>
                                        </div>
                                        <div class="testimonial-item-body">
                                            <p>"I love supporting handmade artisans, and these products exceeded my expectations creations."</p>
                                            <span class="testimonial-review-rating">
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Testimonial Item End -->
                                </div>
                                <!-- Testimonial Slide End -->

                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <!-- Testimonial Item Start -->
                                    <div class="testimonial-item">
                                        <div class="testimonial-item-author">
                                            <div class="testimonial-author-image">
                                                <figure class="image-anime">
                                                    <img src="/assets/images/author-4.jpg" alt="">
                                                </figure>
                                            </div>
                                            <div class="testimonial-author-content">
                                                <h2>Vikram Desai</h2>
                                                <p>Contemporary Space Architect</p>
                                            </div>
                                        </div>
                                        <div class="testimonial-item-body">
                                            <p>"The handmade pottery and wooden décor perfectly contemporary spaces. quality, delivery, craftsmanship."</p>
                                            <span class="testimonial-review-rating">
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Testimonial Item End -->
                                </div>
                                <!-- Testimonial Slide End -->
                            </div>
                        </div>
                    </div>
                    <!-- Testimonial Slider End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Google Review Box Start -->
                    <div class="google-review-box wow fadeInUp" data-wow-delay="0.2s">
                        <div class="icon-box">
                            <img src="/assets/images/icon-google.svg" alt="">
                        </div>
                        <div class="google-review-content">
                            <h3>India's Trusted Store for Authentic Crafts</h3>
                            <p><i class="fa-solid fa-star"></i>4.9/5 Reviews | 1,000+ Happy Customers</p>
                        </div>
                    </div>
                    <!-- Google Review Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Testimonials Section End -->

    <!-- Our FAQS Section Start -->
    <div class="our-faqs light-section">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-xl-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <span class="section-sub-title wow fadeInUp">FAQ's</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Answers To Your Questions</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-6">
                    <!-- Section Content Start -->
                    <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                        <p>Discover why thousands of for handcrafted decor, unique gifts, and timeless artisan creations review reflects our commitment to quality, satisfaction.</p>
                    </div>
                    <!-- Section Content End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- FAQ Image Content Box Start -->
                    <div class="faq-image-content-box">
                        <!-- FAQ Image Box Start -->
                        <div class="faq-image-box wow fadeInUp">
                            <!-- FAQ Image Start -->
                            <div class="faq-image">
                                <figure>
                                    <img src="/assets/images/faq-image.jpg" alt="">
                                </figure>
                            </div>
                            <!-- FAQ Image End -->
                            
                            <!-- FAQ Cta Item List Start -->
                            <div class="faq-cta-item-list">
                                <!-- FAQ Cta Item Start -->
                                <div class="faq-cta-item">
                                    <div class="icon-box">
                                        <img src="/assets/images/icon-phone-white.svg" alt="">
                                    </div>
                                    <div class="faq-cta-item-content">
                                        <h3>Dedicated Customer Support</h3>
                                        <p>Have questions or need assistance? Our friendly team is always ready to help you perfect handcrafted piece.</p>
                                    </div>
                                </div>
                                <!-- FAQ Cta Item End -->
                            </div>
                            <!-- FAQ Cta Item List End -->
                        </div>
                        <!-- FAQ Image Box End -->
    
                        <!-- FAQ Accordion Start -->
                        <div class="faq-accordion" id="accordion">
                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp">
                                <h2 class="accordion-header" id="heading1">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                        1. Are all your products handmade?
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse show" role="region" aria-labelledby="heading1" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                                <h2 class="accordion-header" id="heading2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                        2. Do you offer international shipping?
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse" role="region" aria-labelledby="heading2" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                                <h2 class="accordion-header" id="heading3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                        3. Do you accept custom orders?
                                    </button>
                                </h2>
                                <div id="collapse3" class="accordion-collapse collapse" role="region" aria-labelledby="heading3" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                                <h2 class="accordion-header" id="heading4">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                        4. Can I cancel or modify my order?
                                    </button>
                                </h2>
                                <div id="collapse4" class="accordion-collapse collapse" role="region" aria-labelledby="heading4" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s">
                                <h2 class="accordion-header" id="heading5">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                        5. Do you offer wholesale or bulk orders?
                                    </button>
                                </h2>
                                <div id="collapse5" class="accordion-collapse collapse" role="region" aria-labelledby="heading5" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Yes, all of our products are handmade. Each item is carefully crafted by skilled artisans using high-quality materials and traditional techniques to ensure exceptional quality. </p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->
                        </div>
                        <!-- FAQ Accordion End -->
                    </div>
                    <!-- FAQ Image Content Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our FAQs Section End -->

    <!-- Our Blog Section Start -->
    <div class="our-blog">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Latest Blog</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Explore Our Latest Craft Stories</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Post Item List Start -->
                    <div class="post-item-list">
                        <!-- Post Item Start -->
                        <div class="post-item wow fadeInUp">
                            <div class="post-item-image">
                                <a href="/blog" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="/assets/images/post-1.jpg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="post-item-body">                           
                                <div class="post-item-content">
                                    <h2><a href="/blog">Transform Your Home with Timeless Handmade Decor</a></h2>
                                </div>
                                <div class="post-item-btn">
                                    <a href="/blog" class="readmore-btn">Read More</a>
                                </div>
                            </div>
                        </div>
                        <!-- Post Item End -->

                        <!-- Post Item Start -->
                        <div class="post-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="post-item-image">
                                <a href="/blog" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="/assets/images/post-2.jpg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="post-item-body">                        
                                <div class="post-item-content">
                                    <h2><a href="/blog">Explore the Beauty of Traditional Artisan Pottery</a></h2>
                                </div>
                                <div class="post-item-btn">
                                    <a href="/blog" class="readmore-btn">Read More</a>
                                </div>
                            </div>
                        </div>
                        <!-- Post Item End -->
    
                        <!-- Post Item Start -->
                        <div class="post-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="post-item-image">
                                <a href="/blog" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="/assets/images/post-3.jpg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <div class="post-item-body">
                                <div class="post-item-content">
                                    <h2><a href="/blog">Sustainable Handmade Products for Modern Living</a></h2>
                                </div>
                                <div class="post-item-btn">
                                    <a href="/blog" class="readmore-btn">Read More</a>
                                </div>
                            </div>
                        </div>
                        <!-- Post Item End -->
                    </div>
                    <!-- Post Item List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Blog Section End -->

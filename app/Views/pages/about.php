    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('nav.about')) ?></h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= \App\Core\Lang::url('/') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.home')) ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars(\App\Core\Lang::t('nav.about')) ?></li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- About Us Section Start -->
    <div class="about-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6">
                    <!-- About Us Content Start -->
                    <div class="about-us-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <span class="section-sub-title wow fadeInUp"><?= htmlspecialchars(\App\Core\Lang::t('about.section_label')) ?></span>
                            <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('about.title')) ?></h2>
                            <p class="wow fadeInUp"><?= htmlspecialchars(\App\Core\Lang::t('home.brand_story_1')) ?></p>
                            <p class="wow fadeInUp" data-wow-delay="0.2s"><?= htmlspecialchars(\App\Core\Lang::t('home.brand_story_2')) ?></p>
                            <p class="wow fadeInUp" data-wow-delay="0.4s"><?= htmlspecialchars(\App\Core\Lang::t('home.brand_story_3')) ?></p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Us Footer Start -->
                        <div class="about-us-footer wow fadeInUp" data-wow-delay="0.6s">
                            <!-- About us Button Start -->
                            <div class="about-us-btn">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="btn-default"><?= htmlspecialchars(\App\Core\Lang::t('home.shop_now')) ?></a>
                            </div>
                            <!-- About us Button End -->
                        </div>
                        <!-- About Us Footer End -->
                    </div>
                    <!-- About Us Content End -->
                </div>

                <div class="col-xl-6">
                    <!-- About us Image Box Start -->
                    <div class="about-us-image-box wow fadeInUp" data-wow-delay="0.2s">
                        <!-- About Image Box 1 Start -->
                        <div class="about-image-box-1">
                            <!-- About Image Start -->
                            <div class="about-image">
                                <figure class="image-anime">
                                    <img src="/assets/images/about-us-image-1.jpg" alt="">
                                </figure>
                            </div>
                            <!-- About Image End -->
                        </div>
                        <!-- About Image Box 1 End -->

                        <!-- About Image Box 2 Start -->
                        <div class="about-image-box-2">
                            <!-- About Image Start -->
                            <div class="about-image">
                                <figure class="image-anime">
                                    <img src="/assets/images/about-us-image-2.jpg" alt="">
                                </figure>
                            </div>
                            <!-- About Image End -->
                        </div>
                        <!-- About Image Box 2 End -->
                    </div>
                    <!-- About us Image Box End -->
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
                                    <span class="section-sub-title wow fadeInUp"><?= htmlspecialchars(\App\Core\Lang::t('about.category_cta')) ?></span>
                                    <h2><a href="<?= \App\Core\Lang::url('/boutique') ?>?categorie=cuisine-table"><?= htmlspecialchars(\App\Core\Lang::t('category.cuisine-table')) ?></a></h2>
                                </div>
                                <div class="category-highlighted-item-btn">
                                    <a href="<?= \App\Core\Lang::url('/boutique') ?>?categorie=cuisine-table" class="btn-default"><?= htmlspecialchars(\App\Core\Lang::t('home.shop_now')) ?></a>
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
                                    <span class="section-sub-title wow fadeInUp"><?= htmlspecialchars(\App\Core\Lang::t('about.category_cta')) ?></span>
                                    <h2><a href="<?= \App\Core\Lang::url('/boutique') ?>?categorie=maison-decoration"><?= htmlspecialchars(\App\Core\Lang::t('category.maison-decoration')) ?></a></h2>
                                </div>
                                <div class="category-highlighted-item-btn">
                                    <a href="<?= \App\Core\Lang::url('/boutique') ?>?categorie=maison-decoration" class="btn-default"><?= htmlspecialchars(\App\Core\Lang::t('home.shop_now')) ?></a>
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
    <!-- About Us Section End -->

    <!-- Why Choose Us Section Start -->
    <div class="why-choose-us">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Why Choose Item List Start -->
                    <div class="why-choose-item-list">
                        <!-- Why Choose Item Start -->
                        <div class="why-choose-item item-1 active wow fadeInUp">
                            <div class="why-choose-item-content">
                                <h3><?= htmlspecialchars(\App\Core\Lang::t('about.why_choose_title')) ?></h3>
                                <p><?= htmlspecialchars(\App\Core\Lang::t('about.why_choose_intro')) ?></p>
                            </div>
                            <div class="why-choose-item-btn">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="btn-default"><?= htmlspecialchars(\App\Core\Lang::t('home.shop_now')) ?></a>
                            </div>
                        </div>
                        <!-- Why Choose Item End -->

                        <!-- Why Choose Item Start -->
                        <div class="why-choose-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="why-choose-item-header">
                                <div class="icon-box">
                                    <img src="/assets/images/icon-why-choose-item-1.svg" alt="">
                                </div>
                                <div class="why-choose-item-content">
                                    <h3><?= htmlspecialchars(\App\Core\Lang::t('about.feature_1_title')) ?></h3>
                                    <p><?= htmlspecialchars(\App\Core\Lang::t('about.feature_1_desc')) ?></p>
                                </div>
                            </div>
                        </div>
                        <!-- Why Choose Item End -->

                        <!-- Why Choose Item Start -->
                        <div class="why-choose-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="why-choose-item-header">
                                <div class="icon-box">
                                    <img src="/assets/images/icon-why-choose-item-2.svg" alt="">
                                </div>
                                <div class="why-choose-item-content">
                                    <h3><?= htmlspecialchars(\App\Core\Lang::t('about.feature_2_title')) ?></h3>
                                    <p><?= htmlspecialchars(sprintf(\App\Core\Lang::t('about.feature_2_desc'), (int) \App\Models\Setting::get('return_policy_days', '14'))) ?></p>
                                </div>
                            </div>
                        </div>
                        <!-- Why Choose Item End -->

                        <!-- Why Choose Item Start -->
                        <div class="why-choose-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="why-choose-item-header">
                                <div class="icon-box">
                                    <img src="/assets/images/icon-why-choose-item-3.svg" alt="">
                                </div>
                                <div class="why-choose-item-content">
                                    <h3><?= htmlspecialchars(\App\Core\Lang::t('about.feature_3_title')) ?></h3>
                                    <p><?= htmlspecialchars(\App\Core\Lang::t('about.feature_3_desc')) ?></p>
                                </div>
                            </div>
                        </div>
                        <!-- Why Choose Item End -->
                    </div>
                    <!-- Why Choose Item List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose Us Section End -->

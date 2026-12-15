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
                                <h3><?= htmlspecialchars(\App\Models\EditorialContent::text('about.why_choose_title')) ?></h3>
                                <p><?= htmlspecialchars(\App\Models\EditorialContent::text('about.why_choose_intro')) ?></p>
                            </div>
                            <div class="why-choose-item-btn">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="btn-default"><?= htmlspecialchars(\App\Models\EditorialContent::text('home.shop_now')) ?></a>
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
                                    <h3><?= htmlspecialchars(\App\Models\EditorialContent::text('about.feature_1_title')) ?></h3>
                                    <p><?= htmlspecialchars(\App\Models\EditorialContent::text('about.feature_1_desc')) ?></p>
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
                                    <h3><?= htmlspecialchars(\App\Models\EditorialContent::text('about.feature_2_title')) ?></h3>
                                    <p><?= htmlspecialchars(sprintf(\App\Models\EditorialContent::text('about.feature_2_desc'), (int) \App\Models\Setting::get('return_policy_days', '14'))) ?></p>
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
                                    <h3><?= htmlspecialchars(\App\Models\EditorialContent::text('about.feature_3_title')) ?></h3>
                                    <p><?= htmlspecialchars(\App\Models\EditorialContent::text('about.feature_3_desc')) ?></p>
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

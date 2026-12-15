    <!-- About Us Section Start -->
    <div class="about-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6">
                    <!-- About Us Content Start -->
                    <div class="about-us-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <span class="section-sub-title wow fadeInUp"><?= htmlspecialchars(\App\Models\EditorialContent::text('about.section_label')) ?></span>
                            <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('about.title')) ?></h2>
                            <p class="wow fadeInUp"><?= htmlspecialchars(\App\Models\EditorialContent::text('home.brand_story_1')) ?></p>
                            <p class="wow fadeInUp" data-wow-delay="0.2s"><?= htmlspecialchars(\App\Models\EditorialContent::text('home.brand_story_2')) ?></p>
                            <p class="wow fadeInUp" data-wow-delay="0.4s"><?= htmlspecialchars(\App\Models\EditorialContent::text('home.brand_story_3')) ?></p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Us Footer Start -->
                        <div class="about-us-footer wow fadeInUp" data-wow-delay="0.6s">
                            <!-- About us Button Start -->
                            <div class="about-us-btn">
                                <a href="<?= \App\Core\Lang::url('/boutique') ?>" class="btn-default"><?= htmlspecialchars(\App\Models\EditorialContent::text('home.shop_now')) ?></a>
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
                                    <img src="<?= $aboutImage('story_first') ?>" alt="">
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
                                    <img src="<?= $aboutImage('story_second') ?>" alt="">
                                </figure>
                            </div>
                            <!-- About Image End -->
                        </div>
                        <!-- About Image Box 2 End -->
                    </div>
                    <!-- About us Image Box End -->
                </div>

            </div>
        </div>
    </div>
    <!-- About Us Section End -->

    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('nav.contact_us')) ?></h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= \App\Core\Lang::url('/') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.home')) ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars(\App\Core\Lang::t('nav.contact_us')) ?></li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Contact Us Start -->
    <div class="page-contact-us">
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <!-- Contact Us Content Start -->
                    <div class="contact-us-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <span class="section-sub-title wow fadeInUp"><?= htmlspecialchars(\App\Core\Lang::t('nav.contact_us')) ?></span>
                            <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('contact.heading')) ?></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s"><?= htmlspecialchars(\App\Core\Lang::t('contact.intro')) ?></p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Contact Image Box Start -->
                        <div class="contact-image-box wow fadeInUp" data-wow-delay="0.4s">
                            <!-- Contact Us Image Start -->
                            <div class="contact-us-image">
                                <figure class="image-anime">
                                    <img src="<?= htmlspecialchars(\App\Models\Setting::get('contact_image', '/assets/images/banner.avif')) ?>" alt="The Grace Collections by D&amp;G">
                                </figure>
                            </div>
                            <!-- Contact Us Image End -->

                            <!-- Contact Info List Start -->
                            <div class="contact-info-list">
                                <!-- Conatct Info Item Start -->
                                <div class="contact-info-item">
                                    <div class="icon-box">
                                        <img src="/assets/images/icon-phone-white.svg" alt="">
                                    </div>
                                    <div class="contact-info-content">
                                        <h3><?= htmlspecialchars(\App\Core\Lang::t('contact.call_us_on')) ?></h3>
                                        <p><a href="tel:<?= htmlspecialchars(\App\Models\Setting::get('contact_phone_tel', '+447466548996')) ?>"><?= htmlspecialchars(\App\Models\Setting::get('contact_phone_display', '07466 548996')) ?></a></p>
                                    </div>
                                </div>
                                <!-- Conatct Info Item End --> 

                                <!-- Conatct Info Item Start -->
                                <div class="contact-info-item">
                                    <div class="icon-box">
                                        <img src="/assets/images/icon-mail-white.svg" alt="">
                                    </div>
                                    <div class="contact-info-content">
                                        <h3><?= htmlspecialchars(\App\Core\Lang::t('contact.email_us_on')) ?></h3>
                                        <?php $contactEmail = \App\Models\Setting::get('contact_email', 'thegracecollectionsbydg@gmail.com'); ?>
                                        <p><a href="mailto:<?= htmlspecialchars($contactEmail) ?>"><?= htmlspecialchars($contactEmail) ?></a></p>
                                    </div>
                                </div>
                                <!-- Conatct Info Item End -->
                            </div>
                            <!-- Contact Info List End -->
                        </div>
                        <!-- Contact Image Box End -->
                    </div>
                    <!-- Contact Us Content End -->
                </div>

                <div class="col-xl-6">
                    <!-- Contact Form Start -->
                    <div class="contact-form">
                        <!-- Contact Form Content Start -->
                        <div class="contact-form-content">
                            <h3 class="wow fadeInUp"><?= htmlspecialchars(\App\Core\Lang::t('contact.get_in_touch')) ?></h3>
                        </div>
                        <!-- Contact Form Content End -->
                        
                        <!-- Contact Form Start -->
                        <form id="contactForm" action="<?= htmlspecialchars(\App\Core\Lang::url('/contact')) ?>" method="POST" data-toggle="validator" class="wow fadeInUp" data-wow-delay="0.4s" data-success-message="<?= htmlspecialchars(\App\Core\Lang::t('contact.form_success')) ?>">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <input type="text" name="fname" class="form-control" id="fname" placeholder="<?= htmlspecialchars(\App\Core\Lang::t('contact.form_first_name')) ?>" required>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-md-6">
                                    <input type="text" name="lname" class="form-control" id="lname" placeholder="<?= htmlspecialchars(\App\Core\Lang::t('contact.form_last_name')) ?>" required>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-md-6">
                                    <input type="email" name ="email" class="form-control" id="email" placeholder="<?= htmlspecialchars(\App\Core\Lang::t('contact.form_email')) ?>" required>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-md-6">
                                    <input type="text" name="phone" class="form-control" id="phone" placeholder="<?= htmlspecialchars(\App\Core\Lang::t('contact.form_phone')) ?>" required>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-md-12">
                                    <textarea name="message" class="form-control" id="message" rows="5" placeholder="<?= htmlspecialchars(\App\Core\Lang::t('contact.form_message')) ?>"></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="col-md-12">
                                    <div class="contact-form-btn">
                                        <button type="submit" class="btn-default disabled"><?= htmlspecialchars(\App\Core\Lang::t('contact.form_submit')) ?></button>
                                        <div id="msgSubmit" class="h3 d-none mb-0"></div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!-- Contact Form End -->
                    </div>
                    <!-- Contact Form End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Contact Us Start -->

    <!-- Google Map Start -->
    <div class="google-map">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp"><?= htmlspecialchars(\App\Core\Lang::t('contact.visit_location')) ?></span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Core\Lang::t('contact.find_us_here')) ?></h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Google Map IFrame Start -->
                    <div class="google-map-iframe wow fadeInUp" data-wow-delay="0.4s">
                        <iframe src="https://www.google.com/maps?q=<?= urlencode(\App\Models\Setting::get('contact_address', '7 Dove Road, SG1 3YJ, United Kingdom')) ?>&output=embed" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Google Map IFrame End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Google Map End -->


    <!-- Footer Benefits Start -->
    <div class="footer-benefits light-section">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <!-- Footer Benefit Item List Start -->
                    <div class="footer-benefit-item-list">
                        <!-- Footer Benefit Item Start -->
                        <div class="footer-benefit-item wow fadeInUp">
                            <div class="icon-box">
                                <img src="/assets/images/icon-footer-benefit-1.svg" alt="">
                            </div>
                            <div class="footer-benefit-item-content">
                                <h2><a href="<?= \App\Core\Lang::url('/commande') ?>"><?= htmlspecialchars(\App\Core\Lang::t('footer.benefit_1')) ?></a></h2>
                            </div>
                        </div>
                        <!-- Footer Benefit Item End -->

                        <!-- Footer Benefit Item Start -->
                        <div class="footer-benefit-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <img src="/assets/images/icon-footer-benefit-2.svg" alt="">
                            </div>
                            <div class="footer-benefit-item-content">
                                <h2><a href="<?= \App\Core\Lang::url('/boutique') ?>"><?= htmlspecialchars(\App\Core\Lang::t('footer.benefit_2')) ?></a></h2>
                            </div>
                        </div>
                        <!-- Footer Benefit Item End -->

                        <!-- Footer Benefit Item Start -->
                        <div class="footer-benefit-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <img src="/assets/images/icon-footer-benefit-3.svg" alt="">
                            </div>
                            <div class="footer-benefit-item-content">
                                <h2><a href="<?= \App\Core\Lang::url('/retours') ?>"><?= htmlspecialchars(\App\Core\Lang::t('footer.benefit_3')) ?></a></h2>
                            </div>
                        </div>
                        <!-- Footer Benefit Item End -->

                        <!-- Footer Benefit Item Start -->
                        <div class="footer-benefit-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="icon-box">
                                <img src="/assets/images/icon-footer-benefit-4.svg" alt="">
                            </div>
                            <div class="footer-benefit-item-content">
                                <h2><a href="<?= \App\Core\Lang::url('/livraison') ?>"><?= htmlspecialchars(\App\Core\Lang::t('footer.benefit_4')) ?></a></h2>
                            </div>
                        </div>
                        <!-- Footer Benefit Item End -->
                    </div>
                    <!-- Footer Benefit Item List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Footer Benefits End -->

    <!-- Main Footer Start -->
    <footer class="main-footer dark-section">
        <div class="container">
            <div class="row">
                <div class="col-xl-3">
                    <!-- Footer Header Start -->
		            <div class="about-footer">
                        <!-- Footer Logo Start -->
                        <div class="footer-logo">
                            <img src="/assets/images/logo-dg.png" alt="The Grace Collections by D&amp;G">
                        </div>
                        <!-- Footer Logo End -->

                        <!-- About Footer Content Start -->
                        <div class="about-footer-content">
                            <p><?= htmlspecialchars(\App\Core\Lang::t('footer.about_text')) ?></p>
                        </div>
                        <!-- About Footer Content End -->

                        <!-- Footer Socials Links Start -->
                        <div class="footer-social-links">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-pinterest-p"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <!-- Footer Socials Links End -->
                    </div>
                    <!-- Footer Header End -->
                </div>

                <div class="col-xl-9">
                    <!-- Footer Links Box Start -->
                    <div class="footer-links-box">
                        <!-- Footer Links Start -->
                        <div class="footer-links">
                            <h2><?= htmlspecialchars(\App\Core\Lang::t('nav.pages')) ?></h2>
                            <ul>
                                <li><a href="<?= \App\Core\Lang::url('/') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.home')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/a-propos') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.about')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/boutique') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.shop')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/blog') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.blog')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/temoignages') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.testimonials')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/faq') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.faq')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/contact') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.contact_us')) ?></a></li>
                            </ul>
                        </div>
                        <!-- Footer Links End -->

                        <!-- Footer Links Start -->
                        <div class="footer-links">
                            <h2>Customer Support</h2>
                            <ul>
                                <li><a href="<?= \App\Core\Lang::url('/compte/adresses') ?>">Shipping Information</a></li>
                                <li><a href="<?= \App\Core\Lang::url('/retours') ?>">Return Policy</a></li>
                                <li><a href="<?= \App\Core\Lang::url('/commande/confirmation') ?>">Order Tracking</a></li>
                                <li><a href="<?= \App\Core\Lang::url('/livraison') ?>">Delivery Policy</a></li>
                                <li><a href="<?= \App\Core\Lang::url('/retours') ?>">Cancellation Policy</a></li>
                            </ul>
                        </div>
                        <!-- Footer Links End -->

                        <!-- Footer Links Start -->
                        <div class="footer-links">
                            <h2>Governance</h2>
                            <ul>
                                <li><a href="<?= \App\Core\Lang::url('/confidentialite') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.privacy')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/cgv') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.terms')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/livraison') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.delivery')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/boutique') ?>">Secure Payments</a></li>
                                <li><a href="<?= \App\Core\Lang::url('/boutique') ?>">Accessibility</a></li>
                            </ul>
                        </div>
                        <!-- Footer Links End -->

                        <!-- Footer Links Start -->
                        <div class="footer-links">
                            <h2>Collections</h2>
                            <ul>
                                <li><a href="<?= \App\Core\Lang::url('/boutique') ?>">New Arrivals</a></li>
                                <li><a href="<?= \App\Core\Lang::url('/boutique') ?>"><?= htmlspecialchars(\App\Core\Lang::t('nav.best_sellers')) ?></a></li>
                                <li><a href="<?= \App\Core\Lang::url('/boutique') ?>">Home Decor</a></li>
                                <li><a href="<?= \App\Core\Lang::url('/boutique') ?>">Handmade Gifts</a></li>
                                <li><a href="<?= \App\Core\Lang::url('/boutique') ?>">Wall Art</a></li>
                            </ul>
                        </div>
                        <!-- Footer Links End -->
                    </div>
                    <!-- Footer Links Box End -->
                </div>

                <div class="col-lg-12">
                    <!-- Footer Body Start -->
                    <div class="footer-body">
                        <!-- Footer Newsletter Form Start -->
                        <div class="footer-newsletter-form">
                            <form id="newslettersForm" action="#" method="POST">
                                <div class="form-group">
                                    <input type="email" name="mail" class="form-control" id="mail" placeholder="Enter Your Email" required>
                                    <button type="submit" class="btn-default btn-highlighted btn-accent">Subscribe Now</button>
                                </div>
                            </form>
                        </div>
                        <!-- Footer Newsletter Form End -->

                        <!-- Footer Payment Options Start -->
                        <div class="footer-payment-options">
                            <ul>
                                <li><a href="#"><img src="/assets/images/icon-payment-option-1.svg" alt=""></a></li>
                                <li><a href="#"><img src="/assets/images/icon-payment-option-2.svg" alt=""></a></li>
                                <li><a href="#"><img src="/assets/images/icon-payment-option-3.svg" alt=""></a></li>
                                <li><a href="#"><img src="/assets/images/icon-payment-option-4.svg" alt=""></a></li>
                                <li><a href="#"><img src="/assets/images/icon-payment-option-5.svg" alt=""></a></li>
                                <li><a href="#"><img src="/assets/images/icon-payment-option-6.svg" alt=""></a></li>
                            </ul>
                        </div>
                        <!-- Footer Payment Options End -->
                    </div>
                    <!-- Footer Body End -->
                </div>
            </div>
        </div>

        <!-- Footer Copyright Start -->
        <div class="footer-copyright">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Footer Copyright Text Start -->
                        <div class="footer-copyright-text">
                            <p>Copyright © 2026 All Rights Reserved.</p>
                        </div>
                        <!-- Footer Copyright Text End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Copyright End -->
    </footer>
    <!-- Main Footer End -->

    <!-- Jquery Library File -->
    <script src="/assets/js/jquery.min.js"></script>
    <!-- Bootstrap js file -->
    <script src="/assets/js/bootstrap.min.js"></script>
    <!-- Validator js file -->
    <script src="/assets/js/validator.min.js"></script>
    <!-- SlickNav js file -->
    <script src="/assets/js/jquery.slicknav.js"></script>
    <!-- Swiper js file -->
    <script src="/assets/js/swiper-bundle.min.js"></script>
    <!-- Counter js file -->
    <script src="/assets/js/jquery.waypoints.min.js"></script>
    <script src="/assets/js/counter.min.js"></script>
    <!-- Magnific js file -->
    <script src="/assets/js/jquery.magnific-popup.min.js"></script>
    <!-- SmoothScroll -->
    <script src="/assets/js/lenis.min.js"></script>
    <!-- Parallax js -->
    <script src="/assets/js/parallaxie.js"></script>
    <!-- MagicCursor js file -->
    <script src="/assets/js/gsap.min.js"></script>
    <script src="/assets/js/magiccursor.js"></script>
    <!-- Text Effect js file -->
    <script src="/assets/js/SplitText.min.js"></script>
    <script src="/assets/js/ScrollTrigger.min.js"></script>
    <!-- YTPlayer js File -->
    <script src="/assets/js/jquery.mb.YTPlayer.min.js"></script>
    <!-- Wow js file -->
    <script src="/assets/js/wow.min.js"></script>
    <!-- Main Custom js file -->
    <script src="/assets/js/function.js"></script>

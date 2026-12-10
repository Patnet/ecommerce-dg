    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Refund Policy</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Refund policy</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

     <!-- Page Refund Return Policy Start -->
    <div class="page-refund-return-policy">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar">
                        <!-- Page Category List Start -->
                        <div class="page-category-list privacy-policy-sidebar-list wow fadeInUp">
                            <ul>
                                <li><a href="#refund_1">1. Return policy</a></li>
                                <li><a href="#refund_2">2. Accepted returns</a></li>
                                <li><a href="#refund_3">3. Non-returnable items</a></li>
                                <li><a href="#refund_4">4. Return process</a></li>
                                <li><a href="#refund_5">5. Refunds</a></li>
                                <li><a href="#refund_6">6. Damaged or incorrect items</a></li>
                            </ul>
                        </div>
                        <!-- Page Category List End -->

                        <!-- Sidebar CTA Box Start -->
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.2s">
                            <h2 class="sidebar-cta-title">Need some help or want to chat</h2>
                            <ul>
                                <?php $legalEmail = \App\Models\Setting::get('contact_email', 'thegracecollectionsbydg@gmail.com'); $returnDays = (int) \App\Models\Setting::get('return_policy_days', '14'); ?>
                                <li><a href="tel:<?= htmlspecialchars(\App\Models\Setting::get('contact_phone_tel', '+447466548996')) ?>"><img src="/assets/images/icon-phone-primary.svg" alt=""><?= htmlspecialchars(\App\Models\Setting::get('contact_phone_display', '07466 548996')) ?></a></li>
                                <li><a href="mailto:<?= htmlspecialchars($legalEmail) ?>"><img src="/assets/images/icon-mail-primary.svg" alt=""><?= htmlspecialchars($legalEmail) ?></a></li>
                            </ul>
                        </div>
                        <!-- Sidebar CTA Box End -->
                    </div>
                    <!-- Page Single Sidebar Start -->
                </div>

                <div class="col-lg-8">
                    <!-- Privacy Policy Entry Start -->
                    <div class="privacy-policy-entry">
                        <!-- Privacy Policy Entry Header Start -->
                        <div class="privacy-policy-entry-header wow fadeInUp">
                            <h3>Return Policy</h3>
                            <p>We want you to be happy with your purchase from <a href="/">The Grace Collections by D&amp;G</a>. If you are not completely satisfied, you may return eligible items within <span><?= $returnDays ?> days</span> of delivery for a refund or exchange.</p>
                        </div>
                        <!-- Privacy Policy Entry Header End -->

                        <div class="privacy-policy-entry-item" id="refund_1">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">1. Return policy</h2>
                                <p class="wow fadeInUp">Eligible items may be returned within <?= $returnDays ?> days of delivery for a refund or exchange, subject to the conditions below.</p>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="refund_2">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">2. Accepted returns</h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>Items must be unused, in original condition, and returned with original packaging where possible</li>
                                    <li>Proof of purchase or order confirmation is required</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="refund_3">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">3. Non-returnable items</h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li><span>Ceramic dishes are non-returnable and non-refundable</span> due to their fragile nature</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="refund_4">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">4. Return process</h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box number-list wow fadeInUp">
                                <ul>
                                    <li>Contact our customer support within <?= $returnDays ?> days of receiving your order</li>
                                    <li>Provide your order number and reason for return</li>
                                    <li>Once approved, return instructions will be provided</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="refund_5">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">5. Refunds</h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>Refunds are processed after inspection of the returned item</li>
                                    <li>Original shipping costs may be non-refundable unless the item arrived damaged or incorrect</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="refund_6">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">6. Damaged or incorrect items</h2>
                                <p class="wow fadeInUp">If your order arrives damaged or incorrect, contact us within <span>48 hours</span> of delivery with photos of the item and packaging.</p>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul class="contact-list-box">
                                    <li>For return and refund queries, contact us:</li>
                                    <li><b>E-mail:</b> <a href="mailto:<?= htmlspecialchars($legalEmail) ?>"> <?= htmlspecialchars($legalEmail) ?></a></li>
                                    <li><b>Phone:</b> <a href="tel:<?= htmlspecialchars(\App\Models\Setting::get('contact_phone_tel', '+447466548996')) ?>"> <?= htmlspecialchars(\App\Models\Setting::get('contact_phone_display', '07466 548996')) ?></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Privacy Policy Entry End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Refund Return Policy End -->

    <header class="compact-page-heading">
        <div class="container">
            <h1><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.page_title')) ?></h1>
            <p><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.intro')) ?></p>
        </div>
    </header>

     <!-- Page Delivery Policy Start -->
    <div class="page-delivery-policy">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar">
                        <!-- Page Category List Start -->
                        <div class="page-category-list privacy-policy-sidebar-list wow fadeInUp">
                            <ul>
                                <li><a href="#delivery_1"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.processing_title')) ?></a></li>
                                <li><a href="#delivery_2"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.methods_title')) ?></a></li>
                                <li><a href="#delivery_3"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.costs_title')) ?></a></li>
                                <li><a href="#delivery_4"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.uk_nav')) ?></a></li>
                                <li><a href="#delivery_6"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.tracking_title')) ?></a></li>
                                <li><a href="#delivery_7"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.destinations_title')) ?></a></li>
                                <li><a href="#delivery_8"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.address_title')) ?></a></li>
                                <li><a href="#delivery_9"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.packages_nav')) ?></a></li>
                                <li><a href="#delivery_10"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.changes_title')) ?></a></li>
                            </ul>
                        </div>
                        <!-- Page Category List End -->

                        <!-- Sidebar CTA Box Start -->
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.2s">
                            <h2 class="sidebar-cta-title"><?= htmlspecialchars(\App\Core\Lang::t('policy.help')) ?></h2>
                            <ul>
                                <?php $legalEmail = \App\Models\Setting::get('contact_email', 'thegracecollectionsbydg@gmail.com'); ?>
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
                            <h3><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.updated')) ?></h3>
                            <p><?= sprintf(htmlspecialchars(\App\Models\EditorialContent::text('delivery.summary')), '<a href="' . \App\Core\Lang::url('/') . '">The Grace Collections by D&amp;G</a>') ?></p>
                        </div>
                        <!-- Privacy Policy Entry Header End -->

                        <div class="privacy-policy-entry-item" id="delivery_1">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.processing_title')) ?></h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li><?= sprintf(htmlspecialchars(\App\Models\EditorialContent::text('delivery.processing_time')), '<span>' . htmlspecialchars(\App\Models\EditorialContent::text('delivery.business_day')) . '</span>') ?></li>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.processing_cutoff')) ?></li>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.processing_tracking')) ?></li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_2">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.methods_title')) ?></h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp">
                                <ul>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.methods_available')) ?></li>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.estimates')) ?></li>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.delays')) ?></li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_3">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.costs_title')) ?></h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp">
                                <ul>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.costs_basis')) ?></li>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.free_shipping')) ?></li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_4">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.uk_title')) ?></h2>
                                <p class="wow fadeInUp"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.uk_summary')) ?></p>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.uk_customer_charges')) ?></li>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.uk_additional_charges')) ?></li>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.uk_processing')) ?></li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_6">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.tracking_title')) ?></h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp">
                                <ul>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.tracking_confirmation')) ?></li>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.tracking_updates')) ?></li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_7">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.destinations_title')) ?></h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp">
                                <ul>
                                    <li><?= sprintf(htmlspecialchars(\App\Models\EditorialContent::text('delivery.destinations_current')), '<span>' . htmlspecialchars(\App\Models\EditorialContent::text('delivery.united_kingdom')) . '</span>') ?></li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_8">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.address_title')) ?></h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp">
                                <ul>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.address_check')) ?></li>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.address_correct')) ?></li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_9">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.packages_title')) ?></h2>
                                <p class="wow fadeInUp"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.packages_help')) ?></p>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_10">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.changes_title')) ?></h2>
                                <p class="wow fadeInUp"><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.changes_help')) ?></p>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul class="contact-list-box">
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('delivery.contact')) ?></li>
                                    <li><b><?= htmlspecialchars(\App\Core\Lang::t('policy.email')) ?></b> <a href="mailto:<?= htmlspecialchars($legalEmail) ?>"> <?= htmlspecialchars($legalEmail) ?></a></li>
                                    <li><b><?= htmlspecialchars(\App\Core\Lang::t('policy.phone')) ?></b> <a href="tel:<?= htmlspecialchars(\App\Models\Setting::get('contact_phone_tel', '+447466548996')) ?>"> <?= htmlspecialchars(\App\Models\Setting::get('contact_phone_display', '07466 548996')) ?></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Privacy Policy Entry End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Delivery Policy End -->

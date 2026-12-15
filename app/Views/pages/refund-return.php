    <header class="compact-page-heading">
        <div class="container">
            <h1><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.page_title')) ?></h1>
            <p><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.intro')) ?></p>
        </div>
    </header>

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
                                <li><a href="#refund_1"><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.policy_title')) ?></a></li>
                                <li><a href="#refund_2"><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.accepted_title')) ?></a></li>
                                <li><a href="#refund_3"><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.excluded_title')) ?></a></li>
                                <li><a href="#refund_4"><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.process_title')) ?></a></li>
                                <li><a href="#refund_5"><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.refunds_title')) ?></a></li>
                                <li><a href="#refund_6"><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.damaged_title')) ?></a></li>
                            </ul>
                        </div>
                        <!-- Page Category List End -->

                        <!-- Sidebar CTA Box Start -->
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.2s">
                            <h2 class="sidebar-cta-title"><?= htmlspecialchars(\App\Core\Lang::t('policy.help')) ?></h2>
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
                            <h3><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.summary_title')) ?></h3>
                            <p><?= sprintf(
                                htmlspecialchars(\App\Models\EditorialContent::text('returns.summary')),
                                '<a href="' . \App\Core\Lang::url('/') . '">The Grace Collections by D&amp;G</a>',
                                '<span>' . sprintf(htmlspecialchars(\App\Models\EditorialContent::text('returns.return_days')), $returnDays) . '</span>'
                            ) ?></p>
                        </div>
                        <!-- Privacy Policy Entry Header End -->

                        <div class="privacy-policy-entry-item" id="refund_1">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.policy_title')) ?></h2>
                                <p class="wow fadeInUp"><?= sprintf(htmlspecialchars(\App\Models\EditorialContent::text('returns.eligibility')), $returnDays) ?></p>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="refund_2">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.accepted_title')) ?></h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.accepted_condition')) ?></li>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.accepted_proof')) ?></li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="refund_3">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.excluded_title')) ?></h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li><?= sprintf(htmlspecialchars(\App\Models\EditorialContent::text('returns.exclusion')), '<span>' . htmlspecialchars(\App\Models\EditorialContent::text('returns.ceramic_dishes')) . '</span>') ?></li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="refund_4">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.process_title')) ?></h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box number-list wow fadeInUp">
                                <ul>
                                    <li><?= sprintf(htmlspecialchars(\App\Models\EditorialContent::text('returns.process_deadline')), $returnDays) ?></li>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.process_reason')) ?></li>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.process_instructions')) ?></li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="refund_5">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.refunds_title')) ?></h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.refunds_inspection')) ?></li>
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.refunds_shipping')) ?></li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="refund_6">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.damaged_title')) ?></h2>
                                <p class="wow fadeInUp"><?= sprintf(htmlspecialchars(\App\Models\EditorialContent::text('returns.damaged_instructions')), '<span>' . htmlspecialchars(\App\Models\EditorialContent::text('returns.damage_hours')) . '</span>') ?></p>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul class="contact-list-box">
                                    <li><?= htmlspecialchars(\App\Models\EditorialContent::text('returns.contact')) ?></li>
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
    <!-- Page Refund Return Policy End -->

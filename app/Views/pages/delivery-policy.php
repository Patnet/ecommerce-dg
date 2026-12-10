    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Shipping Policy</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Shipping policy</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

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
                                <li><a href="#delivery_1">1. Order processing</a></li>
                                <li><a href="#delivery_2">2. Shipping methods & delivery times</a></li>
                                <li><a href="#delivery_3">3. Shipping costs</a></li>
                                <li><a href="#delivery_4">4. UK customs, taxes & fees</a></li>
                                <li><a href="#delivery_5">5. EU customs, taxes & fees</a></li>
                                <li><a href="#delivery_6">6. Order tracking</a></li>
                                <li><a href="#delivery_7">7. Shipping destinations</a></li>
                                <li><a href="#delivery_8">8. Address accuracy</a></li>
                                <li><a href="#delivery_9">9. Lost, damaged or delayed packages</a></li>
                                <li><a href="#delivery_10">10. Order changes & cancellations</a></li>
                            </ul>
                        </div>
                        <!-- Page Category List End -->

                        <!-- Sidebar CTA Box Start -->
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.2s">
                            <h2 class="sidebar-cta-title">Need some help or want to chat</h2>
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
                            <h3>Last updated: 6th December, 2026</h3>
                            <p>Thank you for shopping with <a href="/">The Grace Collections by D&amp;G</a>. This policy explains how we ship your order, what it costs, and what to expect after you buy.</p>
                        </div>
                        <!-- Privacy Policy Entry Header End -->

                        <div class="privacy-policy-entry-item" id="delivery_1">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">1. Order processing</h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>Except as otherwise stated on our website, orders are processed within <span>1 business day</span> (excluding holidays)</li>
                                    <li>Orders placed after noon, or on weekends and holidays, may begin processing the next business day</li>
                                    <li>You'll receive a confirmation email with tracking as soon as your order ships, if the shipping method supports it</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_2">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">2. Shipping methods & delivery times</h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp">
                                <ul>
                                    <li>Available shipping methods and estimated delivery times are shown at checkout</li>
                                    <li>Delivery times are estimates, not guarantees, and begin once your order ships</li>
                                    <li>They may be affected by carrier delays, weather, or other events outside our control</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_3">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">3. Shipping costs</h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp">
                                <ul>
                                    <li>Shipping charges are calculated at checkout based on your destination, order weight, and selected shipping method</li>
                                    <li>Free standard shipping may be available on selected orders, as displayed at checkout</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_4">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">4. United Kingdom customs, taxes and other applicable fees</h2>
                                <p class="wow fadeInUp">For orders shipped to the United Kingdom, taxes, duties, and import fees may apply. Where available, these charges will be calculated and collected at checkout, and shown before you place your order.</p>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>If taxes or duties are not collected at checkout, they may be due before or at delivery and are the customer's responsibility unless otherwise stated</li>
                                    <li>Additional import charges, customs duties, VAT, brokerage fees, or carrier handling fees may be due when your order arrives, determined by UK customs authorities and/or the carrier</li>
                                    <li>Customs processing may also affect delivery times &mdash; we recommend checking your local import rules before placing an order</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_5">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">5. European Union customs, taxes and other applicable fees</h2>
                                <p class="wow fadeInUp">Orders shipped to countries in the European Union may be subject to VAT, customs duties, import taxes, and carrier brokerage or handling fees. Where available, these will be calculated and shown at checkout before you place your order.</p>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>If checkout states that duties and taxes are prepaid, you should not be asked to pay additional import charges at delivery</li>
                                    <li>If checkout does not state this, you may be required to pay VAT, customs duties, import taxes, or handling fees before or at delivery</li>
                                    <li>Import charges are determined by EU customs authorities and/or the carrier, and may vary based on destination, product classification, value, and shipping method</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_6">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">6. Order tracking</h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp">
                                <ul>
                                    <li>Once your order ships, we'll email you a confirmation with a tracking number and link, if applicable</li>
                                    <li>Please note tracking information may take time to update after you receive it</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_7">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">7. Shipping destinations</h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp">
                                <ul>
                                    <li>We currently ship to the <span>United Kingdom</span></li>
                                    <li>International orders may be subject to customs duties, import taxes, fees, and customs delays; any charges collected at checkout will be shown before you complete your purchase</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_8">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">8. Address accuracy</h2>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp">
                                <ul>
                                    <li>Please check your shipping address at checkout</li>
                                    <li>Contact us as soon as possible if you need to correct it</li>
                                </ul>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_9">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">9. Lost, damaged, or delayed packages</h2>
                                <p class="wow fadeInUp">If your order is lost, damaged, or delayed, contact us and we will help you work with the carrier.</p>
                            </div>
                        </div>

                        <div class="privacy-policy-entry-item" id="delivery_10">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">10. Order changes & cancellations</h2>
                                <p class="wow fadeInUp">Need to change or cancel your order? Contact us as soon as possible. We may be able to accommodate changes before your order ships, but once it's in transit we're unable to modify it. Refunds for cancelled or delayed orders will be processed promptly to the original payment method where possible.</p>
                            </div>

                            <div class="privacy-policy-entry-item-content-box wow fadeInUp" data-wow-delay="0.2s">
                                <ul class="contact-list-box">
                                    <li>Questions? Contact our team:</li>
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
    <!-- Page Delivery Policy End -->

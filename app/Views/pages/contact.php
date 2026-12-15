<?php
$contactPhone = \App\Models\Setting::get('contact_phone_tel', '+447466548996');
$contactPhoneDisplay = \App\Models\Setting::get('contact_phone_display', '07466 548996');
$contactEmail = \App\Models\Setting::get('contact_email', 'thegracecollectionsbydg@gmail.com');
?>

<main class="contact-page">
    <header class="compact-page-heading">
        <div class="container">
            <h1><?= htmlspecialchars(\App\Models\EditorialContent::text('contact.page_title')) ?></h1>
            <p><?= htmlspecialchars(\App\Models\EditorialContent::text('contact.intro')) ?></p>
        </div>
    </header>

    <div class="container">
        <div class="contact-page-layout">
            <div class="contact-page-actions">
                <a class="contact-page-action" href="tel:<?= htmlspecialchars($contactPhone) ?>">
                    <img src="/assets/images/icon-phone-primary.svg" alt="" width="20" height="20">
                    <span>
                        <strong><?= htmlspecialchars(\App\Models\EditorialContent::text('contact.call_action')) ?></strong>
                        <span class="contact-page-address"><?= htmlspecialchars($contactPhoneDisplay) ?></span>
                    </span>
                </a>
                <a class="contact-page-action" href="mailto:<?= htmlspecialchars($contactEmail) ?>">
                    <img src="/assets/images/icon-mail-primary.svg" alt="" width="20" height="20">
                    <span>
                        <strong><?= htmlspecialchars(\App\Models\EditorialContent::text('contact.email_action')) ?></strong>
                        <span class="contact-page-address"><?= htmlspecialchars($contactEmail) ?></span>
                    </span>
                </a>
            </div>

            <section class="contact-form" aria-labelledby="contact-form-title">
                <div class="contact-form-content">
                    <h2 id="contact-form-title"><?= htmlspecialchars(\App\Models\EditorialContent::text('contact.get_in_touch')) ?></h2>
                </div>
                <form id="contactForm" action="<?= htmlspecialchars(\App\Core\Lang::url('/contact')) ?>" method="POST" data-error-message="<?= htmlspecialchars(\App\Models\EditorialContent::text('contact.form_send_failed')) ?>" data-success-message="<?= htmlspecialchars(\App\Models\EditorialContent::text('contact.form_success')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="fname" class="form-label"><?= htmlspecialchars(\App\Models\EditorialContent::text('contact.form_first_name')) ?></label>
                            <input placeholder="<?= htmlspecialchars(\App\Core\Lang::t('auth.first_placeholder')) ?>" type="text" name="fname" class="form-control" id="fname" autocomplete="given-name" required>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="lname" class="form-label"><?= htmlspecialchars(\App\Models\EditorialContent::text('contact.form_last_name')) ?></label>
                            <input placeholder="<?= htmlspecialchars(\App\Core\Lang::t('auth.last_placeholder')) ?>" type="text" name="lname" class="form-control" id="lname" autocomplete="family-name" required>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="email" class="form-label"><?= htmlspecialchars(\App\Models\EditorialContent::text('contact.form_email')) ?></label>
                            <span class="dg-email-field"><i class="fa-solid fa-envelope" aria-hidden="true"></i><input placeholder="<?= htmlspecialchars(\App\Core\Lang::t('auth.email_placeholder')) ?>" type="email" name="email" class="form-control" id="email" autocomplete="email" required></span>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="phone" class="form-label"><?= htmlspecialchars(\App\Models\EditorialContent::text('contact.form_phone')) ?></label>
                            <input placeholder="<?= htmlspecialchars(\App\Core\Lang::t('account.address_phone')) ?>" type="tel" name="phone" class="form-control" id="phone" autocomplete="tel">
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="message" class="form-label"><?= htmlspecialchars(\App\Models\EditorialContent::text('contact.form_message')) ?></label>
                            <textarea placeholder="<?= htmlspecialchars(\App\Models\EditorialContent::text('contact.message_placeholder')) ?>" name="message" class="form-control" id="message" rows="5" aria-describedby="contact-message-help" required></textarea>
                            <p class="form-text" id="contact-message-help"><?= htmlspecialchars(\App\Models\EditorialContent::text('contact.order_help')) ?></p>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-md-12">
                            <div class="contact-form-btn">
                                <button type="submit" class="btn-default"><?= htmlspecialchars(\App\Models\EditorialContent::text('contact.form_submit')) ?></button>
                                <div id="msgSubmit" role="status" class="mb-0"></div>
                            </div>
                        </div>
                    </div>
                </form>
            </section>

            <div class="contact-page-photo">
                <img src="<?= htmlspecialchars(\App\Models\Setting::get('contact_editorial_image', '/assets/images/contact-dg-gi.webp')) ?>" alt="" width="960" height="720"
                     loading="lazy" decoding="async">
            </div>
        </div>
    </div>
</main>

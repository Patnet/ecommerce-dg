<?php

use App\Core\Csrf;
use App\Core\Lang;
use App\Models\Product;
use App\Models\ProductImage;

$newsletterProduct = Product::findBySlug('torc-candle-luxury-collection-diffuser-900ml') ?? $featuredProducts[0] ?? null;
$newsletterImage = $homeNewsletterImage ?? ($newsletterProduct === null ? null : (ProductImage::forProduct((int) $newsletterProduct['id'])[0]['url'] ?? null));
?>
<dialog id="home-newsletter" class="home-newsletter" aria-labelledby="home-newsletter-title" aria-describedby="home-newsletter-copy">
    <div class="home-newsletter-layout<?= $newsletterImage === null ? ' home-newsletter-text-only' : '' ?>">
        <?php if ($newsletterImage !== null): ?>
            <div class="home-newsletter-visual">
                <img src="<?= htmlspecialchars($newsletterImage) ?>" alt="" loading="lazy" decoding="async">
            </div>
        <?php endif; ?>
        <div class="home-newsletter-content">
            <button type="button" class="home-newsletter-close" data-newsletter-close autofocus
                    aria-label="<?= htmlspecialchars(\App\Models\EditorialContent::text('newsletter.close')) ?>">×</button>
            <img class="home-newsletter-logo" src="/assets/images/logo-dg.png?v=2" alt="The Grace Collections by D&amp;G" width="146" height="60">
            <h2 id="home-newsletter-title"><?= htmlspecialchars(\App\Models\EditorialContent::text('newsletter.title')) ?></h2>
            <p id="home-newsletter-copy"><?= htmlspecialchars(\App\Models\EditorialContent::text('newsletter.copy')) ?></p>
            <form class="js-ajax-newsletter" action="<?= Lang::url('/newsletter/abonner') ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
                <label for="home-newsletter-email"><?= htmlspecialchars(Lang::t('account.email_address')) ?></label>
                <span class="dg-email-field"><i class="fa-solid fa-envelope" aria-hidden="true"></i><input id="home-newsletter-email" type="email" name="email" autocomplete="email" maxlength="255" required
                       placeholder="<?= htmlspecialchars(\App\Models\EditorialContent::text('footer.newsletter_placeholder')) ?>"></span>
                <button class="btn-default btn-accent" type="submit"><?= htmlspecialchars(\App\Models\EditorialContent::text('footer.newsletter_submit')) ?></button>
                <p class="home-newsletter-status" role="status" data-newsletter-status
                   data-error="<?= htmlspecialchars(\App\Models\EditorialContent::text('newsletter.error')) ?>" hidden></p>
            </form>
            <a class="home-newsletter-privacy" href="<?= Lang::url('/confidentialite') ?>"><?= htmlspecialchars(Lang::t('nav.privacy')) ?></a>
        </div>
    </div>
</dialog>
<script src="/assets/js/home-newsletter.js" defer></script>

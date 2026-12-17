<?php use App\Core\Lang; ?>
<div class="dg-cookie-panel" id="dg-cookie-panel" role="region" aria-labelledby="dg-cookie-title" hidden>
    <div>
        <h2 id="dg-cookie-title"><?= htmlspecialchars(Lang::t('cookies.title')) ?></h2>
        <p><?= htmlspecialchars(Lang::t('cookies.copy')) ?>
            <a href="<?= Lang::url('/confidentialite') ?>"><?= htmlspecialchars(Lang::t('nav.privacy')) ?></a>
        </p>
    </div>
    <div class="dg-cookie-actions">
        <button type="button" class="dg-cookie-button" data-cookie-choice="essential"><?= htmlspecialchars(Lang::t('cookies.essential')) ?></button>
        <button type="button" class="dg-cookie-button" data-cookie-choice="newsletter"><?= htmlspecialchars(Lang::t('cookies.allow')) ?></button>
    </div>
</div>
<script src="/assets/js/cookie-preferences.js?v=analytics-consent" defer></script>

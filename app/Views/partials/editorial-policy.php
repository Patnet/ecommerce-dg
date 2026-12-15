<?php

use App\Core\Lang;
use App\Core\View;
use App\Models\EditorialContent;

?>
<?= View::render('partials/compact-breadcrumb-heading', ['headingTitle' => Lang::t($titleKey)]) ?>

<main class="container checkout-content">
    <article class="checkout-summary editorial-policy">
        <?php foreach ($sections as $section): ?>
            <?php $key = 'legal.' . $policy . '.' . $section; ?>
            <section>
                <h2><?= htmlspecialchars(EditorialContent::text($key . '.title')) ?></h2>
                <p><?= htmlspecialchars(EditorialContent::text($key . '.body')) ?></p>
            </section>
        <?php endforeach; ?>
        <nav class="editorial-policy-links" aria-label="<?= htmlspecialchars(Lang::t('footer.legal')) ?>">
            <?php foreach ($links as $path => $label): ?>
                <a class="text-decoration-underline" href="<?= Lang::url($path) ?>"><?= htmlspecialchars(Lang::t($label)) ?></a>
            <?php endforeach; ?>
        </nav>
    </article>
</main>

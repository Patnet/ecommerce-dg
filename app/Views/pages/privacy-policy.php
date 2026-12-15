<?= \App\Core\View::render('partials/editorial-policy', [
    'titleKey' => 'nav.privacy',
    'policy' => 'privacy',
    'sections' => ['identity', 'data', 'purposes', 'providers', 'rights'],
    'links' => ['/contact' => 'nav.contact_us'],
]) ?>

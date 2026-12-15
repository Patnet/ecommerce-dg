<?= \App\Core\View::render('partials/editorial-policy', [
    'titleKey' => 'nav.terms',
    'policy' => 'terms',
    'sections' => ['scope', 'ordering', 'delivery', 'returns', 'contact'],
    'links' => [
        '/livraison' => 'nav.delivery',
        '/retours' => 'nav.refund',
        '/confidentialite' => 'nav.privacy',
        '/contact' => 'nav.contact_us',
    ],
]) ?>

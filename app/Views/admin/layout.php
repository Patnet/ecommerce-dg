<?php
$adminName = $_SESSION['admin_name'] ?? 'Administration';
$adminEmail = $_SESSION['admin_email'] ?? '';
$adminInitials = '';
foreach (array_slice(preg_split('/\s+/u', trim($adminName), -1, PREG_SPLIT_NO_EMPTY), 0, 2) as $part) {
    $adminInitials .= mb_strtoupper(mb_substr($part, 0, 1));
}
$adminInitials = htmlspecialchars($adminInitials ?: 'A');
$adminRole = $_SESSION['admin_role'] ?? '';
$adminRoleLabel = \App\Core\AdminRoles::label($adminRole);
$notifications = \App\Models\AdminNotifications::forRole($adminRole);
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= htmlspecialchars($pageTitle ?? 'Tableau de bord') ?> | Administration D&amp;G</title>
    <link rel="icon" href="/assets/images/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/all.min.css">
    <?php if ($productDescriptionEditor ?? false): ?>
        <link rel="stylesheet" href="/assets/vendor/quill/quill.css">
        <script src="/assets/vendor/quill/quill.js" defer></script>
        <script src="/assets/js/admin-product-description.js" defer></script>
    <?php endif; ?>
    <link rel="stylesheet" href="/assets/css/shipment.css">
    <link rel="stylesheet" href="/assets/css/admin.css?v=sidebar-slide">
<link rel="stylesheet" href="/assets/css/notifications.css?v=3">
<script src="/assets/js/notifications.js?v=1" defer></script>
</head>
<body class="admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-header">
            <a class="admin-brand" href="/admin" aria-label="The Grace Collections by D&amp;G">
                <img class="admin-wordmark" src="/assets/images/logo-dg.png" width="145" height="60" alt="">
                <img class="admin-monogram" src="/assets/images/favicon.png" width="40" height="40" alt="">
                <span>Administration D&amp;G</span>
            </a>
            <button type="button" class="admin-menu-toggle" data-admin-menu-toggle aria-controls="admin-navigation" aria-expanded="false" hidden>
                <i class="fa-solid fa-bars" aria-hidden="true"></i> Menu
            </button>
            <button type="button" class="admin-sidebar-collapse" data-admin-sidebar-collapse aria-controls="admin-navigation" aria-label="Réduire le menu" title="Réduire le menu">
                <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
            </button>
        </div>
        <nav id="admin-navigation" aria-label="Navigation de l’administration">
            <?php
            $groups = [
                'Vue générale' => [
                    '/admin' => ['fa-table-cells-large', 'Tableau de bord'],
                ],
                'Ventes' => [
                    '/admin/commandes' => ['fa-bag-shopping', 'Commandes'],
                    '/admin/soldes' => ['fa-tags', 'Soldes et campagnes'],
                ],
                'Catalogue' => [
                    '/admin/produits' => ['fa-box', 'Produits'],
                    '/admin/categories' => ['fa-sitemap', 'Catégories'],
                    '/admin/arrivages' => ['fa-truck', 'Arrivages'],
                    '/admin/catalogue/fournisseur' => ['fa-boxes-stacked', 'Stock fournisseur'],
                    '/admin/catalogue/ebay' => ['fa-box-open', 'Importer une annonce eBay'],
                    '/admin/catalogue/ebay/csv' => ['fa-file-csv', 'Importer un CSV eBay'],
                ],
            ];
            if (\App\Core\AdminRoles::isOwner($adminRole)) {
                $groups['Site boutique'] = [
                    '/admin/accueil' => ['fa-house', 'Accueil'],
                    '/admin/a-propos' => ['fa-circle-info', 'À propos'],
                    '/admin/navigation' => ['fa-bars', 'Navigation'],
                    '/admin/contenus' => ['fa-file-lines', 'Contenus du site'],
                ];
                $groups['Gestion'] = [
                    '/admin/reglages' => ['fa-gear', 'Réglages'],
                    '/admin/utilisateurs' => ['fa-users', 'Utilisateurs'],
                    '/admin/sauvegardes' => ['fa-database', 'Sauvegardes'],
                ];
            }
            ?>
            <?php foreach ($groups as $sectionName => $links): ?>
                <?php
                $links = array_filter($links, static fn ($path) => \App\Core\AdminRoles::allows($adminRole, $path), ARRAY_FILTER_USE_KEY);
                if ($links === []) continue;
                ?>
                <section class="admin-nav-group" aria-label="<?= $sectionName ?>">
                    <span class="admin-nav-label"><?= $sectionName ?></span>
                    <?php foreach ($links as $href => [$icon, $label]): ?>
                        <a href="<?= $href ?>"<?= ($adminPath ?? '/admin') === $href ? ' aria-current="page"' : '' ?> aria-label="<?= htmlspecialchars($label) ?>"><i class="fa-solid <?= $icon ?>" aria-hidden="true"></i> <span class="admin-nav-link-text"><?= $label ?></span></a>
                    <?php endforeach; ?>
                </section>
            <?php endforeach; ?>
        </nav>
    </aside>
    <div class="admin-workspace">
        <header class="admin-topbar">
            <div class="admin-tools">
            <?php if (\App\Core\AdminRoles::allows($adminRole, '/admin/produits')): ?>
            <form class="admin-topbar-search" action="/admin/produits" method="get" role="search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" name="q" placeholder="Rechercher un produit…" aria-label="Rechercher un produit" data-admin-search-input>
                <kbd aria-hidden="true">⌘K</kbd>
            </form>
            <?php else: ?>
                <a class="admin-shortcut" href="/admin/commandes"><i class="fa-solid fa-bag-shopping"></i>Commandes</a>
            <?php endif; ?>
            <?php if (isset($actions['expedition'], $stats['products'], $stats['discounts'])): ?>
                <?php foreach ([
                    ['/admin/commandes?suivi=expedition', 'bag-shopping', 'À expédier', $actions['expedition'][1]],
                    ['/admin/produits', 'box', 'Produits', $stats['products']],
                    ['/admin/soldes', 'tags', 'En solde', $stats['discounts']],
                ] as [$destination, $symbol, $caption, $number]): ?>
                    <a class="admin-shortcut" href="<?= $destination ?>">
                        <i class="fa-solid fa-<?= $symbol ?>" aria-hidden="true"></i>
                        <span><?= $caption ?><strong><?= (int) $number ?></strong></span>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
            </div>
            <div class="admin-topbar-actions">
            <?php if (\App\Core\AdminRoles::allows($adminRole, '/admin')): ?>
                <?php $salesPeriods = \App\Models\Order::SALES_PERIODS; $activePeriod = $period ?? 'all'; ?>
                <details class="admin-calendar" data-admin-popover>
                    <summary aria-label="Période des ventes · <?= htmlspecialchars($salesPeriods[$activePeriod] ?? $salesPeriods['all']) ?>">
                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                        <span><?= htmlspecialchars($salesPeriods[$activePeriod] ?? $salesPeriods['all']) ?></span>
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </summary>
                    <div class="admin-period-menu">
                        <strong>Analyse des ventes</strong>
                        <?php foreach ($salesPeriods as $value => $label): ?>
                            <a href="/admin?period=<?= $value ?>"<?= (string) $value === $activePeriod ? ' aria-current="true"' : '' ?>><?= htmlspecialchars($label) ?></a>
                        <?php endforeach; ?>
                    </div>
                </details>
            <?php endif; ?>
            <button type="button" class="admin-alert-menu" data-admin-dialog="admin-alerts" aria-haspopup="dialog" aria-label="Notifications (<?= $notifications['count'] ?> à traiter)">
                    <i class="fa-solid fa-bell" aria-hidden="true"></i>
                    <?php if ($notifications['count'] > 0): ?>
                        <span class="admin-alert-badge" aria-hidden="true"><?= $notifications['count'] > 99 ? '99+' : $notifications['count'] ?></span>
                    <?php endif; ?>
            </button>
            <dialog id="admin-alerts" aria-labelledby="admin-alert-title">
                <div class="alert-heading">
                    <h2 id="admin-alert-title">Notifications</h2>
                    <span><?= $notifications['count'] ?> à traiter</span>
                    <button type="button" data-admin-dismiss aria-label="Fermer les notifications"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                </div>
                    <?php if ($notifications['items'] === []): ?>
                        <p>Aucune notification à traiter.</p>
                    <?php else: ?>
                        <ul>
                            <?php foreach ($notifications['items'] as $item): ?>
                                <?php
                                $itemId = (int) $item['id'];
                                $productPath = '/admin/produits/' . (int) $item['product_id'];
                                [$icon, $label, $href] = match ($item['kind']) {
                                    'review' => ['fa-star', 'Avis à modérer', $productPath . '#avis-' . $itemId],
                                    'question' => ['fa-circle-question', 'Question sans réponse', $productPath . '#question-' . $itemId],
                                    'order' => ['fa-bag-shopping', 'Commande #' . $itemId, '/admin/commandes/' . $itemId],
                                };
                                ?>
                                <li><a href="<?= htmlspecialchars($href) ?>">
                                    <i class="fa-solid <?= $icon ?>" aria-hidden="true"></i>
                                    <span><strong><?= htmlspecialchars($label) ?></strong>
                                        <?php if ($item['kind'] === 'order'): ?><span class="alert-status">À expédier</span><?php endif; ?>
                                        <?php if ($item['name']): ?><small><?= htmlspecialchars($item['name']) ?></small><?php endif; ?>
                                    </span>
                                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                                </a></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php if ($notifications['count'] > count($notifications['items'])): ?>
                            <p>Les <?= count($notifications['items']) ?> éléments les plus récents sont affichés.</p>
                        <?php endif; ?>
                    <?php endif; ?>
            </dialog>
            <details class="admin-profile-menu" data-admin-popover>
                <summary data-control-tooltip aria-label="Menu de profil de <?= htmlspecialchars($adminName) ?>">
                    <span class="admin-profile-avatar" aria-hidden="true"><?php if (!empty($_SESSION['admin_has_avatar'])): ?><img src="/admin/profil/photo" alt=""><?php else: ?><?= $adminInitials ?><?php endif; ?></span>
                    <span class="admin-profile-caption"><strong><?= htmlspecialchars($adminName) ?></strong><?= htmlspecialchars($adminRoleLabel) ?></span>
                    <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                </summary>
                <div class="admin-profile-dropdown">
                    <div class="admin-profile-identity">
                        <span class="admin-profile-avatar" aria-hidden="true"><?php if (!empty($_SESSION['admin_has_avatar'])): ?><img src="/admin/profil/photo" alt=""><?php else: ?><?= $adminInitials ?><?php endif; ?></span>
                        <div>
                            <strong><?= htmlspecialchars($adminName) ?></strong>
                            <span><?= htmlspecialchars($adminEmail) ?></span>
                            <span><?= $adminRoleLabel ?></span>
                        </div>
                    </div>
                    <a class="admin-profile-action" href="/admin/profil"><i class="fa-solid fa-circle-user" aria-hidden="true"></i> Mon profil</a>
                    <a class="admin-profile-action" href="/admin/aide" target="_blank" rel="noopener"><i class="fa-solid fa-circle-question" aria-hidden="true"></i> Aide</a>
                    <form method="post" action="/admin/deconnexion">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                        <button type="submit" class="admin-profile-action admin-profile-logout"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Se déconnecter</button>
                    </form>
                </div>
            </details>
            </div>
        </header>
        <main class="admin-main"><?= $content ?></main>
    </div>
    <?php $removalLocale = 'fr'; require __DIR__ . '/../partials/removal-confirmation.php'; ?>
    <script src="/assets/js/admin-ui.js?v=sidebar-slide" defer></script>
    <script src="/assets/js/campaign-countdown.js" defer></script>
    <script src="/assets/js/cta-pending.js?v=preview" defer></script>
</body>
</html>

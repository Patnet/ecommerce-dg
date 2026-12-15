<?php
$accountMenuItems = [
    ['/compte', 'dashboard', 'dashboard'],
    ['/compte/commandes', 'cart', 'orders'],
    ['/compte/adresses', 'location', 'addresses'],
    ['/compte/details', 'user', 'details'],
    ['/compte/liste-envies', 'wishlist', 'wishlist'],
];
$accountMenuPath = rtrim(\App\Core\Lang::canonicalPath(\App\Core\Request::fromGlobals()->path()), '/');
?>
<div class="page-single-sidebar">
    <nav class="my-account-sidebar-item wow fadeInUp" aria-label="<?= htmlspecialchars(\App\Core\Lang::t('nav.account')) ?>">
        <ul>
            <?php foreach ($accountMenuItems as [$path, $icon, $label]): ?>
                <?php
                $href = \App\Core\Lang::url($path);
                $current = $accountMenuPath === $href ? 'page' : ($label === 'orders' && str_starts_with($accountMenuPath, $href . '/') ? 'location' : null);
                ?>
                <li><a href="<?= htmlspecialchars($href) ?>"<?= $current === null ? '' : ' aria-current="' . $current . '"' ?>>
                    <img src="/assets/images/icon-<?= $icon ?>-primary.svg" alt="">
                    <?= htmlspecialchars(\App\Core\Lang::t('account.menu_' . $label)) ?>
                </a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
</div>

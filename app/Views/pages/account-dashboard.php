<?php

use App\Core\Lang;

$accountName = \App\Models\User::publicName($accountUser);

$accountShortcuts = [
    ['/compte/commandes', 'account.menu_orders', 'cart'],
    ['/compte/adresses', 'account.addresses_title', 'location'],
    ['/compte/details', 'account.menu_details', 'user'],
];
?>

    <header class="compact-page-heading">
        <div class="container">
            <h1><?= htmlspecialchars(Lang::t('account.page_title')) ?></h1>
            <p><?= htmlspecialchars(Lang::t('account.intro')) ?></p>
        </div>
    </header>

    <!-- Page My Account Start -->
    <div class="page-my-account">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
<?php require __DIR__ . '/../layouts/account-sidebar.php'; ?>
                </div>

                <div class="col-lg-8 account-content">
                    <section class="account-welcome" aria-labelledby="account-welcome-heading">
                        <h2 id="account-welcome-heading"><?= htmlspecialchars($accountName !== ''
                            ? sprintf(Lang::t('account.greeting_named'), $accountName)
                            : Lang::t('account.greeting')) ?></h2>
                        <ul class="account-shortcuts">
                            <?php foreach ($accountShortcuts as [$path, $label, $icon]): ?>
                                <li>
                                    <a href="<?= htmlspecialchars(Lang::url($path)) ?>">
                                        <img src="/assets/images/icon-<?= $icon ?>-primary.svg" alt="" width="22" height="22">
                                        <span><?= htmlspecialchars(Lang::t($label)) ?></span>
                                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                </div>
            </div>
        </div>
    </div>
    <!-- Page My Account End -->

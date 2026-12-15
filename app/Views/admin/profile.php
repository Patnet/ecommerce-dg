<?php
$pageTitle = 'Mon profil';
$adminPath = '/admin/profil';
$message = \App\Core\Flash::consume();
$name = $_SESSION['admin_name'];
$hasPhoto = !empty($_SESSION['admin_has_avatar']);
$mfa = \App\Core\AdminTotp::required();
$token = htmlspecialchars(\App\Core\Csrf::token());
ob_start();
?>
<div class="profile-editor">
    <header class="profile-intro">
        <button type="button" class="profile-photo" data-admin-dialog="edit-photo" aria-label="Modifier ma photo">
            <?php if ($hasPhoto): ?><img src="/admin/profil/photo" alt="">
            <?php else: ?><?= htmlspecialchars(\App\Models\CustomerAvatar::initials($name)) ?><?php endif; ?>
            <i class="fa-solid fa-camera" aria-hidden="true"></i>
        </button>
        <div>
            <small>Mon profil</small>
            <h1>Bonjour, <?= htmlspecialchars(preg_split('/\s+/u', trim($name))[0]) ?></h1>
            <span><?= htmlspecialchars(\App\Core\AdminRoles::label($_SESSION['admin_role'])) ?></span>
        </div>
    </header>
    <?php if ($message): ?>
        <p class="admin-notice" role="<?= $message['type'] === 'error' ? 'alert' : 'status' ?>"><?= htmlspecialchars($message['message']) ?></p>
    <?php endif; ?>
    <div class="profile-cards">
        <section>
            <h2><i class="fa-solid fa-user" aria-hidden="true"></i>Informations personnelles</h2>
            <dl>
                <div><dt>Nom complet</dt><dd><?= htmlspecialchars($name) ?></dd></div>
                <div><dt>Adresse e-mail</dt><dd><?= htmlspecialchars($_SESSION['admin_email']) ?></dd></div>
            </dl>
            <button type="button" data-admin-dialog="edit-profile">Modifier mes informations <i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
        </section>
        <section>
            <h2><i class="fa-solid fa-shield-halved" aria-hidden="true"></i>Sécurité</h2>
            <dl>
                <div><dt>Mot de passe</dt><dd>••••••••••••</dd></div>
                <div><dt>Double authentification</dt><dd><span class="admin-status<?= $mfa ? ' admin-status-paid' : '' ?>"><?= $mfa ? 'Activée' : 'Désactivée' ?></span></dd></div>
            </dl>
            <button type="button" data-admin-dialog="edit-password">Changer mon mot de passe <i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
        </section>
        <section class="profile-history">
            <h2><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>Dernières connexions</h2>
            <?php if (!$history): ?><p>Aucune connexion enregistrée pour le moment.</p><?php endif; ?>
            <?php foreach ($history as $login):
                $date = new DateTimeImmutable($login['logged_in_at'], new DateTimeZone('UTC'));
                $deviceIcon = match ($login['device']) { 'Téléphone' => 'mobile-screen', 'Tablette' => 'tablet-screen-button', default => 'laptop' };
            ?>
                <div class="profile-login">
                    <i class="fa-solid fa-<?= $deviceIcon ?>" aria-hidden="true"></i>
                    <div><strong><?= htmlspecialchars($login['device']) ?></strong>
                        <span><?= htmlspecialchars($login['browser'] . ($login['country'] ? ' · ' . $login['country'] : '')) ?></span>
                    </div>
                    <time datetime="<?= $date->format('c') ?>"><?= $date->setTimezone(new DateTimeZone('Europe/London'))->format('d/m/Y à H:i T') ?></time>
                </div>
            <?php endforeach; ?>
        </section>
    </div>
    <?php foreach (['photo' => 'Photo de profil', 'profile' => 'Informations personnelles', 'password' => 'Changer mon mot de passe'] as $action => $title): ?>
        <dialog class="admin-dialog profile-modal" id="edit-<?= $action ?>" aria-labelledby="title-<?= $action ?>">
            <div class="admin-card-header">
                <h2 id="title-<?= $action ?>"><?= $title ?></h2>
                <button type="button" aria-label="Fermer" data-admin-dismiss><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
            </div>
            <form method="post" class="admin-form" <?= $action === 'photo' ? 'enctype="multipart/form-data"' : '' ?>>
                <input type="hidden" name="csrf_token" value="<?= $token ?>">
                <?php if ($action === 'photo'): ?>
                    <label>Choisir une photo<input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required></label>
                    <p>JPG, PNG ou WebP · 2 Mo et 10 mégapixels maximum. La photo sera recadrée en carré au centre.</p>
                <?php elseif ($action === 'profile'): ?>
                    <label>Nom complet<input name="name" autocomplete="name" required maxlength="100" value="<?= htmlspecialchars($name) ?>"></label>
                    <label>Adresse e-mail de connexion<input type="email" name="email" required autocomplete="username" maxlength="190" value="<?= htmlspecialchars($_SESSION['admin_email']) ?>"></label>
                <?php else: ?>
                    <label>Nouveau mot de passe<input type="password" name="new_password" minlength="12" maxlength="72" required autocomplete="new-password" placeholder="12 caractères minimum"></label>
                    <label>Confirmer le mot de passe<input type="password" name="confirmation" required autocomplete="new-password" maxlength="72"></label>
                <?php endif; ?>
                <?php if ($action !== 'photo'): ?>
                    <label>Mot de passe actuel<input type="password" name="current_password" required autocomplete="current-password"></label>
                    <p>Les autres sessions de ce compte seront déconnectées.</p>
                <?php endif; ?>
                <div>
                    <button class="admin-button admin-primary" name="action" value="<?= $action ?>">Enregistrer</button>
                    <?php if ($action === 'photo' && $hasPhoto): ?>
                        <button class="admin-button" name="action" value="remove_photo" formnovalidate>Retirer la photo</button>
                    <?php endif; ?>
                </div>
            </form>
        </dialog>
    <?php endforeach; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';

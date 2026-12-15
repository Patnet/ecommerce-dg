<?php
$title = $challenge ? 'Vérification en deux étapes' : ($setup ? 'Créer le compte propriétaire' : 'Connexion à l’administration');
$csrf = htmlspecialchars(\App\Core\Csrf::token());
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= htmlspecialchars($title) ?> | Administration D&amp;G</title>
    <link rel="icon" href="/assets/images/favicon.png">
    <link rel="stylesheet" href="/assets/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/admin.css?v=admin-mfa-qr">
    <script src="/assets/js/password-visibility.js" defer></script>
    <script src="/assets/js/cta-pending.js" defer></script>
<link rel="stylesheet" href="/assets/css/notifications.css?v=2">
<script src="/assets/js/notifications.js?v=1" defer></script>
</head>
<body class="admin-sign-in">
    <main class="admin-login">
        <img class="admin-login-logo" src="/assets/images/logo-dg.png" width="172" height="70" alt="The Grace Collections by D&amp;G">
        <section class="admin-login-card" aria-labelledby="admin-login-title">
            <h1 id="admin-login-title"><?= htmlspecialchars($title) ?></h1>
            <?php if ($error !== null): ?>
                <p data-site-toast role="alert" class="admin-login-error">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </p>
            <?php endif; ?>
            <form class="admin-login-form" method="post">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <?php if ($challenge): ?>
                    <?php if ($challenge['secret'] !== null): ?>
                        <div class="admin-mfa-enrollment">
                            <p>Scannez ce QR code dans votre application d’authentification, puis saisissez le code à six chiffres généré pour terminer l’association.</p>
                            <img class="admin-mfa-qr" width="224" height="224"
                                src="<?= htmlspecialchars(\App\Core\AdminTotp::enrollmentQr($challenge['secret'], $challenge['email'] ?? 'D&G')) ?>"
                                alt="QR code d’association de la double authentification D&amp;G">
                            <details>
                                <summary>Saisir la clé manuellement</summary>
                                <code class="admin-login-secret"><?= htmlspecialchars($challenge['secret']) ?></code>
                            </details>
                        </div>
                    <?php endif; ?>
                    <input type="hidden" name="stage" value="totp">
                    <label class="admin-login-field">Code à six chiffres
                        <span class="admin-login-input">
                            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                            <input name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="000000" required>
                        </span>
                    </label>
                    <button class="admin-login-submit" type="submit"><span>Vérifier</span></button>
                <?php else: ?>
                    <?php if ($setup): ?>
                        <input type="hidden" name="setup" value="1">
                        <label class="admin-login-field">Nom
                            <span class="admin-login-input">
                                <i class="fa-solid fa-user" aria-hidden="true"></i>
                                <input name="name" autocomplete="name" placeholder="Votre nom" maxlength="100" required>
                            </span>
                        </label>
                    <?php endif; ?>
                    <label class="admin-login-field">Adresse e-mail
                        <span class="admin-login-input">
                            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                            <input type="email" name="email" autocomplete="username" placeholder="exemple@domaine.co.uk" maxlength="190" required>
                        </span>
                    </label>
                    <div class="admin-login-field">
                        <label for="admin-password">Mot de passe</label>
                        <div class="admin-login-input">
                            <i class="fa-solid fa-lock" aria-hidden="true"></i>
                            <input id="admin-password" type="password" name="password" autocomplete="<?= $setup ? 'new-password' : 'current-password' ?>" placeholder="••••••••" <?= $setup ? 'minlength="12"' : '' ?> required>
                            <button type="button" class="customer-auth-password-toggle" hidden aria-controls="admin-password"
                                    data-control-tooltip aria-label="Afficher le mot de passe" data-hide-label="Masquer le mot de passe">
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <button class="admin-login-submit" type="submit"><span><?= $setup ? 'Créer le compte' : 'Se connecter' ?></span></button>
                <?php endif; ?>
            </form>
            <?php if ($challenge): ?>
                <form class="admin-login-cancel" method="post">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <button type="submit" name="stage" value="cancel"><span>Revenir à la connexion</span></button>
                </form>
            <?php endif; ?>
        </section>
        <p class="admin-login-copyright">© <?= date('Y') ?> The Grace Collections by D&amp;G. Tous droits réservés.</p>
    </main>
</body>
</html>

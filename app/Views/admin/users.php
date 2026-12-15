<?php
use App\Core\AdminRoles;
use App\Core\Csrf;

$e = static fn ($value): string => htmlspecialchars((string) $value);
$csrf = $e(Csrf::token());
$london = new DateTimeZone('Europe/London');
$utc = new DateTimeZone('UTC');
$formatActivity = static fn ($value): ?DateTimeImmutable => $value === null ? null : (new DateTimeImmutable($value, $utc))->setTimezone($london);
ob_start();
?>
<section class="admin-heading">
    <i class="fa-solid fa-users" aria-hidden="true"></i>
    <div><h1>Utilisateurs</h1><p>Gérez les accès de l’équipe et suivez son activité dans l’administration.</p></div>
</section>
<?php if ($saved): ?><p role="status" class="admin-notice">Accès mis à jour.</p><?php endif; ?>
<?php if ($error !== null && !$createOpen): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>
<section class="admin-panel admin-management">
    <div class="admin-users-header">
        <div><h2>Équipe D&amp;G</h2><p>Les dates sont affichées à l’heure de Londres.</p></div>
        <button type="button" class="admin-button admin-primary" data-admin-dialog="admin-create-user"><i class="fa-solid fa-user-plus" aria-hidden="true"></i> Créer un utilisateur</button>
    </div>
    <dialog class="admin-dialog admin-create-user" id="admin-create-user" aria-labelledby="admin-create-user-title"<?= $createOpen ? ' data-reopen' : '' ?>>
        <div class="admin-user-dialog-header">
            <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
            <div><h2 id="admin-create-user-title">Créer un utilisateur</h2><p>Choisissez les sections auxquelles ce compte pourra accéder.</p></div>
            <button type="button" class="admin-button admin-ghost" data-admin-dismiss data-control-tooltip aria-label="Fermer"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
        <form class="admin-fields" method="post">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="action" value="create">
            <?php if ($createOpen): ?><p role="alert" class="admin-notice admin-error"><?= $e($error) ?></p><?php endif; ?>
            <label class="admin-field">Nom
                <span class="admin-login-input"><i class="fa-solid fa-user" aria-hidden="true"></i><input name="name" value="<?= $e($userForm['name']) ?>" placeholder="Prénom et nom" autocomplete="name" maxlength="100" required autofocus></span>
            </label>
            <label class="admin-field">Adresse e-mail
                <span class="admin-login-input"><i class="fa-solid fa-envelope" aria-hidden="true"></i><input name="email" type="email" value="<?= $e($userForm['email']) ?>" placeholder="nom@exemple.fr" maxlength="190" autocomplete="email" required></span>
            </label>
            <label class="admin-field">Mot de passe initial
                <span class="admin-login-input">
                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                    <input id="admin-user-password" name="password" type="password" placeholder="12 caractères minimum" minlength="12" maxlength="72" autocomplete="new-password" required>
                    <button class="customer-auth-password-toggle" type="button" hidden aria-controls="admin-user-password" data-control-tooltip aria-label="Afficher le mot de passe" data-hide-label="Masquer le mot de passe"><i class="fa-solid fa-eye" aria-hidden="true"></i></button>
                </span>
            </label>
            <label class="admin-field">Rôle
                <select name="role" required class="admin-user-role-select">
                    <option value="">Choisir un rôle</option>
                    <?php foreach (AdminRoles::TEAM as $role => [$label]): ?>
                        <option value="<?= $e($role) ?>"<?= $role === $userForm['role'] ? ' selected' : '' ?>><?= $e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <dl class="admin-user-role-summary">
                <?php foreach (AdminRoles::TEAM as [$label, $description]): ?>
                    <div><dt><?= $e($label) ?></dt><dd><?= $e($description) ?></dd></div>
                <?php endforeach; ?>
            </dl>
            <p class="admin-hint">Si la double authentification est activée, ce compte pourra associer son application à la première connexion.</p>
            <div class="admin-user-dialog-actions">
                <button type="button" class="admin-button admin-ghost" data-admin-dismiss>Annuler</button>
                <button type="submit" class="admin-button admin-primary"><i class="fa-solid fa-user-plus" aria-hidden="true"></i><span>Créer l’accès</span></button>
            </div>
        </form>
    </dialog>
    <script src="/assets/js/password-visibility.js" defer></script>
    <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Comptes de l’équipe">
        <table><thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>État</th><th>Dernière connexion</th><th>Dernier accès</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <th scope="row"><?= htmlspecialchars($user['name']) ?></th><td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= $e(AdminRoles::label($user['role'])) ?></td>
                    <td><?= $user['active'] ? 'Actif' : 'Révoqué' ?></td>
                    <?php foreach (['last_login_at', 'last_access_at'] as $field): ?>
                        <td>
                            <?php if (($date = $formatActivity($user[$field])) !== null): ?>
                                <time datetime="<?= $e($date->format(DATE_ATOM)) ?>"><?= $e($date->format('d/m/Y à H:i')) ?></time>
                            <?php else: ?>Non enregistré<?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                    <td>
                        <?php if (isset(AdminRoles::TEAM[$user['role']])): ?>
                            <form method="post">
                                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                                <button class="admin-button" type="submit" <?= $user['active'] ? 'data-confirm-removal="revoke"' : '' ?> name="action" value="<?= $user['active'] ? 'revoke' : 'enable' ?>">
                                    <?= $user['active'] ? 'Révoquer' : 'Réactiver' ?>
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody></table>
    </div>
    <?php require __DIR__ . '/pagination.php'; ?>
</section>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>

<?php
$valuesByKey = array_combine(array_keys($settings), $values);
$groups = [
    ['Coordonnées publiques', 'fa-address-card', ['contact_email', 'contact_phone_tel', 'contact_phone_display']],
    ['Retours', 'fa-rotate-left', ['return_policy_days']],
    ['Livraison', 'fa-truck', ['shipping_flat_rate_cents']],
    ['Visuels de la boutique', 'fa-image', ['home_banner_image', 'contact_editorial_image']],
    ['Réseaux sociaux du footer', 'fa-share-nodes', array_values(array_filter(array_keys($settings), static fn ($key) => str_starts_with($key, 'social_')))],
    ['Mesure d’audience', 'fa-chart-line', ['analytics_ga_id', 'analytics_meta_pixel_id']],
];
$groupNotes = [
    'Sécurité de l’administration' => 'En mode activé, chaque administrateur associe son application en scannant un QR code à sa première connexion. En mode désactivé, le mot de passe suffit. Les applications déjà associées restent enregistrées pour une réactivation.',
    'Coordonnées publiques' => 'Le téléphone affiché est celui que le client voit. Le format international sert au lien Appeler, y compris depuis un téléphone à l’étranger.',
    'Retours' => 'Indiquez le nombre de jours annoncé aux clients. Si vous modifiez ce délai, vérifiez aussi le texte de la page Retours dans Contenus du site.',
    'Livraison' => 'Tarif de la livraison standard, en pence (399 = £3.99). Le retrait en magasin reste toujours gratuit.',
    'Visuels de la boutique' => 'Le premier visuel habille la bannière d’accueil. Le second apparaît à côté du formulaire de contact. Ouvrez les deux pages après modification pour vérifier le cadrage.',
    'Mesure d’audience' => 'Laissez vide tant que vous n’avez pas encore de compte Google Analytics / Meta. Une fois rempli, le suivi ne se déclenche que pour les visiteurs ayant autorisé les cookies non essentiels (bandeau de cookies).',
];
$integrationNotes = [
    'telegram' => ['Ce que reçoit la boutique', 'Dès que Stripe confirme le paiement, le bot envoie les articles, leurs variantes et quantités, le total en livres et le lien vers la commande. Les alertes de MAMP portent la mention [TEST].'],
    'stripe' => ['Après le changement de compte', 'Faites une commande test et vérifiez que Stripe confirme le paiement, que la commande passe à Payée et que le panier est vidé.'],
    'ultramsg' => ['Connexion à WhatsApp', 'Associez le téléphone de la boutique à l’instance dans UltraMsg en scannant son QR code. Déclenchez ensuite une demande depuis une fiche produit pour vérifier l’envoi.'],
    'b2' => ['Vérifier la sauvegarde', 'Après un premier transfert, vérifiez dans Backblaze que l’archive est présente. Utilisez aussi l’option --verify du script pour contrôler la restauration et l’intégrité des images.'],
];
$requiredFields = [
    'telegram' => ['bot_token', 'chat_id'],
    'stripe' => ['secret_key', 'webhook_secret'],
    'ultramsg' => ['instance_id', 'token'],
    'b2' => ['key_id', 'app_key', 'bucket_id'],
];
$maintenanceMode = $valuesByKey['storefront_maintenance'];
$integrations = \App\Services\IntegrationSettings::GROUPS;
$integrations = array_replace(array_flip(['telegram', 'stripe', 'ultramsg', 'b2']), $integrations);
?>
<div class="admin-settings-layout">
    <nav class="settings-shortcuts" aria-label="Sections des réglages">
        <a href="#reglages-boutique"><?= \App\Core\AdminIcons::render('storefront') ?> Boutique</a>
        <a href="#reglages-integrations"><i class="fa-solid fa-plug" aria-hidden="true"></i> Intégrations</a>
    </nav>
    <section class="settings-tab-panel" id="reglages-boutique" aria-label="Boutique">
    <form method="post" class="admin-settings-form">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <button type="submit" hidden>Enregistrer les réglages</button>
        <div class="admin-settings-grid">
            <?php foreach ($groups as [$heading, $icon, $keys]): ?>
                <section class="admin-panel admin-catalogue">
                    <div class="admin-card-header"><h2><i class="fa-solid <?= $icon ?>" aria-hidden="true"></i> <?= $e($heading) ?></h2></div>
                    <div class="admin-fields">
                        <?php if ($heading === 'Réseaux sociaux du footer'): ?>
                            <p class="admin-hint">Le lien WhatsApp du footer reprend le numéro international enregistré dans les coordonnées publiques.</p>
                            <?php $whatsappDigits = preg_replace('/\D/', '', (string) $valuesByKey['contact_phone_tel']); ?>
                            <?php if ($whatsappDigits !== ''): ?>
                                <a class="dashboard-text-link" href="https://wa.me/<?= $e($whatsappDigits) ?>" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Vérifier le lien WhatsApp
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                        <?php foreach ($keys as $key): ?>
                            <?php
                            [$label, $default, $type] = $settings[$key];
                            $social = str_starts_with($key, 'social_');
                            $placeholder = $social ? ($type === 'tel' ? '+44…' : 'https://…') : $default;
                            $numberRange = [
                                'return_policy_days' => 'min="14" max="365"',
                                'shipping_flat_rate_cents' => 'min="0" max="100000"',
                            ][$key] ?? '';
                            ?>
                            <label class="admin-field"><?= $e($label) ?>
                                <input name="<?= $e($key) ?>" type="<?= $e($type) ?>" value="<?= $e($valuesByKey[$key]) ?>"
                                    placeholder="<?= $e($placeholder) ?>" <?= $social ? '' : 'required' ?>
                                    <?= $type === 'number' ? $numberRange : 'maxlength="' . ($social ? 500 : 190) . '"' ?>>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php if (isset($groupNotes[$heading])): ?>
                        <p class="settings-card-note"><?= $e($groupNotes[$heading]) ?></p>
                    <?php endif; ?>
                </section>
            <?php endforeach; ?>
            <section class="admin-panel admin-catalogue settings-security">
                <div class="admin-card-header"><h2><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Sécurité de l’administration</h2></div>
                <div class="settings-security-body">
                    <label class="admin-field">Double authentification
                        <select name="admin_totp_enabled" class="admin-user-role-select settings-payment-select">
                            <option value="1" <?= $valuesByKey['admin_totp_enabled'] !== '0' ? 'selected' : '' ?>>Activée</option>
                            <option value="0" <?= $valuesByKey['admin_totp_enabled'] === '0' ? 'selected' : '' ?>>Désactivée</option>
                        </select>
                    </label>
                    <p class="settings-card-note"><?= $e($groupNotes['Sécurité de l’administration']) ?></p>
                </div>
                <div class="settings-security-actions">
                    <a class="admin-button admin-ghost" href="#reglages-connexions"><?= \App\Core\AdminIcons::render('history') ?> Voir les connexions</a>
                </div>
            </section>
        </div>
        <section class="admin-panel admin-catalogue settings-maintenance" id="reglages-maintenance">
            <div class="admin-card-header settings-maintenance-heading">
                <h2><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i> Maintenance de la boutique</h2>
                <button class="admin-button admin-ghost" type="submit" formtarget="_blank" formnovalidate
                    formaction="/admin/reglages/maintenance/apercu"><?= \App\Core\AdminIcons::render('eye') ?> Aperçu</button>
            </div>
            <div class="settings-security-body">
                <label class="admin-field">Mode maintenance
                    <select class="admin-user-role-select settings-payment-select" name="storefront_maintenance">
                        <option value="0" <?= $maintenanceMode === '0' ? 'selected' : '' ?>>Boutique ouverte</option>
                        <option value="1" <?= $maintenanceMode === '1' ? 'selected' : '' ?>>Maintenance immédiate</option>
                        <option value="2" <?= $maintenanceMode === '2' ? 'selected' : '' ?>>Maintenance programmée</option>
                    </select>
                </label>
                <p class="settings-card-note">En mode programmé, la boutique ferme au début de la plage et rouvre automatiquement à la fin. Les horaires sont à l’heure de Londres. L’administration reste accessible.</p>
            </div>
            <div class="admin-fields">
                <?php foreach (['storefront_maintenance_start', 'storefront_maintenance_end'] as $key): ?>
                    <label class="admin-field"><?= $e($settings[$key][0]) ?>
                        <input type="datetime-local" name="<?= $e($key) ?>" value="<?= $e(\App\Services\StorefrontMaintenance::londonInput($valuesByKey[$key])) ?>">
                    </label>
                <?php endforeach; ?>
            </div>
            <div class="admin-fields">
                <?php foreach (['fr' => 'Ex. Réouverture prévue à 18 h.', 'en' => 'E.g. We plan to reopen at 6 pm.'] as $lang => $example): ?>
                    <?php $key = 'storefront_maintenance_message_' . $lang; ?>
                    <label class="admin-field"><?= $e($settings[$key][0]) ?> (facultatif)
                        <input type="text" name="<?= $e($key) ?>" value="<?= $e($valuesByKey[$key]) ?>" maxlength="190" placeholder="<?= $e($example) ?>">
                    </label>
                <?php endforeach; ?>
            </div>
        </section>
        <div class="admin-settings-actions">
            <button type="submit" class="admin-button admin-primary"><?= \App\Core\AdminIcons::render('floppy') ?><span>Enregistrer les réglages</span></button>
        </div>
    </form>
    <?php require __DIR__ . '/partials/admin-login-history.php'; ?>
    </section>
    <section class="settings-tab-panel" id="reglages-integrations" aria-label="Intégrations">
    <p class="admin-hint">Les valeurs saisies sont chiffrées et masquées après enregistrement. Laissez un champ vide pour conserver sa valeur.</p>
    <?php $canEditIntegrations = \App\Services\IntegrationSettings::available(); ?>
    <?php if (!$canEditIntegrations): ?>
        <p class="admin-hint">La clé de chiffrement DG_INTEGRATION_MASTER_KEY doit être configurée sur le serveur.</p>
    <?php endif; ?>
    <div class="admin-settings-grid">
        <?php foreach ($integrations as $group => [$heading, $icon, $fields]): ?>
            <?php $configured = array_reduce($requiredFields[$group], static fn ($ready, $field) => $ready && (bool) config($group . '.' . $field), true); ?>
            <section class="admin-panel admin-catalogue settings-integration" id="integration-<?= $e($group) ?>">
                <div class="admin-card-header settings-integration-heading">
                    <h3><i class="fa-solid <?= $e($icon) ?>" aria-hidden="true"></i> <?= $e($heading) ?></h3>
                    <span class="admin-status<?= $configured ? ' admin-status-paid' : '' ?>"><?= $configured ? 'Identifiants renseignés' : 'À configurer' ?></span>
                </div>
                <form method="post" class="admin-settings-form" autocomplete="off">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <input type="hidden" name="integration" value="<?= $e($group) ?>">
                    <div class="admin-fields">
                        <?php if ($group === 'stripe'): ?>
                            <p class="admin-hint">Remplacez les deux clés ensemble après avoir terminé les paiements en cours. Webhook Stripe <code>/webhooks/stripe</code>. Activez PayPal dans le compte Stripe marchand avant de l’ajouter ici.</p>
                        <?php elseif ($group === 'telegram'): ?>
                            <p class="admin-hint">Recevez une alerte pour chaque nouvelle commande payée. <a class="dashboard-text-link" href="#integration-telegram-guide">Configurer le bot</a></p>
                        <?php elseif ($group === 'b2'): ?>
                            <p class="admin-hint">Utilisez un bucket privé et une clé limitée à ce bucket. L’option <code>--b2</code> du script de sauvegarde envoie l’archive.</p>
                        <?php endif; ?>
                        <?php foreach ($fields as $field => [$label, $placeholder]): ?>
                            <?php $current = config($group . '.' . $field); ?>
                            <label class="admin-field"><?= $e($label) ?>
                                <?php if ($field === 'paypal'): ?>
                                    <select name="paypal" class="settings-payment-select">
                                        <option value="">Conserver · <?= $current === '1' ? 'Activé' : 'Désactivé' ?></option>
                                        <option value="1">Activer</option>
                                        <option value="0">Désactiver</option>
                                    </select>
                                <?php else: ?>
                                    <input type="password" name="<?= $e($field) ?>" autocomplete="new-password" maxlength="250"
                                        placeholder="<?= $e($current ? 'Renseigné · laisser vide pour conserver' : $placeholder) ?>">
                                <?php endif; ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php if (isset($integrationNotes[$group])): ?>
                        <div class="settings-card-note">
                            <strong><?= $e($integrationNotes[$group][0]) ?></strong>
                            <p><?= $e($integrationNotes[$group][1]) ?></p>
                        </div>
                    <?php endif; ?>
                    <div class="admin-settings-actions<?= $group === 'b2' ? ' settings-b2-actions' : '' ?>">
                        <button class="admin-button admin-primary" type="submit" <?= $canEditIntegrations ? '' : 'disabled' ?>>
                            <?= \App\Core\AdminIcons::render('floppy') ?>
                            <span><?= $group === 'b2' ? 'Enregistrer' : 'Enregistrer ' . $e($heading) ?></span>
                        </button>
                        <?php if ($group === 'b2'): ?>
                            <button class="admin-button admin-ghost" type="submit" form="settings-b2-test" <?= $configured ? '' : 'disabled' ?>>
                                <i class="fa-solid fa-plug" aria-hidden="true"></i><span>Tester l’accès au bucket</span>
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
                <?php if ($group === 'b2'): ?>
                    <?php if ($b2TestError !== null): ?>
                        <p role="alert" class="admin-notice admin-error settings-b2-feedback"><?= $e($b2TestError) ?></p>
                    <?php elseif (($_GET['b2'] ?? null) === 'ok'): ?>
                        <p role="status" class="admin-notice settings-b2-feedback"><?= \App\Core\AdminIcons::render('check-circle') ?> Accès en écriture au bucket Backblaze vérifié.</p>
                    <?php endif; ?>
                    <form id="settings-b2-test" method="post" action="/admin/reglages#integration-b2">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <input type="hidden" name="integration" value="b2_test">
                    </form>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    </div>
        <section class="settings-telegram-guide" id="integration-telegram-guide">
            <div class="settings-telegram-guide-header">
                <span class="settings-telegram-guide-icon" aria-hidden="true"><i class="fa-brands fa-telegram"></i></span>
                <h4>Configurer le bot Telegram</h4>
            </div>
            <ol>
                <li><span class="settings-telegram-guide-step" aria-hidden="true">1</span><p>Créez le bot avec <a class="dashboard-text-link" href="https://t.me/BotFather" target="_blank" rel="noopener noreferrer">@BotFather</a> et <code>/newbot</code>.</p></li>
                <li><span class="settings-telegram-guide-step" aria-hidden="true">2</span><p>Collez le jeton ci-dessus et enregistrez. Dans Telegram, démarrez le bot et envoyez <code>/dg_chat</code>. Dans un groupe, utilisez <code>/dg_chat@NomDuBot</code>.</p></li>
                <li><span class="settings-telegram-guide-step" aria-hidden="true">3</span><p>Recherchez le Chat ID, copiez-le dans le formulaire et enregistrez avant d’envoyer un test.</p></li>
            </ol>
            <?php if ($telegramChatIds !== null): ?>
                <p role="status" class="settings-telegram-guide-status"><?= $telegramChatIds === [] ? 'Aucune conversation trouvée. Envoyez /dg_chat au bot et relancez la recherche.' : 'Chat ID trouvé : ' . $e(implode(', ', $telegramChatIds)) ?></p>
            <?php endif; ?>
            <form method="post" action="/admin/reglages#integration-telegram-guide" class="settings-telegram-actions">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <button class="admin-button admin-ghost" type="submit" name="integration" value="telegram_discover" <?= config('telegram.bot_token') ? '' : 'disabled' ?>>Rechercher le Chat ID</button>
                <?php if (\App\Services\TelegramOrderAlert::configured()): ?>
                    <button class="admin-button admin-ghost" type="submit" name="integration" value="telegram_test">Envoyer un test Telegram</button>
                <?php endif; ?>
            </form>
        </section>
    </section>
</div>

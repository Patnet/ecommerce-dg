<?php
$utc = new DateTimeZone('UTC');
$london = new DateTimeZone('Europe/London');
?>
<section class="admin-panel admin-catalogue settings-login-history" id="reglages-connexions" aria-labelledby="admin-login-history-title">
    <div class="admin-card-header">
        <h2 id="admin-login-history-title"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> Connexions récentes</h2>
    </div>
    <?php if ($adminLogins === []): ?>
        <p class="settings-card-note">Les nouvelles connexions réussies apparaîtront ici. L’historique commence à partir de maintenant.</p>
    <?php else: ?>
        <p class="admin-hint">Connexions réussies, à l’heure de Londres.</p>
        <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Historique des connexions">
            <table>
                <thead><tr><th scope="col">Compte</th><th scope="col">Date</th><th scope="col">Appareil</th><th scope="col">Navigateur</th><th scope="col">Adresse IP</th><th scope="col">Pays</th></tr></thead>
                <tbody>
                    <?php foreach ($adminLogins as $login): ?>
                        <?php
                        $date = (new DateTimeImmutable($login['logged_in_at'], $utc))->setTimezone($london);
                        $country = $login['country'] !== null && class_exists(Locale::class)
                            ? (Locale::getDisplayRegion('-' . $login['country'], 'fr') ?: $login['country'])
                            : ($login['country'] ?? 'Inconnu');
                        if ($login['country'] === null && in_array($login['ip_address'], ['127.0.0.1', '::1'], true)) $country = 'Local (MAMP)';
                        ?>
                        <tr>
                            <th scope="row"><?= $e($login['name']) ?></th>
                            <td><time datetime="<?= $e($date->format(DATE_ATOM)) ?>"><?= $e($date->format('d/m/Y à H:i')) ?></time></td>
                            <td><?= $e($login['device']) ?></td>
                            <td><?= $e($login['browser']) ?></td>
                            <td><code><?= $e($login['ip_address'] ?? 'Inconnue') ?></code></td>
                            <td>
                                <?php if ($login['country'] !== null): ?><span aria-hidden="true"><?= \App\Models\CountryActivity::flagEmoji($login['country']) ?></span> <?php endif; ?>
                                <?= $e($country) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        $page = $loginPage;
        $pages = $loginPages;
        $paginationPageParam = 'connexions';
        $paginationFilters = [];
        $paginationAnchor = '#reglages-connexions';
        require __DIR__ . '/../pagination.php';
        ?>
    <?php endif; ?>
</section>

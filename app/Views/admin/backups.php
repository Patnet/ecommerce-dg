<?php ob_start(); ?>
<section class="admin-heading"><?= \App\Core\AdminIcons::render('floppy') ?><div><h1>Sauvegardes</h1><p>Archives SQL locales de la base D&amp;G.</p></div></section>
<?php if ($saved): ?><p role="status" class="admin-notice">Sauvegarde locale créée.</p><?php endif; ?>
<?php if ($remoteSaved): ?><p role="status" class="admin-notice">Sauvegarde créée et copiée sur Backblaze.</p><?php endif; ?>
<?php if ($restored !== null): ?><p role="status" class="admin-notice">Archive restaurée dans la base de contrôle <code><?= htmlspecialchars($restored) ?></code>.</p><?php endif; ?>
<?php if ($error !== null): ?><p role="alert" class="admin-notice admin-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<section class="admin-panel admin-management">
    <h2>Sauvegardes de la base</h2>
    <p>La restauration dans une copie crée une base MySQL séparée pour contrôler l’archive.</p>
    <form method="post" class="admin-backup-actions">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
        <button type="submit" class="admin-button admin-ghost" name="action" value="local"><?= \App\Core\AdminIcons::render('floppy') ?> Sauvegarde locale</button>
        <?php if ($remoteConfigured): ?>
            <button type="submit" class="admin-button admin-primary" name="action" value="remote"><?= \App\Core\AdminIcons::render('upload') ?> Sauvegarder sur Backblaze</button>
        <?php endif; ?>
    </form>
    <?php if ($files === []): ?><p>Aucune sauvegarde disponible.</p><?php endif; ?>
    <?php foreach ($files as $file): ?>
        <?php
            $name = basename($file);
            $backupDate = null;
            if (preg_match('/(\d{8})-(\d{6})/', $name, $m)) {
                $backupDate = DateTimeImmutable::createFromFormat('Ymd-His', $m[1] . '-' . $m[2]);
            }
        ?>
        <div class="admin-inline-form">
            <span><?php if ($backupDate !== false && $backupDate !== null): ?><strong><?= $backupDate->format('d/m/Y') ?></strong> - <?php endif; ?><?= htmlspecialchars($name) ?> · <?= number_format(filesize($file) / 1024, 1, ',', ' ') ?> Ko</span>
            <div class="admin-sale-actions">
                <a class="admin-button" href="/admin/sauvegardes/<?= rawurlencode(basename($file)) ?>">Télécharger</a>
                <button type="button" class="admin-button" data-admin-dialog="backup-restore-dialog"
                    data-restore-file="<?= htmlspecialchars(basename($file)) ?>">Restaurer dans une copie</button>
            </div>
        </div>
    <?php endforeach; ?>
    <?php require __DIR__ . '/pagination.php'; ?>
</section>
<?php if ($files !== []): ?>
    <dialog class="admin-dialog admin-restore-dialog" id="backup-restore-dialog"
        aria-labelledby="backup-restore-title" aria-describedby="backup-restore-warning">
        <div class="admin-card-header">
            <h2 id="backup-restore-title"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Confirmer la restauration</h2>
        </div>
        <form method="post" class="admin-fields">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
            <input type="hidden" name="action" value="restore">
            <input type="hidden" name="file">
            <p class="admin-restore-archive">Archive sélectionnée <code data-restore-name></code></p>
            <div class="admin-restore-warning" id="backup-restore-warning">
                <p>Cette opération importe l’archive SQL dans une base MySQL de contrôle séparée. La base active de la boutique reste intacte.</p>
                <p>La copie peut contenir des données clients et occuper de l’espace sur le serveur. Confirmez uniquement si vous avez choisi la bonne archive.</p>
            </div>
            <div class="admin-restore-actions">
                <button type="button" class="admin-button admin-ghost" data-admin-dismiss autofocus>Annuler</button>
                <button type="submit" class="admin-button admin-primary" name="confirmed" value="1">Confirmer la restauration</button>
            </div>
        </form>
    </dialog>
<?php endif; ?>
<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>

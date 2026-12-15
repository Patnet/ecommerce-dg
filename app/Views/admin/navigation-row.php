<li class="admin-navigation-row" data-navigation-row>
    <label class="admin-field">Libellé <input name="label[]" value="<?= $e($link['label'] ?? '') ?>" maxlength="80" required></label>
    <label class="admin-field">Destination <input name="url[]" value="<?= $e($link['url'] ?? '') ?>" maxlength="500" placeholder="/boutique ou https://…" required></label>
    <?php if ($group === 'menu'): ?>
        <label class="admin-field">Sous-menu Boutique
            <select class="admin-ivory-select" name="mega[]">
                <option value="0">Masqué</option>
                <option value="1"<?= !empty($link['mega']) ? ' selected' : '' ?>>Affiché</option>
            </select>
        </label>
    <?php else: ?>
        <input type="hidden" name="mega[]" value="0">
    <?php endif; ?>
    <div class="admin-sale-actions">
        <button class="admin-button admin-button-small" type="button" data-navigation-action="up" data-control-tooltip aria-label="Monter le lien">↑</button>
        <button class="admin-button admin-button-small" type="button" data-navigation-action="down" data-control-tooltip aria-label="Descendre le lien">↓</button>
        <button class="admin-button admin-button-small admin-ghost" type="button" data-navigation-action="remove" data-confirm-removal="navigation">Retirer</button>
    </div>
</li>

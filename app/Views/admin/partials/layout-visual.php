                    <div class="admin-home-visual">
                        <label class="admin-field"><?= $e($label) ?>
                            <select class="admin-ivory-select" name="visuals[<?= $e($slot) ?>]" data-home-visual>
                                <option value="">Visuel automatique</option>
                                <?php foreach ($photos as $url => $name): ?>
                                    <option value="<?= $e($url) ?>"<?= ($layout['visuals'][$slot] ?? '') === $url ? ' selected' : '' ?>><?= $e($name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <?php $current = $layout['visuals'][$slot] ?? ''; ?>
                        <img data-home-visual-preview width="72" height="56" alt=""<?= $current === '' ? ' hidden' : ' src="' . $e($current) . '"' ?>>
                    </div>

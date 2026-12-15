                <ol class="admin-home-order" data-home-order>
                    <?php foreach ($layout['order'] as $block): ?>
                        <li>
                            <input type="hidden" name="order[]" value="<?= $e($block) ?>">
                            <span><?= $e($blockLabels[$block]) ?></span>
                            <div class="admin-sale-actions">
                                <button class="admin-button admin-button-small" type="button" data-home-move="up" data-control-tooltip aria-label="Monter <?= $e($blockLabels[$block]) ?>">↑</button>
                                <button class="admin-button admin-button-small" type="button" data-home-move="down" data-control-tooltip aria-label="Descendre <?= $e($blockLabels[$block]) ?>">↓</button>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>

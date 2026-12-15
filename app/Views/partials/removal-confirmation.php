<?php $removalFrench = str_starts_with($removalLocale ?? \App\Core\Lang::current(), 'fr'); ?>
<dialog class="removal-dialog" id="removal-confirmation" aria-labelledby="removal-title" aria-describedby="removal-message">
    <i class="fa-solid fa-triangle-exclamation removal-icon" aria-hidden="true"></i>
    <h2 id="removal-title"><?= $removalFrench ? 'Confirmer le retrait' : 'Confirm removal' ?></h2>
    <p id="removal-message"></p>
    <div class="removal-actions">
        <button type="button" class="removal-cancel" autofocus><?= $removalFrench ? 'Annuler' : 'Cancel' ?></button>
        <button type="button" class="removal-confirm"><?= $removalFrench ? 'Confirmer' : 'Confirm' ?></button>
    </div>
</dialog>
<script src="/assets/js/removal-confirmation.js?v=1" defer></script>

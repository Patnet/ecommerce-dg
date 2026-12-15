<?php if (!empty($avatarToken)): ?>
    <img class="customer-avatar" src="/avatars/<?= htmlspecialchars($avatarToken) ?>" alt="" width="50" height="50">
<?php else: ?>
    <span class="customer-avatar customer-avatar-initials" aria-hidden="true"><?= htmlspecialchars(\App\Models\CustomerAvatar::initials($avatarName)) ?></span>
<?php endif; ?>

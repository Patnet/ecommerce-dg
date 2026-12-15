<?php if ($pages > 1): ?>
<?php $adminPageUrl = static fn (int $number): string => htmlspecialchars($adminPath . '?' . http_build_query([($paginationPageParam ?? 'page') => $number] + ($paginationFilters ?? [])) . ($paginationAnchor ?? '')); ?>
<nav class="admin-pagination" aria-label="Pagination">
    <?php if ($page > 1): ?><a href="<?= $adminPageUrl($page - 1) ?>" rel="prev">Précédent</a><?php endif; ?>
    <?php foreach (array_unique([1, ...range(max(1, $page - 2), min($pages, $page + 2)), $pages]) as $number): ?>
        <?php if (isset($previous) && $previous + 1 < $number): ?><span aria-hidden="true">…</span><?php endif; ?>
        <a href="<?= $adminPageUrl($number) ?>"<?= $number === $page ? ' aria-current="page"' : '' ?>><?= $number ?></a>
        <?php $previous = $number; ?>
    <?php endforeach; ?>
    <?php if ($page < $pages): ?><a href="<?= $adminPageUrl($page + 1) ?>" rel="next">Suivant</a><?php endif; ?>
</nav>
<?php endif; ?>

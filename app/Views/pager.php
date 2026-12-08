<?php
/**
 * Pagination sederhana bergaya Tailwind.
 * Dipanggil dari view dengan: pager, extra (query tambahan), url (alamat dasar)
 */
$total   = $pager->getPageCount();
$current = $pager->getCurrentPage();
$link    = fn (int $page) => $url . '?' . http_build_query($extra + ['page' => $page]);
$base    = 'px-4 py-2 rounded-xl text-sm font-semibold transition';
?>
<?php if ($total > 1): ?>
<nav class="flex flex-wrap items-center justify-center gap-2">
    <?php if ($current > 1): ?>
        <a href="<?= esc($link($current - 1)) ?>" class="<?= $base ?> bg-white dark:bg-slate-800 dark:text-white shadow hover:bg-blue-50">&laquo;</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $total; $i++): ?>
        <a href="<?= esc($link($i)) ?>"
           class="<?= $base ?> <?= $i === $current ? 'bg-blue-600 text-white shadow' : 'bg-white dark:bg-slate-800 dark:text-white shadow hover:bg-blue-50' ?>"><?= $i ?></a>
    <?php endfor; ?>

    <?php if ($current < $total): ?>
        <a href="<?= esc($link($current + 1)) ?>" class="<?= $base ?> bg-white dark:bg-slate-800 dark:text-white shadow hover:bg-blue-50">&raquo;</a>
    <?php endif; ?>
</nav>
<?php endif; ?>

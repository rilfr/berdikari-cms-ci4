<?php $pager->setSurroundCount(2) ?>

<?php
// Hitung halaman aktif dari array links()
$currentPage = 1;
foreach ($pager->links() as $link) {
    if ($link['active']) { $currentPage = (int) $link['title']; break; }
}
?>

<nav class="flex items-center justify-between">
    <p class="text-xs text-gray-400 font-medium">
        Halaman <?= $currentPage ?> dari <?= $pager->getPageCount() ?>
    </p>
    <div class="flex items-center gap-1">
        <?php if ($pager->hasPreviousPage()): ?>
        <a href="<?= $pager->getPreviousPageURI() ?>"
           class="px-3 py-1.5 text-xs font-bold rounded-lg border border-gray-200 hover:bg-gray-100 transition-colors text-gray-600">
            ← Sebelumnya
        </a>
        <?php endif; ?>

        <?php foreach ($pager->links() as $link): ?>
        <a href="<?= $link['uri'] ?>"
           class="px-3 py-1.5 text-xs font-bold rounded-lg transition-colors <?= $link['active'] ? 'bg-gray-900 text-white' : 'border border-gray-200 hover:bg-gray-100 text-gray-600' ?>">
            <?= $link['title'] ?>
        </a>
        <?php endforeach; ?>

        <?php if ($pager->hasNextPage()): ?>
        <a href="<?= $pager->getNextPageURI() ?>"
           class="px-3 py-1.5 text-xs font-bold rounded-lg border border-gray-200 hover:bg-gray-100 transition-colors text-gray-600">
            Berikutnya →
        </a>
        <?php endif; ?>
    </div>
</nav>
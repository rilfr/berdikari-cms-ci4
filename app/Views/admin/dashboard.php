<?= $this->extend('layouts/admin') ?>

<?= $this->section('topbar_actions') ?>
<a href="/admin/artikel/buat" class="bg-gray-900 text-white text-xs font-bold px-5 py-2.5 rounded-xl hover:bg-gray-700 transition-colors tracking-wide flex items-center gap-2">
    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
    Artikel Baru
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Stat Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-gray-400 mb-3">Total Artikel</p>
        <p class="text-4xl font-extrabold tracking-tighter"><?= number_format($stats['total']) ?></p>
        <p class="text-xs text-gray-400 mt-1 font-medium">Semua status</p>
    </div>
    <div class="bg-gray-900 text-white rounded-2xl p-6">
        <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-white/50 mb-3">Dipublikasikan</p>
        <p class="text-4xl font-extrabold tracking-tighter"><?= number_format($stats['published']) ?></p>
        <p class="text-xs text-white/50 mt-1 font-medium">Artikel aktif</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-gray-400 mb-3">Draft</p>
        <p class="text-4xl font-extrabold tracking-tighter text-amber-500"><?= number_format($stats['draft']) ?></p>
        <p class="text-xs text-gray-400 mt-1 font-medium">Belum dipublikasikan</p>
    </div>
</div>

<!-- Category breakdown + Recent Articles -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Categories -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h3 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-5">Per Kategori</h3>
        <div class="space-y-4">
            <?php
            $catColors = ['Inspirasi'=>'bg-purple-500','Tips'=>'bg-blue-500','Berita'=>'bg-green-500','Proyek'=>'bg-orange-500'];
            $total = max($stats['total'], 1);
            foreach ($catStats as $cat => $count):
                $pct = round(($count / $total) * 100);
            ?>
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-sm font-semibold"><?= esc($cat) ?></span>
                    <span class="text-sm font-bold"><?= $count ?></span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-1.5">
                    <div class="<?= $catColors[$cat] ?? 'bg-gray-400' ?> h-1.5 rounded-full transition-all" style="width:<?= $pct ?>%"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Recent Articles -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 md:col-span-2">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-xs font-bold uppercase tracking-widest text-gray-400">Artikel Terbaru</h3>
            <a href="/admin/artikel" class="text-xs font-bold text-gray-900 hover:opacity-60 transition-opacity">Lihat semua →</a>
        </div>
        <div class="space-y-3">
            <?php foreach ($recent as $article): ?>
            <div class="flex items-center gap-4 py-3 border-b border-gray-50 last:border-0">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold truncate"><?= esc($article['title']) ?></p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        <?= esc($article['category']) ?> &bull;
                        <?= date('d M Y', strtotime($article['created_at'])) ?>
                    </p>
                </div>
                <span class="<?= $article['status'] === 'published' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' ?> text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full flex-shrink-0">
                    <?= $article['status'] === 'published' ? 'Publik' : 'Draft' ?>
                </span>
                <a href="/admin/artikel/edit/<?= $article['id'] ?>" class="text-gray-400 hover:text-gray-900 transition-colors flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>
<?= $this->endSection() ?>

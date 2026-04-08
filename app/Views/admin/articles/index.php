<?= $this->extend('layouts/admin') ?>

<?= $this->section('topbar_actions') ?>
<a href="/admin/artikel/buat" class="bg-gray-900 text-white text-xs font-bold px-5 py-2.5 rounded-xl hover:bg-gray-700 transition-colors tracking-wide flex items-center gap-2">
    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
    Artikel Baru
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Filter & Search Bar -->
<div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6">
    <form method="get" class="flex flex-col md:flex-row gap-3 items-end">
        <div class="flex-1">
            <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">Cari Artikel</label>
            <input type="text" name="q" value="<?= esc($search ?? '') ?>"
                placeholder="Ketik judul artikel..."
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-gray-900 transition">
        </div>
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">Kategori</label>
            <select name="kategori" class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-gray-900 transition bg-white">
                <option value="">Semua Kategori</option>
                <?php foreach (['Inspirasi','Tips','Berita','Proyek'] as $cat): ?>
                <option value="<?= $cat ?>" <?= ($category ?? '') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">Status</label>
            <select name="status" class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-gray-900 transition bg-white">
                <option value="">Semua Status</option>
                <option value="published" <?= ($status ?? '') === 'published' ? 'selected' : '' ?>>Dipublikasikan</option>
                <option value="draft" <?= ($status ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
            </select>
        </div>
        <button type="submit" class="bg-gray-900 text-white text-sm font-bold px-5 py-2.5 rounded-xl hover:bg-gray-700 transition-colors">
            Cari
        </button>
        <?php if ($search || $category || $status): ?>
        <a href="/admin/artikel" class="text-sm font-semibold text-gray-400 hover:text-gray-700 transition-colors py-2.5">Reset</a>
        <?php endif; ?>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <?php if (empty($articles)): ?>
    <div class="text-center py-20">
        <svg class="w-12 h-12 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <p class="text-gray-400 font-semibold">Belum ada artikel</p>
        <a href="/admin/artikel/buat" class="mt-4 inline-block bg-gray-900 text-white text-sm font-bold px-5 py-2.5 rounded-xl hover:bg-gray-700 transition-colors">+ Buat Artikel</a>
    </div>
    <?php else: ?>
    <table class="w-full">
        <thead>
            <tr class="border-b border-gray-100">
                <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-6 py-4">Artikel</th>
                <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-4 py-4 hidden md:table-cell">Kategori</th>
                <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-4 py-4 hidden md:table-cell">Tanggal</th>
                <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-4 py-4">Status</th>
                <th class="text-right text-[10px] font-bold uppercase tracking-widest text-gray-400 px-6 py-4">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php foreach ($articles as $article): ?>
            <tr class="hover:bg-gray-50 transition-colors group">
                <!-- Title + cover -->
                <td class="px-6 py-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-10 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                            <?php if ($article['cover_image']): ?>
                            <img src="<?= base_url('uploads/articles/' . $article['cover_image']) ?>"
                                 onerror="this.src='<?= base_url('assets/images/' . $article['cover_image']) ?>'"
                                 class="w-full h-full object-cover" alt="">
                            <?php else: ?>
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold truncate max-w-xs"><?= esc($article['title']) ?></p>
                            <p class="text-xs text-gray-400 mt-0.5 truncate max-w-xs"><?= esc($article['slug']) ?></p>
                        </div>
                    </div>
                </td>
                <!-- Category -->
                <td class="px-4 py-4 hidden md:table-cell">
                    <?php
                    $catColor = ['Inspirasi'=>'bg-purple-100 text-purple-700','Tips'=>'bg-blue-100 text-blue-700','Berita'=>'bg-green-100 text-green-700','Proyek'=>'bg-orange-100 text-orange-700'];
                    $color = $catColor[$article['category']] ?? 'bg-gray-100 text-gray-700';
                    ?>
                    <span class="<?= $color ?> text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                        <?= esc($article['category']) ?>
                    </span>
                </td>
                <!-- Date -->
                <td class="px-4 py-4 hidden md:table-cell">
                    <span class="text-xs text-gray-500 font-medium">
                        <?= date('d M Y', strtotime($article['created_at'])) ?>
                    </span>
                </td>
                <!-- Status -->
                <td class="px-4 py-4">
                    <span class="<?= $article['status'] === 'published' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' ?> text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                        <?= $article['status'] === 'published' ? 'Publik' : 'Draft' ?>
                    </span>
                </td>
                <!-- Actions -->
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <?php if ($article['status'] === 'published'): ?>
                        <a href="/newsroom/<?= esc($article['slug']) ?>" target="_blank"
                           class="p-2 text-gray-400 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors" title="Lihat">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                        <?php endif; ?>
                        <a href="/admin/artikel/edit/<?= $article['id'] ?>"
                           class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form action="/admin/artikel/hapus/<?= $article['id'] ?>" method="post"
                              onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                            <?= csrf_field() ?>
                            <button type="submit"
                                class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <?php if ($pager): ?>
    <div class="px-6 py-4 border-t border-gray-100">
        <?= $pager->links('default', 'tailwind_pagination') ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

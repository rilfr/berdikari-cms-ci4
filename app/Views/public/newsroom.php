<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsroom | Berdikari Konstruksi</title>
        <!-- Preconnect untuk font lebih cepat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Static utility CSS (ganti Tailwind CDN) -->
    <link rel="stylesheet" href="<?= base_url('assets/css/berdikari-utils.css') ?>">
    <!-- Font load async agar tidak block render -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"></noscript>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .gallery-card { border-radius: 16px; overflow: hidden; aspect-ratio: 16/9; display: block; }
        .gallery-card img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.7s ease; }
        .gallery-card:hover img { transform: scale(1.05); }
        .category-tag { font-size: 10px; font-weight: 700; letter-spacing: 0.2em; text-transform: uppercase; color: #999; }
        .fade-in { animation: fadeIn 0.6s ease forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="px-6 md:px-12 lg:px-24">

    <!-- Header Navigation -->
    <nav class="flex justify-between items-center py-8">
        <a href="/" class="font-bold text-lg tracking-tight hover:opacity-70 transition-opacity">
            Berdikari Konstruksi
        </a>
        <img src="<?= base_url('assets/logo.png') ?>" alt="Logo" class="h-8 w-auto" onerror="this.style.display='none'">
    </nav>

    <!-- Hero -->
    <header class="mt-20 mb-16 max-w-2xl fade-in">
        <h1 class="text-6xl md:text-8xl font-bold tracking-tighter text-[#333] mb-8">Newsroom</h1>
        <p class="text-lg text-gray-400 leading-relaxed font-medium">
            Kumpulan artikel, tren, dan berita terbaru seputar dunia konstruksi dan desain yang berpusat pada manusia.
        </p>
    </header>

    <!-- Category Filter -->
    <div class="flex flex-wrap gap-3 mb-16 fade-in" style="animation-delay: 0.1s;">
        <?php
        $cats = ['','Inspirasi','Tips','Berita','Proyek'];
        $catLabels = ['' => 'Semua', 'Inspirasi'=>'Inspirasi','Tips'=>'Tips','Berita'=>'Berita','Proyek'=>'Proyek'];
        foreach ($cats as $cat):
            $isActive = ($activeCategory ?? '') === $cat;
        ?>
        <a href="<?= $cat ? '/newsroom/kategori/' . strtolower($cat) : '/newsroom' ?>"
           class="px-5 py-2 rounded-full text-xs font-bold uppercase tracking-widest border transition-all
                  <?= $isActive ? 'bg-gray-900 text-white border-gray-900' : 'border-gray-200 text-gray-500 hover:border-gray-400 hover:text-gray-800' ?>">
            <?= $catLabels[$cat] ?>
        </a>
        <?php endforeach; ?>

        <?php if ($totalArticles > 0): ?>
        <span class="ml-auto self-center text-xs font-bold text-gray-300 uppercase tracking-widest">
            <?= $totalArticles ?> artikel
        </span>
        <?php endif; ?>
    </div>

    <!-- Articles Grid -->
    <main class="grid grid-cols-1 md:grid-cols-3 gap-x-8 gap-y-16 mb-40 fade-in" style="animation-delay: 0.2s;">
        <?php if (empty($articles)): ?>
        <div class="md:col-span-3 text-center py-20 text-gray-300">
            <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <p class="text-lg font-semibold">Belum ada artikel di kategori ini</p>
        </div>
        <?php else: ?>
        <?php foreach ($articles as $article): ?>
        <div class="flex flex-col">
            <!-- Cover -->
            <a href="/newsroom/<?= esc($article['slug']) ?>" class="gallery-card mb-6 bg-gray-100 block">
                <?php if ($article['cover_image']): ?>
                <img loading="lazy" decoding="async" src="<?= base_url('uploads/articles/' . $article['cover_image']) ?>"
                     onerror="this.src='<?= base_url('assets/images/' . $article['cover_image']) ?>'"
                     alt="<?= esc($article['title']) ?>">
                <?php else: ?>
                <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"/></svg>
                </div>
                <?php endif; ?>
            </a>

            <!-- Meta -->
            <div class="flex items-center space-x-2 mb-2">
                <span class="category-tag"><?= esc($article['category']) ?></span>
                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                <span class="text-[10px] font-bold text-gray-300 uppercase tracking-widest">
                    <?= date('d M Y', strtotime($article['published_at'] ?? $article['created_at'])) ?>
                </span>
            </div>

            <!-- Title -->
            <a href="/newsroom/<?= esc($article['slug']) ?>">
                <h2 class="text-2xl font-bold leading-tight mb-4 hover:text-gray-500 cursor-pointer transition-colors">
                    <?= esc($article['title']) ?>
                </h2>
            </a>

            <!-- Excerpt -->
            <?php
            $excerpt = $article['excerpt'] ?: strip_tags(substr($article['content'], 0, 160)) . '...';
            ?>
            <p class="text-gray-400 text-sm leading-relaxed"><?= esc($excerpt) ?></p>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </main>

    <!-- Pagination -->
    <?php if ($pager && $pager->getPageCount() > 1): ?>
    <div class="flex justify-center gap-2 mb-20">
        <?php if ($pager->hasPreviousPage()): ?>
        <a href="<?= $pager->getPreviousPageURI() ?>" class="px-5 py-2.5 text-xs font-bold border border-gray-200 rounded-full hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-all">← Sebelumnya</a>
        <?php endif; ?>
        <?php foreach ($pager->links() as $link): ?>
        <a href="<?= $link['uri'] ?>"
           class="px-4 py-2.5 text-xs font-bold border rounded-full transition-all <?= $link['active'] ? 'bg-gray-900 text-white border-gray-900' : 'border-gray-200 hover:bg-gray-100' ?>">
            <?= $link['title'] ?>
        </a>
        <?php endforeach; ?>
        <?php if ($pager->hasNextPage()): ?>
        <a href="<?= $pager->getNextPageURI() ?>" class="px-5 py-2.5 text-xs font-bold border border-gray-200 rounded-full hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-all">Berikutnya →</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="border-t border-gray-100 py-8 flex justify-between items-center">
        <p class="text-xs font-bold text-gray-300 uppercase tracking-widest">© <?= date('Y') ?> Berdikari Konstruksi</p>
        <a href="/" class="text-xs font-bold text-gray-400 hover:text-gray-900 transition-colors uppercase tracking-widest">← Kembali ke Home</a>
    </footer>

</body>
</html>

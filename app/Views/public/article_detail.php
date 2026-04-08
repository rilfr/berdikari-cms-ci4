<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($article['title']) ?> | Berdikari Konstruksi</title>
    <meta name="description" content="<?= esc($article['excerpt'] ?: substr(strip_tags($article['content']), 0, 160)) ?>">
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
        .category-tag { font-size: 10px; font-weight: 700; letter-spacing: 0.2em; text-transform: uppercase; color: #aaa; }
        .image-container { border-radius: 20px; overflow: hidden; }
        .fade-in { animation: fadeIn 0.7s ease forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* Article content styles */
        .article-content { color: #333; line-height: 1.9; font-size: 17px; }
        .article-content p { margin-bottom: 1.6em; }
        .article-content h2 { font-size: 1.6em; font-weight: 800; margin-top: 2.4em; margin-bottom: 0.8em; line-height: 1.2; letter-spacing: -0.03em; color: #111; }
        .article-content h3 { font-size: 1.25em; font-weight: 700; margin-top: 2em; margin-bottom: 0.6em; color: #111; }
        .article-content ul, .article-content ol { margin: 1.4em 0 1.6em 1.5em; }
        .article-content li { margin-bottom: 0.6em; }
        .article-content ul { list-style-type: disc; }
        .article-content ol { list-style-type: decimal; }
        .article-content strong { font-weight: 700; color: #111; }
        .article-content em { font-style: italic; }
        .article-content blockquote { border-left: 3px solid #111; padding-left: 1.5em; margin: 2em 0; font-style: italic; color: #666; font-size: 1.1em; }
        .article-content img { width: 100%; border-radius: 12px; margin: 2em 0; }
        .article-content a { color: #111; text-decoration: underline; text-underline-offset: 3px; }
        .article-content p.lead { font-size: 1.2em; font-weight: 500; color: #666; font-style: italic; }
        .article-content table { width: 100%; border-collapse: collapse; margin: 2em 0; }
        .article-content th, .article-content td { border: 1px solid #e5e7eb; padding: 0.75em 1em; text-align: left; font-size: 0.9em; }
        .article-content th { background: #f9f9f7; font-weight: 700; }

        /* Related cards */
        .related-card img { transition: transform 0.5s ease; }
        .related-card:hover img { transform: scale(1.04); }
    </style>
</head>
<body class="px-6 md:px-12 lg:px-24">

    <!-- Navigation -->
    <nav class="flex justify-between items-center py-8">
        <a href="/" class="font-bold text-lg tracking-tight hover:opacity-60 transition-opacity">
            Berdikari Konstruksi
        </a>
        <div class="flex items-center space-x-6">
            <a href="/newsroom" class="text-sm font-bold uppercase tracking-widest opacity-40 hover:opacity-100 transition-opacity">
                ← Newsroom
            </a>
            <img src="<?= base_url('assets/logo.png') ?>" alt="Logo" class="w-8 h-8 object-contain" onerror="this.style.display='none'">
        </div>
    </nav>

    <!-- Article Header -->
    <header class="mt-16 mb-12 max-w-4xl mx-auto text-center fade-in">
        <div class="flex items-center justify-center space-x-3 mb-6">
            <span class="category-tag"><?= esc($article['category']) ?></span>
            <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
            <span class="category-tag"><?= date('d F Y', strtotime($article['published_at'] ?? $article['created_at'])) ?></span>
            <?php if ($article['author']): ?>
            <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
            <span class="category-tag">Oleh <?= esc($article['author']) ?></span>
            <?php endif; ?>
        </div>
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold tracking-tighter leading-[1.05] mb-8">
            <?= esc($article['title']) ?>
        </h1>
        <?php if ($article['excerpt']): ?>
        <p class="text-lg text-gray-400 max-w-2xl mx-auto leading-relaxed">
            <?= esc($article['excerpt']) ?>
        </p>
        <?php endif; ?>
    </header>

    <!-- Cover Image -->
    <?php if ($article['cover_image']): ?>
    <div class="max-w-6xl mx-auto mb-20 fade-in" style="animation-delay: 0.2s;">
        <div class="image-container bg-gray-100">
            <img loading="lazy" decoding="async" src="<?= base_url('uploads/articles/' . $article['cover_image']) ?>"
                 onerror="this.src='<?= base_url('assets/images/' . $article['cover_image']) ?>'"
                 alt="<?= esc($article['title']) ?>"
                 class="w-full h-auto object-cover aspect-[21/9]">
        </div>
    </div>
    <?php endif; ?>

    <!-- Article Body -->
    <main class="max-w-3xl mx-auto article-content mb-32 fade-in" style="animation-delay: 0.4s;">
        <?= $article['content'] ?>
    </main>

    <!-- Related Articles -->
    <?php if (!empty($related)): ?>
    <section class="max-w-6xl mx-auto border-t border-gray-100 pt-20 mb-32">
        <h2 class="text-xs font-bold uppercase tracking-[0.3em] text-gray-400 mb-12">Artikel Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($related as $rel): ?>
            <a href="/newsroom/<?= esc($rel['slug']) ?>" class="related-card group block">
                <div class="rounded-2xl overflow-hidden aspect-video mb-5 bg-gray-100">
                    <?php if ($rel['cover_image']): ?>
                    <img loading="lazy" decoding="async" src="<?= base_url('uploads/articles/' . $rel['cover_image']) ?>"
                         onerror="this.src='<?= base_url('assets/images/' . $rel['cover_image']) ?>'"
                         class="w-full h-full object-cover" alt="<?= esc($rel['title']) ?>">
                    <?php else: ?>
                    <div class="w-full h-full bg-gray-200"></div>
                    <?php endif; ?>
                </div>
                <span class="category-tag"><?= esc($rel['category']) ?></span>
                <h3 class="text-lg font-bold mt-2 group-hover:text-gray-500 transition-colors leading-snug">
                    <?= esc($rel['title']) ?>
                </h3>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="border-t border-gray-100 py-8 flex justify-between items-center mb-6">
        <p class="text-xs font-bold text-gray-300 uppercase tracking-widest">© <?= date('Y') ?> Berdikari Konstruksi</p>
        <a href="/newsroom" class="text-xs font-bold text-gray-400 hover:text-gray-900 transition-colors uppercase tracking-widest">← Semua Artikel</a>
    </footer>

</body>
</html>

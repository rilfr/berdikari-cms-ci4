<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berdikari Konstruksi | Human-Centric Construction</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/landing-page.css') ?>">
</head>
<body>

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-[100] glass-nav">
        <div class="max-w-7xl mx-auto px-8 py-5 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="<?= base_url('assets/logo.png') ?>" alt="Logo Berdikari" class="h-8 w-auto" onerror="this.style.display='none'">
                <a href="/" class="font-bold text-lg tracking-tight hover:opacity-70 transition-opacity">
                    Berdikari Konstruksi
                </a>
            </div>
            <div class="hidden md:flex gap-10 text-[11px] font-bold uppercase tracking-[0.2em] opacity-80">
                <a href="#about" class="hover:opacity-100 transition-opacity">Tentang Kami</a>
                <a href="#gallery" class="hover:opacity-100 transition-opacity">Galeri</a>
                <a href="#newsroom" class="hover:opacity-100 transition-opacity">Newsroom</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative h-[250vh]" id="hero">
        <div class="sticky top-0 h-screen w-full overflow-hidden">
            <div id="hero-bg" class="absolute inset-0 bg-cover bg-center" style="background-image: url('<?= base_url('assets/images/homepagemotion.webp') ?>');">
                <div class="absolute inset-0 bg-black/30"></div>
            </div>
            <div class="relative h-full w-full flex items-center justify-center text-white px-8">
                <div id="hero-state-1" class="absolute text-center">
                    <h1 class="text-6xl md:text-[8rem] font-extrabold tracking-tighter leading-none">
                        Berdikari<br>Konstruksi
                    </h1>
                    <p class="mt-8 text-sm md:text-base font-medium tracking-[0.4em] uppercase opacity-60">
                        Human-Centric Construction
                    </p>
                </div>
                <div id="hero-state-2" class="absolute text-center opacity-0 pointer-events-none">
                    <h2 class="text-3xl md:text-5xl font-bold max-w-4xl leading-[1.1] tracking-tight">
                        Kami Tidak Hanya Menjual Jasa,<br>Kami Menjual Solusi
                    </h2>
                </div>
            </div>
            <div id="scroll-hint" class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-3">
                <span class="text-[10px] font-bold tracking-widest uppercase text-white/50">Scroll ke Bawah</span>
                <div class="w-[1px] h-12 bg-white/20 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1/2 bg-white animate-scroll-line"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="bg-white py-40 px-8 md:px-20">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-20 items-start">
            <div class="md:w-1/2">
                <h2 class="text-5xl md:text-6xl font-extrabold tracking-tighter leading-[1] reveal-title">
                    Membangun <br>dengan Hati,<br>
                    <span class="text-black/20">Merancang untuk Manusia.</span>
                </h2>
            </div>
            <div class="md:w-1/2 pt-4">
                <div class="max-w-lg reveal-text">
                    <p class="text-xl text-gray-500 leading-relaxed mb-8">
                        Filosofi <strong class="text-black font-semibold">"Human-Centric Construction"</strong> menempatkan kebutuhan manusia sebagai poros utama arsitektur.
                    </p>
                    <p class="text-lg text-gray-400 leading-relaxed italic">
                        Setiap struktur yang kami bangun adalah perpanjangan dari cara hidup penghuninya.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Gallery -->
    <section id="gallery" class="py-40 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-8 mb-16 text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold tracking-tighter mb-4">Galeri Proyek</h2>
            <p class="text-gray-400 text-sm tracking-widest uppercase font-bold">Karya Pilihan Kami</p>
        </div>
        <div class="slider-window mb-16">
            <div id="sliderTrack" class="slider-track gap-8"></div>
        </div>
        <div class="flex flex-col items-center gap-8">
            <div class="flex gap-4 items-center">
                <button id="prevBtn" class="nav-btn">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
                </button>
                <div class="flex items-center gap-4 text-[10px] font-bold tracking-[0.3em] text-gray-300">
                    <span id="currentIndexText">01</span>
                    <div class="w-16 h-px bg-gray-100 relative">
                        <div id="progressBar" class="absolute top-0 left-0 h-full bg-dark transition-all duration-700"></div>
                    </div>
                    <span>05</span>
                </div>
                <button id="nextBtn" class="nav-btn">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>
    </section>

    <!-- Newsroom — Dynamic from CMS -->
    <section id="newsroom" class="py-40 px-8 md:px-20 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-end mb-24">
                <a href="/newsroom" class="group">
                    <h2 class="text-5xl font-extrabold tracking-tighter group-hover:opacity-60 transition-opacity">
                        Newsroom
                    </h2>
                </a>
                <a href="/newsroom" class="text-xs font-bold uppercase tracking-widest opacity-30 hover:opacity-80 transition-opacity">
                    Lihat Semua →
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-16">
                <?php if (empty($articles)): ?>
                <div class="md:col-span-3 text-center py-12 text-gray-300">
                    <p class="text-lg font-semibold">Belum ada artikel.</p>
                </div>
                <?php else: ?>
                <?php foreach ($articles as $article): ?>
                <div class="group cursor-pointer">
                    <a href="/newsroom/<?= esc($article['slug']) ?>">
                        <div class="rounded-2xl overflow-hidden aspect-video mb-8 bg-gray-50">
                            <?php if ($article['cover_image']): ?>
                            <img src="<?= base_url('uploads/articles/' . $article['cover_image']) ?>"
                                 onerror="this.src='<?= base_url('assets/images/' . $article['cover_image']) ?>'"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                 alt="<?= esc($article['title']) ?>">
                            <?php else: ?>
                            <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/></svg>
                            </div>
                            <?php endif; ?>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400"><?= esc($article['category']) ?></span>
                        <h3 class="text-xl font-bold mt-3 group-hover:opacity-60 transition-opacity"><?= esc($article['title']) ?></h3>
                        <?php if ($article['excerpt']): ?>
                        <p class="text-sm text-gray-400 mt-2 leading-relaxed line-clamp-2"><?= esc($article['excerpt']) ?></p>
                        <?php endif; ?>
                    </a>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="py-40 px-8 md:px-20 bg-[#F9F9F7]">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-24">
                <h2 class="text-4xl md:text-5xl font-extrabold tracking-tighter mb-4">Apa Kata Mereka</h2>
                <p class="text-gray-400 text-sm tracking-widest uppercase font-bold">Kisah Kepuasan Klien Kami</p>
            </div>
            <div class="testi-window reveal-content">
                <div id="testiTrack" class="testi-track"></div>
            </div>
            <div class="flex flex-col items-center mt-12 gap-8">
                <div id="testiDots" class="flex gap-3"></div>
                <div class="flex gap-6 items-center">
                    <button id="testiPrev" class="nav-btn">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button id="testiNext" class="nav-btn">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="consultation" class="py-40 px-8 md:px-20 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-20 items-start">
            <div class="md:w-1/2 reveal-title">
                <h2 class="text-5xl md:text-7xl font-extrabold tracking-tighter leading-[0.9] mb-8">
                    Mulai <br>Eksplorasi <br><span class="text-black/30">Hunian Anda.</span>
                </h2>
                <p class="text-gray-400 text-lg leading-relaxed max-w-md">
                    Konsultasikan kebutuhan konstruksi, renovasi, atau interior Anda dengan tim ahli kami.
                </p>
            </div>
            <div class="md:w-1/2 w-full reveal-content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                    <div>
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" placeholder="Masukkan nama" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="tel" placeholder="0823-xxxx-xxxx" class="form-input">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Domisili / Lokasi Proyek</label>
                        <input type="text" placeholder="Contoh: Surabaya, Jawa Timur" class="form-input">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Pesan / Kebutuhan Proyek</label>
                        <textarea placeholder="Ceritakan sedikit tentang proyek impian Anda..." class="form-input h-32 resize-none"></textarea>
                    </div>
                    <div class="md:col-span-2 pt-6">
                        <button type="button"
                            class="w-full py-6 rounded-full font-bold uppercase tracking-widest transition-all duration-500 transform bg-[#F2F2F0] text-[#999] border border-black/10 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:scale-[1.01] active:scale-95">
                            Konsultasi Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 pt-32 pb-16 px-8 md:px-20">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between gap-16">
            <div class="max-w-xs">
                <h3 class="text-3xl font-extrabold tracking-tighter mb-8">Berdikari<br>Konstruksi</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Setiap rumah adalah sebuah cerita. Biarkan kami membantu Anda menuliskan bab terbaiknya.
                </p>
                <div class="flex gap-4 mt-8">
                    <a href="https://www.instagram.com/berdikaricorp.id" target="_blank" class="w-10 h-10 flex items-center justify-center rounded-full border border-gray-100 hover:bg-gray-900 hover:text-white transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    <a href="https://www.tiktok.com/@berdikaricorp.id" target="_blank" class="w-10 h-10 flex items-center justify-center rounded-full border border-gray-100 hover:bg-gray-900 hover:text-white transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.03 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.9-.32-1.98-.23-2.81.33-.85.51-1.44 1.43-1.58 2.41-.14 1.01.23 2.06.94 2.81 1.05 1.12 2.87 1.34 4.17.49.52-.35.91-.87 1.15-1.45.33-.78.35-1.64.35-2.48V.02z"/></svg>
                    </a>
                </div>
            </div>
            <div class="flex flex-col md:flex-row gap-16 md:gap-32">
                <div class="max-w-xs">
                    <h4 class="text-[10px] font-bold uppercase tracking-[0.3em] text-gray-300 mb-8">Lokasi</h4>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Jl. Pahlawan Karangsuko Trenggalek,<br>
                        RT.19/RW.4, Sukobanteng, Karangsoko,<br>
                        Kec. Trenggalek, Kabupaten Trenggalek,<br>
                        Jawa Timur 66319
                    </p>
                </div>
                <div>
                    <h4 class="text-[10px] font-bold uppercase tracking-[0.3em] text-gray-300 mb-8">Kontak</h4>
                    <a href="https://wa.me/6282336701380" target="_blank" class="text-sm font-bold hover:text-gray-400 transition-colors flex items-center gap-2">
                        0823-3670-1380
                    </a>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto mt-32 pt-16 border-t border-gray-50 text-center opacity-30">
            <p class="text-[10px] font-bold tracking-[0.2em] uppercase">© <?= date('Y') ?> Berdikari Konstruksi</p>
        </div>
    </footer>

    <script src="<?= base_url('assets/js/landing-page.js') ?>"></script>
</body>
</html>

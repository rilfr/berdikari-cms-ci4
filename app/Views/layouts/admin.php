<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Admin') ?> | Berdikari CMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar-link { @apply flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-gray-500 hover:bg-gray-100 hover:text-gray-900 transition-all; }
        .sidebar-link.active { @apply bg-gray-900 text-white; }
    </style>
    <?= $this->renderSection('head') ?>
</head>
<body class="bg-[#F6F6F4] min-h-screen">

<!-- Layout wrapper -->
<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-100 flex flex-col fixed h-full z-20">
        <!-- Logo -->
        <div class="px-6 py-6 border-b border-gray-100">
            <a href="/admin/dashboard" class="flex items-center gap-3">
                <img src="<?= base_url('assets/logo.png') ?>" alt="Logo" class="h-8 w-auto" onerror="this.style.display='none'">
                <div>
                    <div class="font-extrabold text-sm tracking-tight leading-none">Berdikari</div>
                    <div class="text-[10px] font-bold tracking-widest text-gray-400 uppercase mt-0.5">CMS Admin</div>
                </div>
            </a>
        </div>

        <!-- Nav -->
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-gray-300 px-4 mb-3">Menu Utama</p>
            <a href="/admin/dashboard" class="sidebar-link <?= (uri_string() === 'admin/dashboard' || uri_string() === 'admin') ? 'active' : '' ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Dashboard
            </a>
            <a href="/admin/artikel" class="sidebar-link <?= str_starts_with(uri_string(), 'admin/artikel') ? 'active' : '' ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
                Artikel
            </a>

            <div class="pt-4 pb-2">
                <p class="text-[10px] font-bold tracking-[0.2em] uppercase text-gray-300 px-4 mb-3">Website</p>
            </div>
            <a href="/" target="_blank" class="sidebar-link">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Lihat Website
            </a>
            <a href="/newsroom" target="_blank" class="sidebar-link">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v8a2 2 0 01-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                Newsroom Publik
            </a>
        </nav>

        <!-- User info -->
        <div class="px-4 py-4 border-t border-gray-100">
            <div class="flex items-center gap-3 px-2">
                <div class="w-8 h-8 rounded-full bg-gray-900 flex items-center justify-center text-white text-xs font-bold">
                    <?= strtoupper(substr(session()->get('admin_username') ?? 'A', 0, 1)) ?>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold truncate"><?= esc(session()->get('admin_username') ?? 'Admin') ?></div>
                    <div class="text-[10px] text-gray-400">Administrator</div>
                </div>
                <a href="/admin/logout" title="Logout">
                    <svg class="w-4 h-4 text-gray-400 hover:text-red-500 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main content -->
    <main class="ml-64 flex-1 flex flex-col min-h-screen">
        <!-- Top bar -->
        <header class="bg-white border-b border-gray-100 px-8 py-4 flex items-center justify-between sticky top-0 z-10">
            <div>
                <h1 class="text-lg font-extrabold tracking-tight"><?= esc($pageTitle ?? 'Dashboard') ?></h1>
                <?php if (isset($breadcrumb)): ?>
                <p class="text-xs text-gray-400 mt-0.5"><?= esc($breadcrumb) ?></p>
                <?php endif; ?>
            </div>
            <div class="flex items-center gap-3">
                <?= $this->renderSection('topbar_actions') ?>
            </div>
        </header>

        <!-- Flash messages -->
        <div class="px-8 pt-6">
            <?php if (session()->getFlashdata('success')): ?>
            <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl text-sm font-medium mb-0" id="flash-msg">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
            <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl text-sm font-medium mb-0" id="flash-msg">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl text-sm mb-0">
                <p class="font-bold mb-2">Terdapat kesalahan:</p>
                <ul class="list-disc list-inside space-y-1">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>

        <!-- Page content -->
        <div class="flex-1 px-8 py-6">
            <?= $this->renderSection('content') ?>
        </div>

        <footer class="px-8 py-4 border-t border-gray-100 text-center text-[11px] text-gray-300 font-bold tracking-widest uppercase">
            © <?= date('Y') ?> Berdikari Konstruksi CMS
        </footer>
    </main>
</div>

<script>
// Auto-hide flash messages
setTimeout(() => {
    const msg = document.getElementById('flash-msg');
    if (msg) { msg.style.transition='opacity 0.5s'; msg.style.opacity='0'; setTimeout(()=>msg.remove(),500); }
}, 4000);
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>

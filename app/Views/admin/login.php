<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Berdikari CMS</title>
        <!-- Static utility CSS + Font optimized -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="<?= base_url('assets/css/berdikari-utils.css') ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"></noscript>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F6F6F4] min-h-screen flex items-center justify-center p-6">

<div class="w-full max-w-md">
    <!-- Logo -->
    <div class="text-center mb-10">
        <img src="<?= base_url('assets/logo.png') ?>" alt="Logo" class="h-12 w-auto mx-auto mb-4" onerror="this.style.display='none'">
        <h1 class="text-3xl font-extrabold tracking-tighter">Berdikari Konstruksi</h1>
        <p class="text-sm text-gray-400 mt-1 font-medium tracking-wider uppercase">CMS Admin Panel</p>
    </div>

    <!-- Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
        <h2 class="text-xl font-bold mb-6">Masuk ke Dashboard</h2>

        <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-5 font-medium">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm mb-5 font-medium">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
        <?php endif; ?>

        <form action="/admin/login" method="post">
            <?= csrf_field() ?>

            <div class="mb-5">
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Username atau Email</label>
                <input type="text" name="identifier" value="<?= old('identifier') ?>" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition"
                    placeholder="admin atau admin@email.com">
            </div>

            <div class="mb-6">
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Password</label>
                <input type="password" name="password" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition"
                    placeholder="••••••••">
            </div>

            <button type="submit"
                class="w-full bg-gray-900 text-white font-bold py-3.5 rounded-xl hover:bg-gray-700 transition-colors tracking-wide text-sm">
                Masuk
            </button>
        </form>
    </div>

    <p class="text-center text-xs text-gray-400 mt-6">
        <a href="/" class="hover:text-gray-700 transition-colors">← Kembali ke Website</a>
    </p>
</div>

</body>
</html>

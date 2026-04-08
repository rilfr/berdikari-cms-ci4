<?= $this->extend('layouts/admin') ?>

<?= $this->section('head') ?>
<!-- TinyMCE CDN (self-hosted alternative: tinymce/tinymce-self-hosted) -->
<script src="https://cdn.tiny.cloud/1/syryd26qrpmg84r3je39zeuq9blwfqtlg9i181azzpicfw5p/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<?= $this->endSection() ?>

<?= $this->section('topbar_actions') ?>
<a href="/admin/artikel" class="text-sm font-semibold text-gray-500 hover:text-gray-900 transition-colors flex items-center gap-1.5">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Kembali ke Daftar
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<form action="<?= esc($formAction) ?>" method="post" enctype="multipart/form-data" id="articleForm">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- LEFT: Main content -->
        <div class="lg:col-span-2 space-y-5">

            <!-- Title -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Judul Artikel *</label>
                <input type="text" name="title" id="title"
                    value="<?= esc(old('title', $article['title'] ?? '')) ?>"
                    placeholder="Masukkan judul artikel yang menarik..."
                    required
                    class="w-full text-2xl font-bold border-0 border-b-2 border-gray-100 focus:border-gray-900 focus:outline-none py-2 transition-colors placeholder-gray-200">
                <p class="text-xs text-gray-400 mt-2 font-medium" id="slugPreview">
                    Slug: <span id="slugText" class="font-bold text-gray-600"><?= esc($article['slug'] ?? '') ?></span>
                </p>
            </div>

            <!-- Rich Text Editor -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-4">Isi Artikel *</label>
                <textarea name="content" id="content" class="w-full min-h-[400px] border border-gray-100 rounded-xl p-4 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 transition font-medium"><?= old('content', $article['content'] ?? '') ?></textarea>
            </div>

            <!-- Excerpt -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Ringkasan / Excerpt</label>
                <textarea name="excerpt" rows="3"
                    placeholder="Ringkasan singkat artikel (tampil di daftar newsroom)..."
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-gray-900 transition resize-none"><?= esc(old('excerpt', $article['excerpt'] ?? '')) ?></textarea>
                <p class="text-xs text-gray-400 mt-2">Biarkan kosong untuk menggunakan awal isi artikel.</p>
            </div>

        </div>

        <!-- RIGHT: Meta / sidebar -->
        <div class="space-y-5">

            <!-- Publish Box -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-5">Publikasi</h3>

                <div class="mb-4">
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Status *</label>
                    <select name="status" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-gray-900 transition bg-white">
                        <option value="draft" <?= old('status', $article['status'] ?? '') === 'draft' ? 'selected' : '' ?>>📝 Draft</option>
                        <option value="published" <?= old('status', $article['status'] ?? '') === 'published' ? 'selected' : '' ?>>🌐 Dipublikasikan</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Penulis</label>
                    <input type="text" name="author"
                        value="<?= esc(old('author', $article['author'] ?? 'Berdikari Konstruksi')) ?>"
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-gray-900 transition">
                </div>

                <div class="flex gap-3">
                    <button type="submit" name="status_override" value=""
                        class="flex-1 bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-gray-700 transition-colors text-sm tracking-wide">
                        <?= isset($article) ? 'Simpan Perubahan' : 'Simpan' ?>
                    </button>
                </div>
            </div>

            <!-- Category -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4">Kategori *</h3>
                <div class="space-y-2">
                    <?php foreach (['Inspirasi','Tips','Berita','Proyek'] as $cat):
                        $catDesc = ['Inspirasi'=>'Ide & inspirasi desain','Tips'=>'Tips & panduan praktis','Berita'=>'Berita & update terkini','Proyek'=>'Dokumentasi proyek'];
                    ?>
                    <label class="flex items-center gap-3 p-3 rounded-xl cursor-pointer hover:bg-gray-50 transition-colors">
                        <input type="radio" name="category" value="<?= $cat ?>"
                            <?= old('category', $article['category'] ?? '') === $cat ? 'checked' : '' ?>
                            class="accent-gray-900">
                        <div>
                            <p class="text-sm font-semibold"><?= $cat ?></p>
                            <p class="text-xs text-gray-400"><?= $catDesc[$cat] ?></p>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Cover Image -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4">Gambar Cover</h3>

                <!-- Preview -->
                <div id="coverPreview" class="mb-4 rounded-xl overflow-hidden aspect-video bg-gray-50 flex items-center justify-center">
                    <?php if (!empty($article['cover_image'])): ?>
                    <img id="coverImg"
                         src="<?= base_url('uploads/articles/' . $article['cover_image']) ?>"
                         onerror="this.src='<?= base_url('assets/images/' . $article['cover_image']) ?>'"
                         class="w-full h-full object-cover" alt="Cover">
                    <?php else: ?>
                    <div id="coverPlaceholder" class="text-center text-gray-300">
                        <svg class="w-10 h-10 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-xs font-medium">Belum ada gambar</p>
                    </div>
                    <?php endif; ?>
                </div>

                <label class="block w-full cursor-pointer">
                    <input type="file" name="cover_image" id="coverInput" accept="image/*" class="hidden">
                    <span class="block w-full text-center border-2 border-dashed border-gray-200 rounded-xl py-3 text-sm font-semibold text-gray-500 hover:border-gray-400 hover:text-gray-700 transition-colors">
                        📁 Pilih Gambar
                    </span>
                </label>
                <p class="text-xs text-gray-400 mt-2 text-center">JPG, PNG, WEBP – maks. 2MB</p>
            </div>

        </div>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// TinyMCE initialization
tinymce.init({
    selector: '#content',
    height: 500,
    plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
    images_upload_url: '<?= base_url('admin/artikel/upload-gambar') ?>',
    images_upload_handler: function (blobInfo, progress) {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            xhr.withCredentials = false;
            xhr.open('POST', '<?= base_url('admin/artikel/upload-gambar') ?>');
            xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('[name="csrf_token"]')?.value || '');
            xhr.upload.onprogress = e => progress(e.loaded / e.total * 100);
            xhr.onload = () => {
                if (xhr.status !== 200) { reject('Upload gagal: ' + xhr.status); return; }
                const json = JSON.parse(xhr.responseText);
                if (!json || typeof json.location !== 'string') { reject('Respons tidak valid'); return; }
                resolve(json.location);
            };
            xhr.onerror = () => reject('Upload error: ' + xhr.status);
            const formData = new FormData();
            formData.append('image', blobInfo.blob(), blobInfo.filename());
            // Append CSRF
            const csrfField = document.querySelector('input[name^="csrf"]');
            if (csrfField) formData.append(csrfField.name, csrfField.value);
            xhr.send(formData);
        });
    },
    content_style: "body { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; line-height: 1.8; max-width: 800px; margin: 20px auto; } h2 { font-size: 1.5em; font-weight: 800; margin-top: 2em; } p { margin-bottom: 1.2em; }",
    font_family_formats: "Plus Jakarta Sans=Plus Jakarta Sans,sans-serif; Arial=arial,helvetica,sans-serif; Georgia=georgia,palatino;",
    setup: function(editor) {
        editor.on('Change', function() {
            editor.save(); // sync back to textarea
        });
    }
});

// Slug preview from title
const titleInput = document.getElementById('title');
const slugText   = document.getElementById('slugText');
let existingSlug = slugText.textContent.trim();

function makeSlug(str) {
    return str.toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .trim()
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
}

titleInput.addEventListener('input', function() {
    if (!existingSlug) { // Only auto-update slug for new articles
        slugText.textContent = makeSlug(this.value) || '—';
    }
});

// Cover image preview
document.getElementById('coverInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(ev) {
        const preview = document.getElementById('coverPreview');
        preview.innerHTML = `<img src="${ev.target.result}" class="w-full h-full object-cover" alt="Preview">`;
    };
    reader.readAsDataURL(file);
});
</script>
<?= $this->endSection() ?>

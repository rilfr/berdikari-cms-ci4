<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BerdikariSeeder extends Seeder
{
    public function run()
    {
        // Seed admin user
        $this->db->table('admin_users')->insert([
            'username'   => 'admin',
            'email'      => 'admin@berdikarikonstruksi.com',
            'password'   => password_hash('Berdikari2026!', PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Seed sample articles
        $articles = [
            [
                'title'        => 'Tren Desain Human-Centric di Tahun 2025',
                'slug'         => 'tren-desain-human-centric-2025',
                'excerpt'      => 'Memasuki tahun 2025, dunia arsitektur dan konstruksi mengalami pergeseran paradigma yang signifikan. Kini perhatian utama beralih pada manusia itu sendiri.',
                'content'      => '<p class="lead">Memasuki tahun 2025, paradigma dalam dunia arsitektur dan desain mengalami pergeseran signifikan. Jika sebelumnya desain lebih berfokus pada estetika dan efisiensi semata, kini perhatian utama beralih pada satu hal yang lebih fundamental: manusia itu sendiri.</p>

<p>Konsep <strong>human-centric design (HCD)</strong> tidak lagi sekadar pendekatan alternatif, melainkan telah menjadi standar baru dalam merancang ruang hidup, bekerja, dan berinteraksi.</p>

<h2>Mengapa Human-Centric Design Menjadi Tren di 2025?</h2>
<p>Ada beberapa faktor utama yang mendorong meningkatnya adopsi desain human-centric:</p>
<ul>
<li><strong>Kesadaran Kesehatan Pasca-Pandemi</strong>: Kualitas udara, ventilasi, dan pencahayaan alami kini menjadi indikator utama.</li>
<li><strong>Urbanisasi dan Kepadatan Kota</strong>: Dibutuhkan desain yang mampu menjaga kualitas hidup di tengah keterbatasan ruang.</li>
<li><strong>Perkembangan Teknologi</strong>: Integrasi IoT memungkinkan bangunan menjadi lebih responsif.</li>
<li><strong>Tuntutan Keberlanjutan</strong>: Desain yang mendukung kesejahteraan manusia secara jangka panjang.</li>
</ul>

<h2>5 Tren Utama Human-Centric Design</h2>
<p>Dari penelitian dan observasi lapangan kami, berikut lima tren yang paling dominan:</p>
<ol>
<li>Biophilic Design — menghadirkan alam ke dalam ruang</li>
<li>Fleksibilitas Ruang — ruang yang bisa beradaptasi</li>
<li>Akustik dan Kenyamanan Sensorik</li>
<li>Inklusivitas dan Aksesibilitas Universal</li>
<li>Material Sehat dan Berkelanjutan</li>
</ol>',
                'cover_image'  => 'cover-news1.jpg',
                'category'     => 'Inspirasi',
                'status'       => 'published',
                'author'       => 'Tim Berdikari',
                'published_at' => '2024-02-24 08:00:00',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'title'        => 'Memilih Material Berkualitas Namun Tetap Efisien',
                'slug'         => 'material-berkualitas-tetap-efisien',
                'excerpt'      => 'Bagaimana cara menyeimbangkan antara kualitas material premium dan anggaran yang terbatas? Panduan lengkap dari tim ahli Berdikari.',
                'content'      => '<p class="lead">Salah satu tantangan terbesar dalam proyek konstruksi adalah menemukan keseimbangan antara kualitas material dan efisiensi anggaran. Banyak klien yang merasa harus berkompromi — padahal tidak harus demikian.</p>

<h2>Prinsip Dasar Pemilihan Material</h2>
<p>Sebelum memilih material, ada tiga prinsip yang harus dipahami:</p>
<ul>
<li><strong>Life Cycle Cost</strong>: Pertimbangkan biaya jangka panjang, bukan hanya harga awal</li>
<li><strong>Kesesuaian Iklim</strong>: Material yang cocok untuk iklim tropis Indonesia</li>
<li><strong>Ketersediaan Lokal</strong>: Material lokal seringkali lebih ekonomis dan berkelanjutan</li>
</ul>

<h2>Rekomendasi Material Efisien</h2>
<p>Tim Berdikari telah menguji berbagai material selama bertahun-tahun. Berikut rekomendasi kami untuk proyek residential:</p>
<p>Untuk struktur, beton ready-mix dengan campuran fly ash dapat mengurangi biaya hingga 15% tanpa mengorbankan kekuatan. Untuk finishing, cat berbasis air terbaru menawarkan durabilitas setara cat minyak dengan harga yang jauh lebih terjangkau.</p>',
                'cover_image'  => 'cover-news2.jpg',
                'category'     => 'Tips',
                'status'       => 'published',
                'author'       => 'Tim Berdikari',
                'published_at' => '2023-11-05 08:00:00',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'title'        => 'Proyek Renovasi Berdikari di Trenggalek, Jawa Timur',
                'slug'         => 'proyek-renovasi-trenggalek-jawa-timur',
                'excerpt'      => 'Dokumentasi lengkap proyek renovasi rumah tinggal di Trenggalek yang berhasil mentransformasi hunian lama menjadi ruang hidup modern dan fungsional.',
                'content'      => '<p class="lead">Proyek renovasi rumah di Trenggalek, Jawa Timur ini menjadi salah satu pencapaian terbaik Berdikari Konstruksi di tahun 2024. Sebuah rumah peninggalan era 1990-an berhasil ditransformasi menjadi hunian modern yang tetap menghormati karakter aslinya.</p>

<h2>Tantangan Proyek</h2>
<p>Renovasi rumah lama memiliki tantangan tersendiri dibanding membangun dari nol. Tim kami menghadapi beberapa kendala utama:</p>
<ul>
<li>Struktur pondasi yang perlu diperkuat tanpa harus dibongkar total</li>
<li>Sistem plumbing lama yang sudah tidak efisien</li>
<li>Keinginan klien untuk mempertahankan elemen-elemen bersejarah keluarga</li>
</ul>

<h2>Solusi Kreatif Tim Berdikari</h2>
<p>Dengan pendekatan human-centric, kami menempatkan kebutuhan dan kenangan keluarga sebagai panduan desain. Hasilnya adalah rumah yang terasa baru namun tetap memiliki jiwa lama yang membawa kehangatan.</p>
<p>Proyek ini diselesaikan dalam waktu 4 bulan dengan anggaran yang sesuai rencana awal — sebuah pencapaian yang jarang terjadi di industri konstruksi.</p>',
                'cover_image'  => 'project-renovasi-rumah-jawa-timur-2024.JPG',
                'category'     => 'Berita',
                'status'       => 'published',
                'author'       => 'Tim Berdikari',
                'published_at' => '2024-04-10 08:00:00',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('articles')->insertBatch($articles);
    }
}

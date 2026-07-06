<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Article::create([
            'title' => 'Tips Merawat Pakaian Bordir Agar Awet',
            'slug' => 'tips-merawat-pakaian-bordir-agar-awet',
            'excerpt' => 'Pakaian dengan bordir memerlukan perawatan khusus agar tampilannya tetap cantik dan awet.',
            'content' => '<p>Pakaian yang memiliki bordir adalah investasi berharga yang perlu perawatan khusus. Berikut adalah beberapa tips untuk merawat pakaian bordir agar tetap awet dan indah:</p>
                <h3>1. Mencuci dengan Cara yang Tepat</h3>
                <p>Gunakan air dingin saat mencuci pakaian bordir. Hindari air panas karena dapat memudarkan warna dan merusak benang bordir. Gunakan deterjen lembut dan jangan gunakan pemutih.</p>
                <h3>2. Jangan Gunakan Mesin Cuci</h3>
                <p>Sebaiknya cuci pakaian bordir secara manual untuk menghindari gesekan yang berlebihan. Cukup rendam beberapa menit dan gosok lembut dengan tangan.</p>
                <h3>3. Pengeringan yang Benar</h3>
                <p>Jangan peras atau puntir pakaian. Tiriskan air dengan cara diperas perlahan dan keringkan di tempat yang berventilasi baik, tidak di bawah sinar matahari langsung.</p>
                <h3>4. Penyimpanan yang Aman</h3>
                <p>Simpan pakaian bordir di tempat yang kering dan sejuk. Gunakan gantungan untuk pakaian yang memerlukan atau lipat dengan hati-hati untuk pakaian lainnya.</p>',
            'image_path' => 'articles/tips-bordir-1.jpg',
            'is_published' => true,
            'published_at' => now()->subDays(10),
        ]);

        Article::create([
            'title' => 'Tren Desain Seragam Kantor 2026',
            'slug' => 'tren-desain-seragam-kantor-2026',
            'excerpt' => 'Perkembangan tren desain seragam kantor terus berkembang mengikuti kebutuhan zaman modern.',
            'content' => '<p>Tahun 2026 membawa berbagai tren baru dalam desain seragam kantor yang mencerminkan profesionalisme dan kenyamanan kerja.</p>
                <h3>Warna-Warna Cerah dan Berani</h3>
                <p>Warna-warna cerah seperti navy, forest green, dan maroon semakin populer menggantikan warna-warna netral tradisional.</p>
                <h3>Material Berkualitas Tinggi</h3>
                <p>Bahan-bahan breathable dan anti-kusut semakin dicari untuk kenyamanan penggunaan dalam jangka panjang.</p>
                <h3>Desain yang Fleksibel</h3>
                <p>Desain seragam yang dapat dipadukan dengan berbagai aksesori memberikan fleksibilitas dan gaya personal yang lebih tinggi.</p>',
            'image_path' => 'articles/tren-seragam-2026.jpg',
            'is_published' => true,
            'published_at' => now()->subDays(5),
        ]);

        Article::create([
            'title' => 'Pentingnya Memilih Jasa Konveksi yang Tepat',
            'slug' => 'pentingnya-memilih-jasa-konveksi-yang-tepat',
            'excerpt' => 'Memilih jasa konveksi yang tepat adalah kunci kesuksesan produksi pakaian Anda.',
            'content' => '<p>Ketika membutuhkan jasa konveksi, banyak faktor yang perlu dipertimbangkan untuk memastikan hasil produksi yang memuaskan.</p>
                <h3>Pengalaman dan Portofolio</h3>
                <p>Pilih konveksi yang memiliki pengalaman bertahun-tahun dan portofolio yang menunjukkan kualitas kerja mereka.</p>
                <h3>Kapasitas Produksi</h3>
                <p>Pastikan konveksi dapat menangani volume pesanan Anda dan memiliki deadline yang sesuai kebutuhan.</p>
                <h3>Kualitas Material dan Tenaga Kerja</h3>
                <p>Verifikasi kualitas bahan baku yang digunakan dan skill tenaga kerja mereka melalui sample produk.</p>
                <h3>Harga yang Kompetitif</h3>
                <p>Bandingkan harga dengan konveksi lain, tetapi jangan hanya memilih berdasarkan harga terendah tanpa mempertimbangkan kualitas.</p>',
            'image_path' => 'articles/memilih-konveksi.jpg',
            'is_published' => true,
            'published_at' => now()->subDays(2),
        ]);
    }
}

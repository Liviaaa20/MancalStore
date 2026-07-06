<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Portfolio::create([
            'title' => 'Seragam Kantor PT Maju Jaya',
            'description' => 'Produksi seragam kantor untuk 200 karyawan dengan logo bordir dan warna custom.',
            'category' => 'Seragam Kantor',
            'image_path' => 'portfolios/seragam-kantor-1.jpg',
            'is_active' => true,
        ]);

        Portfolio::create([
            'title' => 'Jaket Kulit Bordir',
            'description' => 'Jaket kulit premium dengan bordir nama dan logo custom untuk merchandise perusahaan.',
            'category' => 'Merchandise',
            'image_path' => 'portfolios/jaket-kulit-1.jpg',
            'is_active' => true,
        ]);

        Portfolio::create([
            'title' => 'Seragam Sekolah',
            'description' => 'Produksi 500 seragam sekolah dengan bordir nama dan lambang sekolah yang presisi.',
            'category' => 'Seragam Sekolah',
            'image_path' => 'portfolios/seragam-sekolah-1.jpg',
            'is_active' => true,
        ]);

        Portfolio::create([
            'title' => 'Kaos Event Komunitas',
            'description' => 'Kaos sablon untuk event komunitas dengan desain eye-catching dan warna-warna cerah.',
            'category' => 'Kaos Sablon',
            'image_path' => 'portfolios/kaos-event-1.jpg',
            'is_active' => true,
        ]);

        Portfolio::create([
            'title' => 'Tas Promosi Custom',
            'description' => 'Tas tote bag dengan logo bordir untuk kebutuhan promosi brand dengan kualitas premium.',
            'category' => 'Tas & Aksesoris',
            'image_path' => 'portfolios/tas-promosi-1.jpg',
            'is_active' => true,
        ]);

        Portfolio::create([
            'title' => 'Beanie Bordir Logo',
            'description' => 'Beanie dengan bordir logo 3D untuk brand clothing dengan finishing sempurna.',
            'category' => 'Aksesoris',
            'image_path' => 'portfolios/beanie-logo-1.jpg',
            'is_active' => true,
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::create([
            'title' => 'Bordir Custom',
            'description' => 'Layanan bordir dengan desain custom sesuai keinginan Anda. Menggunakan teknologi mesin bordir modern untuk hasil yang sempurna.',
            'icon' => '🧵',
            'is_active' => true,
            'order_number' => 1,
        ]);

        Service::create([
            'title' => 'Konveksi Produksi',
            'description' => 'Produksi pakaian dalam jumlah besar dengan kualitas terjamin. Kami siap mengerjakan pesanan dengan deadline yang ketat.',
            'icon' => '👔',
            'is_active' => true,
            'order_number' => 2,
        ]);

        Service::create([
            'title' => 'Cetak Sablon',
            'description' => 'Cetak sablon berkualitas tinggi dengan berbagai metode. Cocok untuk kebutuhan seragam kantor, sekolah, dan acara khusus.',
            'icon' => '🎨',
            'is_active' => true,
            'order_number' => 3,
        ]);

        Service::create([
            'title' => 'Jahit Tas & Aksesoris',
            'description' => 'Membuat tas, dompet, dan aksesoris lainnya sesuai desain Anda. Material berkualitas dengan finishing yang rapi.',
            'icon' => '👜',
            'is_active' => true,
            'order_number' => 4,
        ]);

        Service::create([
            'title' => 'Perbaikan & Modifikasi',
            'description' => 'Layanan perbaikan pakaian rusak dan modifikasi pakaian sesuai kebutuhan Anda dengan harga terjangkau.',
            'icon' => '🔧',
            'is_active' => true,
            'order_number' => 5,
        ]);

        Service::create([
            'title' => 'Konsultasi Desain',
            'description' => 'Tim desainer profesional kami siap membantu mewujudkan ide dan konsep desain Anda menjadi kenyataan.',
            'icon' => '💡',
            'is_active' => true,
            'order_number' => 6,
        ]);
    }
}

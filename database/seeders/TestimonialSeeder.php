<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Testimonial::create([
            'client_name' => 'Budi Santoso',
            'client_title' => 'Manager PT Maju Jaya',
            'content' => 'Pelayanan sangat profesional dan hasilnya melebihi ekspektasi saya. Bordir dan jahitan sangat rapi dan detail.',
            'rating' => 5,
            'is_active' => true,
        ]);

        Testimonial::create([
            'client_name' => 'Siti Nurhaliza',
            'client_title' => 'Pemilik Toko Fashion',
            'content' => 'Pengerjaan cepat dan tepat waktu. Kualitas jahitan bagus banget. Pasti akan kembali lagi untuk order berikutnya.',
            'rating' => 5,
            'is_active' => true,
        ]);

        Testimonial::create([
            'client_name' => 'Rengga Firma',
            'client_title' => 'Kepala Sekolah',
            'content' => 'Produksi 300 seragam sekolah dikerjakan dengan sangat baik. Koordinasi dengan tim juga lancar dan responsif.',
            'rating' => 5,
            'is_active' => true,
        ]);

        Testimonial::create([
            'client_name' => 'Eka Putri',
            'client_title' => 'Designer Busana',
            'content' => 'Harga kompetitif dengan kualitas yang tidak mengecewakan. Rekomendasi tempat terbaik untuk konveksi dan bordir.',
            'rating' => 4,
            'is_active' => true,
        ]);

        Testimonial::create([
            'client_name' => 'Didi Hermawan',
            'client_title' => 'Direktur Event Organizer',
            'content' => 'Pelayanan customer service yang ramah dan responsif. Proses dari konsultasi hingga produksi jalan lancar.',
            'rating' => 5,
            'is_active' => true,
        ]);
    }
}

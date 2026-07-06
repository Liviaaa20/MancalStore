<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'key' => 'company_name',
            'value' => 'Mancal Store',
        ]);

        Setting::create([
            'key' => 'company_description',
            'value' => 'Usaha bordir dan konveksi terpercaya dengan pengalaman lebih dari 10 tahun melayani kebutuhan Anda.',
        ]);

        Setting::create([
            'key' => 'company_phone',
            'value' => '+62 812-3456-7890',
        ]);

        Setting::create([
            'key' => 'company_email',
            'value' => 'info@mancalstore.com',
        ]);

        Setting::create([
            'key' => 'company_address',
            'value' => 'Jl. Merdeka No. 123, Jakarta Selatan, DKI Jakarta',
        ]);

        Setting::create([
            'key' => 'company_instagram',
            'value' => '@mancalstore',
        ]);

        Setting::create([
            'key' => 'company_facebook',
            'value' => 'Mancal Store Official',
        ]);
    }
}

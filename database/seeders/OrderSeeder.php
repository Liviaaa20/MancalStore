<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [

            // ==================== MEI ====================

            [
                'customer' => 'PKK Kelurahan Kunden',
                'product_type' => 'Polo Bordir',
                'quantity' => 20,
                'size' => 'M-6, L-10, XL-4',
                'color' => 'Merah Marun',
                'material' => 'Lacoste PE',
                'entry_date' => '2026-05-12',
                'deadline' => '2026-05-29',
                'status' => 'selesai',
                'total_price' => 1900000,
                'dp_amount' => 1000000,
                'paid_amount' => 1900000,
                'notes' => 'Logo PKK bordir dada kiri.',
            ],

            [
                'customer' => 'UMKM Kopi Jati Blora',
                'product_type' => 'Apron Bordir',
                'quantity' => 15,
                'size' => 'All Size',
                'color' => 'Coklat',
                'material' => 'Canvas',
                'entry_date' => '2026-05-20',
                'deadline' => '2026-06-08',
                'status' => 'selesai',
                'total_price' => 975000,
                'dp_amount' => 500000,
                'paid_amount' => 975000,
                'notes' => 'Apron untuk barista.',
            ],

            // ==================== JUNI ====================

            [
                'customer' => 'Karang Taruna Tunas Muda Kembang',
                'product_type' => 'Kaos Panitia',
                'quantity' => 50,
                'size' => 'Mix Size',
                'color' => 'Navy',
                'material' => 'Cotton Combed 24s',
                'entry_date' => '2026-06-03',
                'deadline' => '2026-06-20',
                'status' => 'diambil',
                'total_price' => 4500000,
                'dp_amount' => 2000000,
                'paid_amount' => 4500000,
                'notes' => 'Kaos panitia HUT Desa.',
            ],

            [
                'customer' => 'Komunitas Blora Mountainebike Community',
                'product_type' => 'Jersey Printing',
                'quantity' => 28,
                'size' => 'Mix Size',
                'color' => 'Custom',
                'material' => 'Dryfit',
                'entry_date' => '2026-06-11',
                'deadline' => '2026-06-30',
                'status' => 'selesai',
                'total_price' => 3640000,
                'dp_amount' => 1500000,
                'paid_amount' => 3640000,
                'notes' => 'Full printing.',
            ],

            [
                'customer' => 'SMK Negeri 1 Blora',
                'product_type' => 'Rompi Panitia MPLS',
                'quantity' => 40,
                'size' => 'Mix Size',
                'color' => 'Hijau Army',
                'material' => 'Canvas',
                'entry_date' => '2026-06-18',
                'deadline' => '2026-07-08',
                'status' => 'diambil',
                'total_price' => 5200000,
                'dp_amount' => 3000000,
                'paid_amount' => 5200000,
                'notes' => 'Bordir logo sekolah.',
            ],

            // ==================== JULI ====================

            [
                'customer' => 'Kamiri SMANSA',
                'product_type' => 'Kaos OSIS',
                'quantity' => 32,
                'size' => 'Mix Size',
                'color' => 'Hitam',
                'material' => 'Cotton Combed',
                'entry_date' => '2026-07-06',
                'deadline' => '2026-07-24',
                'status' => 'selesai',
                'total_price' => 2880000,
                'dp_amount' => 1500000,
                'paid_amount' => 2880000,
                'notes' => 'Kaos OSIS.',
            ],

            [
                'customer' => 'CV Sumber Rejeki Kunden',
                'product_type' => 'Seragam Kerja',
                'quantity' => 25,
                'size' => 'Mix Size',
                'color' => 'Abu-Abu',
                'material' => 'American Drill',
                'entry_date' => '2026-07-13',
                'deadline' => '2026-08-03',
                'status' => 'finishing',
                'total_price' => 5250000,
                'dp_amount' => 3000000,
                'paid_amount' => 3000000,
                'notes' => 'Bordir logo dan nama.',
            ],

            [
                'customer' => 'SDN 2 Tempelan',
                'product_type' => 'Topi Bordir',
                'quantity' => 60,
                'size' => 'All Size',
                'color' => 'Merah',
                'material' => 'Drill',
                'entry_date' => '2026-07-21',
                'deadline' => '2026-08-08',
                'status' => 'produksi',
                'total_price' => 2100000,
                'dp_amount' => 1000000,
                'paid_amount' => 1000000,
                'notes' => 'Topi study tour.',
            ],

            // ==================== AGUSTUS ====================

            [
                'customer' => 'SMP Negeri 1 Blora',
                'product_type' => 'Kaos HUT RI',
                'quantity' => 75,
                'size' => 'Mix Size',
                'color' => 'Merah',
                'material' => 'Cotton Combed',
                'entry_date' => '2026-08-02',
                'deadline' => '2026-08-22',
                'status' => 'bordir',
                'total_price' => 6375000,
                'dp_amount' => 3000000,
                'paid_amount' => 3000000,
                'notes' => 'Kaos HUT RI.',
            ],

            [
                'customer' => 'BPD Desa Jepon',
                'product_type' => 'Kemeja PDH',
                'quantity' => 22,
                'size' => 'Mix Size',
                'color' => 'Khaki',
                'material' => 'American Drill',
                'entry_date' => '2026-08-09',
                'deadline' => '2026-08-28',
                'status' => 'desain',
                'total_price' => 4180000,
                'dp_amount' => 2000000,
                'paid_amount' => 2000000,
                'notes' => 'PDH perangkat desa.',
            ],

            [
                'customer' => 'BEM STAI Khozinatul Ulum',
                'product_type' => 'Jaket Himpunan',
                'quantity' => 45,
                'size' => 'Mix Size',
                'color' => 'Hitam',
                'material' => 'Fleece',
                'entry_date' => '2026-08-16',
                'deadline' => '2026-09-05',
                'status' => 'menunggu',
                'total_price' => 8100000,
                'dp_amount' => 4000000,
                'paid_amount' => 4000000,
                'notes' => 'Bordir emblem.',
            ],

            [
                'customer' => 'Sanggar Seni Tirta Budaya',
                'product_type' => 'Kaos Event',
                'quantity' => 55,
                'size' => 'Mix Size',
                'color' => 'Putih',
                'material' => 'Cotton Combed',
                'entry_date' => '2026-08-24',
                'deadline' => '2026-09-12',
                'status' => 'menunggu',
                'total_price' => 4675000,
                'dp_amount' => 2500000,
                'paid_amount' => 2500000,
                'notes' => 'Festival budaya.',
            ],

        ];

        $no = 1;

        foreach ($orders as $data) {

            $customer = Customer::where('name', $data['customer'])->first();

            if (!$customer) {
                continue;
            }

            Order::create([
                'kode_order' => 'MNC-2026-' . str_pad($no++, 4, '3', STR_PAD_LEFT),
                'customer_id' => $customer->id,
                'product_type' => $data['product_type'],
                'quantity' => $data['quantity'],
                'size' => $data['size'],
                'color' => $data['color'],
                'material' => $data['material'],
                'entry_date' => $data['entry_date'],
                'deadline' => $data['deadline'],
                'status' => $data['status'],
                'total_price' => $data['total_price'],
                'dp_amount' => $data['dp_amount'],
                'paid_amount' => $data['paid_amount'],
                'notes' => $data['notes'],
            ]);
        }
    }
}
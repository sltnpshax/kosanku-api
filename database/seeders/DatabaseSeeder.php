<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kamarA1 = Kamar::create([
            'nomor_kamar' => 'A01',
            'tipe' => 'vip',
            'harga_bulanan' => 1200000,
            'status' => 'terisi',
            'fasilitas' => 'AC, Kamar Mandi Dalam, Kasur Springbed, WiFi',
        ]);

        Kamar::create([
            'nomor_kamar' => 'A02',
            'tipe' => 'reguler',
            'harga_bulanan' => 750000,
            'status' => 'tersedia',
            'fasilitas' => 'Kipas Angin, Kasur Busa, WiFi',
        ]);

        Kamar::create([
            'nomor_kamar' => 'B01',
            'tipe' => 'eksklusif',
            'harga_bulanan' => 1750000,
            'status' => 'perbaikan',
            'fasilitas' => 'AC, Water Heater, Smart TV, Kulkas Mini',
        ]);

        Penghuni::create([
            'kamar_id' => $kamarA1->id,
            'nama_lengkap' => 'Rizky Pratama',
            'no_hp' => '081234567890',
            'nik' => '3507011205040001',
            'tanggal_masuk' => '2026-11-01',
        ]);
    }
}

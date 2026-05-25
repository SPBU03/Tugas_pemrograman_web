<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mobil;
use Carbon\Carbon;

class MobilSeeder extends Seeder
{
    public function run(): void
    {
        $mobils = [
            [
                'nama_mobil' => 'Avanza Veloz',
                'merek' => 'Toyota',
                'tipe' => 'MPV',
                'plat_nomor' => 'DN 1234 AB',
                'warna' => 'Putih',
                'tahun' => 2022,
                'kapasitas' => 7,
                'bahan_bakar' => 'Bensin',
                'transmisi' => 'Automatic',
                'harga_per_hari' => 400000,
                'status' => 'Tersedia',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nama_mobil' => 'Pajero Sport',
                'merek' => 'Mitsubishi',
                'tipe' => 'SUV',
                'plat_nomor' => 'DN 9876 XY',
                'warna' => 'Hitam',
                'tahun' => 2023,
                'kapasitas' => 7,
                'bahan_bakar' => 'Diesel',
                'transmisi' => 'Automatic',
                'harga_per_hari' => 800000,
                'status' => 'Tersedia',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nama_mobil' => 'Brio RS',
                'merek' => 'Honda',
                'tipe' => 'City Car',
                'plat_nomor' => 'DN 4567 CD',
                'warna' => 'Kuning',
                'tahun' => 2021,
                'kapasitas' => 5,
                'bahan_bakar' => 'Bensin',
                'transmisi' => 'Manual',
                'harga_per_hari' => 300000,
                'status' => 'Tersedia',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        Mobil::insert($mobils);
    }
}
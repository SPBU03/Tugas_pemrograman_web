<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Data Riwayat Service / Log Bengkel Resmi
        DB::table('services')->insert([
            [
                'mobil_id' => 1, // Pastikan id mobil ini ada di tabel mobils Anda
                'nama_bengkel' => 'Toyota Auto2000 Palembang',
                'lokasi_bengkel' => 'Jl. Kolonel H. Burlian',
                'jenis_perawatan' => 'Ganti Oli Berkala & Kampas Rem',
                'tanggal_service' => Carbon::create(2026, 5, 12),
                'jam_operasional' => '08:00 - 17:00 WIB',
                'status_bengkel' => 'Buka',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'mobil_id' => 2,
                'nama_bengkel' => 'Honda Maju Motor',
                'lokasi_bengkel' => 'Jl. Soekarno Hatta',
                'jenis_perawatan' => 'Service AC & Tune Up Ringan',
                'tanggal_service' => Carbon::create(2026, 5, 8),
                'jam_operasional' => '08:00 - 16:30 WIB',
                'status_bengkel' => 'Buka',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        // 2. Seed Data Pusat Notifikasi Log Sistem Admin
        DB::table('notifikasis')->insert([
            [
                'code_badge' => 'CS06',
                'kategori' => 'pengguna',
                'judul' => 'Pengguna Baru',
                'deskripsi' => 'Pengguna baru dari Makassar telah berhasil mendaftar: MKSR-CUS-25-1006',
                'created_at' => Carbon::create(2026, 5, 1),
                'updated_at' => Carbon::now(),
            ],
            [
                'code_badge' => 'SM',
                'kategori' => 'sistem',
                'judul' => 'Lonjakan Permintaan',
                'deskripsi' => 'Sistem mendeteksi lonjakan permintaan transportasi di wilayah Panakkukang Makassar',
                'created_at' => Carbon::create(2026, 5, 2),
                'updated_at' => Carbon::now(),
            ],
            [
                'code_badge' => 'DR2',
                'kategori' => 'driver',
                'judul' => 'Perubahan Jadwal Driver',
                'deskripsi' => 'Driver Andi T. mengajukan perubahan jadwal operasional untuk tanggal 7 November',
                'created_at' => Carbon::create(2026, 5, 3),
                'updated_at' => Carbon::now(),
            ],
            [
                'code_badge' => 'PS',
                'kategori' => 'pusat',
                'judul' => 'Pembaruan Tarif Pusat',
                'deskripsi' => 'Pusat mengirimkan pembaruan tarif dasar untuk armada mobil Avanza di Makassar',
                'created_at' => Carbon::create(2026, 5, 4),
                'updated_at' => Carbon::now(),
            ],
            [
                'code_badge' => 'KM',
                'kategori' => 'keamanan',
                'judul' => 'Ancaman Keamanan Login',
                'deskripsi' => 'Upaya login mencurigakan terdeteksi pada akun admin Makassar',
                'created_at' => Carbon::create(2026, 5, 7),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
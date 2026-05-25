<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat Akun Admin Utama
        User::create([
            'nama' => 'Administrator GoRent',
            'username' => 'ADMIN',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'), 
            'role' => 'admin',
        ]);

        // 2. TENTU SAJA! Kita tambahkan Akun Pengguna / Customer Uji Coba di sini
        User::create([
            'nama' => 'Narsyah Fitri',
            'username' => 'narsyah',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password123'), // Password disamakan biar gampang diingat
            'role' => 'pengguna', // Menyesuaikan dengan role customer biasa di aplikasi kamu
        ]);

        // 3. Memanggil seeder tambahan lainnya jika ada
        if (class_exists(MobilSeeder::class)) {
            $this->call(MobilSeeder::class);
        }
        
        if (class_exists(AdminDashboardSeeder::class)) {
            $this->call(AdminDashboardSeeder::class);
        }
    }
}
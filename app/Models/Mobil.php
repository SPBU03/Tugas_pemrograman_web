<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    // Nama tabel di database (opsional, tapi bagus untuk memastikan kesesuaian)
    protected $table = 'mobils';

    // Mass assignment: Daftarkan semua kolom agar bisa diisi oleh Seeder
    protected $fillable = [
        'nama_mobil',
        'merek',
        'tipe',
        'plat_nomor',
        'warna',
        'tahun',
        'kapasitas',
        'bahan_bakar',
        'transmisi',
        'harga_per_hari',
        'status',
    ];
}
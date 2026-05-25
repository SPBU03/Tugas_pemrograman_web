<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemesanan extends Model
{
    // Mengarahkan model ini ke tabel pemesanans di database SQLite kamu
    protected $table = 'pemesanans';

    // Mass assignment: Daftarkan semua kolom database agar bisa menyimpan data pesanan
    protected $fillable = [
        'user_id',
        'mobil_id',
        'tanggal_pengambilan',
        'tanggal_pengembalian',
        'jam_pengambilan',
        'jam_pengembalian',
        'lokasi_pengambilan',
        'total_harga',
        'status_pemesanan',
    ];

    /**
     * Hubungan Relasi: 1 data pemesanan itu milik 1 mobil
     */
    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class, 'mobil_id');
    }

    /**
     * Hubungan Relasi: 1 data pemesanan itu milik 1 user/pelanggan
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
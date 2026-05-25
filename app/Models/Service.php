<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';

    protected $fillable = [
        'mobil_id',
        'nama_bengkel',
        'lokasi_bengkel',
        'jenis_perawatan',
        'tanggal_service',
        'jam_operasional',
        'status_bengkel',
    ];
}
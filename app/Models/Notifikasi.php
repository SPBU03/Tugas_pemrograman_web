<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasis';

    protected $fillable = [
        'code_badge',
        'kategori',
        'judul',
        'deskripsi',
    ];
}
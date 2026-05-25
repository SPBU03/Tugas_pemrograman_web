<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasans';

    protected $fillable = [
        'user_id',
        'mobil_id',
        'bintang',
        'komentar',
    ];
}
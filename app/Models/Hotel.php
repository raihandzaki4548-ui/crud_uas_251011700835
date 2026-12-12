<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = [
        'gambar',
        'tipe_kamar',
        'harga_per_malam',
        'fasilitas',
        'status',
        'kapasitas_orang',
    ];
}

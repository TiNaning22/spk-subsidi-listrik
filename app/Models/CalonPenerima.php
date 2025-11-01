<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalonPenerima extends Model
{
    protected $fillable = [
        'nama_kepala_keluarga',
        'no_kk',
        'id_pelanggan_pln',
        'alamat',
        'status',
    ];
}

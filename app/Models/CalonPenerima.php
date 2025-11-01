<?php

namespace App\Models;

use App\Models\User;
use App\Models\HasilPerhitungan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalonPenerima extends Model
{

    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_kepala_keluarga',
        'no_kk',
        'id_pelanggan_pln',
        'alamat',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke hasil perhitungan
     */
    public function hasilPerhitungan()
    {
        return $this->hasOne(HasilPerhitungan::class, 'calon_penerima_id');
    }
}

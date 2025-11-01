<?php

namespace App\Models;

use App\Models\User;
use App\Models\HasilPerhitungan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class CalonPenerima extends Model
{

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'nama_kepala_keluarga',
        'no_kk',
        'id_pelanggan_pln',
        'alamat',
        'rw',
        'rt',
        'kelurahan',
        'kecamatan',
        'no_hp',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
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

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'calon_penerima_id');
    }
}

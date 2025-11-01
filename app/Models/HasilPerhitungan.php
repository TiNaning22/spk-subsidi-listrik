<?php

namespace App\Models;

use App\Models\CalonPenerima;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilPerhitungan extends Model
{

    use HasFactory;

     protected $fillable = [
        'calon_penerima_id',
        'skor_akhir_smart',
        'peringkat',
        'status_rekomendasi',
    ];

    public function calonPenerima()
    {
        return $this->belongsTo(CalonPenerima::class, 'calon_penerima_id');
    }
}

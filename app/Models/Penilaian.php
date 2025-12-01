<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $fillable = [
        'periode_id',
        'calon_penerima_id',
        'sub_kriteria_id',    
        'parameter_nilai_id',    
        'user_id',
        'nilai_normalisasi',   
        'keterangan',
        'tanggal_penilaian',
    ];

    protected $casts = [
        'nilai_normalisasi' => 'decimal:4',
        'tanggal_penilaian' => 'datetime',
    ];

    // protected static function boot()
    // {
    //     parent::boot();

    //     static::creating(function ($penilaian) {
    //         if (empty($penilaian->tanggal_penilaian)) {
    //             $penilaian->tanggal_penilaian = now();
    //         }

    //         // Auto-fill nilai normalisasi dari parameter nilai
    //         if (empty($penilaian->nilai_normalisasi)) {
    //             $parameterNilai = ParameterNilai::find($penilaian->parameter_nilai_id);
    //             if ($parameterNilai && $parameterNilai->nilai_utility) {
    //                 $penilaian->nilai_normalisasi = $parameterNilai->nilai_utility;
    //             }
    //         }
    //     });
    // }

    public function calonPenerima()
    {
        return $this->belongsTo(CalonPenerima::class, 'calon_penerima_id');
    }


    public function parameterNilai()
    {
        return $this->belongsTo(ParameterNilai::class, 'parameter_nilai_id');
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function subKriteria()
    {
        return $this->belongsTo(SubKriteria::class);
    }
}

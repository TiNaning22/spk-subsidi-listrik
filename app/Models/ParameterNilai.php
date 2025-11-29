<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParameterNilai extends Model
{
    protected $fillable = [
        'periode_id',
        'sub_kriteria_id',
        'deskripsi',
        'nilai_mentah',
        'urutan',
    ];

    protected $casts = [
        'bobot_global' => 'decimal:4',
        'urutan' => 'integer'
    ];

    public function subKriteria()
    {
        return $this->belongsTo(SubKriteria::class, 'sub_kriteria_id');
    }

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'parameter_nilai_id');
    }
}

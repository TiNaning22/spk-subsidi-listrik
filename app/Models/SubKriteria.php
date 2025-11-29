<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubKriteria extends Model
{
   
    protected $fillable = [
        'periode_id',
        'kriteria_utama_id',
        'kode_sub_kriteria',
        'nama_sub_kriteria',
        'bobot_lokal',
        'tipe',
        'is_active',
    ];

    protected $casts = [
        'bobot_lokal' => 'decimal:4',
        'is_active' => 'boolean',
    ];

    public function kriteriaUtama()
    {
        return $this->belongsTo(KriteriaUtama::class, 'kriteria_utama_id');
    }

    public function parameterNilais()
    {
        return $this->hasMany(ParameterNilai::class, 'sub_kriteria_id')
                    ->orderBy('urutan');
    }

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'sub_kriteria_id');
    }
}

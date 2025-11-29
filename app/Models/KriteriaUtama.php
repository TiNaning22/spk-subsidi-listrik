<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KriteriaUtama extends Model
{
    protected $fillable = [
        'periode_id',
        'kode_kriteria',
        'nama_kriteria',
        'bobot_global',
        'tipe',
        'is_active',
    ];

    protected $casts = [
        'bobot_global' => 'decimal:4',
        'is_active' => 'boolean',
    ];

    public function subKriterias()
    {
        return $this->hasMany(SubKriteria::class, 'kriteria_utama_id');
    }
}

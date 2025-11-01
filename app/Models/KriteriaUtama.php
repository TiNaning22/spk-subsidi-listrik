<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KriteriaUtama extends Model
{
    protected $fillable = [
        'nama_kriteria',
        'bobot_global',
    ];

    /**
     * Relasi ke subkriteria (jika nanti ada)
     */
    public function subKriterias()
    {
        return $this->hasMany(SubKriteria::class, 'kriteria_utama_id');
    }
}

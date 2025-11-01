<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubKriteria extends Model
{
   
    protected $fillable = [
        'kriteria_utama_id',
        'nama_parameter',
        'bobot_lokal',
    ];

    /**
     * Relasi ke kriteria utama
     */
    public function kriteriaUtama()
    {
        return $this->belongsTo(KriteriaUtama::class, 'kriteria_utama_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParameterNilai extends Model
{
    protected $fillable = [
        'sub_kriteria_id',
        'deskripsi',
        'nilai_mentah',
    ];

    public function subKriteria()
    {
        return $this->belongsTo(SubKriteria::class, 'sub_kriteria_id');
    }
}

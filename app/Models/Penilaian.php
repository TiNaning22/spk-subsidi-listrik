<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $fillable = [
        'calon_penerima_id',
        'parameter_nilai_id',
        'user_id',
    ];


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
}

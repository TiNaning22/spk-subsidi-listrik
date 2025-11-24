<?php
// app/Models/Periode.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    protected $fillable = [
        'nama_periode',
        'kode_periode',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi',
        'is_active',
        'status'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function kriteriaUtamas()
    {
        return $this->hasMany(KriteriaUtama::class);
    }

    public function calonPenerimas()
    {
        return $this->hasMany(CalonPenerima::class);
    }

    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }
}
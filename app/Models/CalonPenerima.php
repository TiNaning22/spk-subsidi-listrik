<?php

namespace App\Models;

use App\Models\User;
use App\Models\Periode;
use App\Models\Penilaian;
use App\Models\HasilPerhitungan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CalonPenerima extends Model
{

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'periode_id',
        'user_id',
        'nama_kepala_keluarga',
        'no_kk',
        'id_pelanggan_pln',
        'alamat',
        'rw',
        'rt',
        'kelurahan',
        'kecamatan',
        'no_hp',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function surveyor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function periode() {
        return $this->belongsTo(Periode::class);
    }

    /**
     * Relasi ke hasil perhitungan
     */
    public function hasilPerhitungan()
    {
        return $this->hasOne(HasilPerhitungan::class, 'calon_penerima_id');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'calon_penerima_id');
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeDinilai($query)
    {
        return $query->where('status', 'dinilai');
    }

    public function scopeFinal($query)
    {
        return $query->where('status', 'final');
    }

    public function getAlamatLengkapAttribute()
    {
        $alamat = $this->alamat;
        
        if ($this->rt) {
            $alamat .= ", RT {$this->rt}";
        }
        
        if ($this->rw) {
            $alamat .= "/RW {$this->rw}";
        }
        
        if ($this->kelurahan) {
            $alamat .= ", Kel. {$this->kelurahan}";
        }
        
        if ($this->kecamatan) {
            $alamat .= ", Kec. {$this->kecamatan}";
        }
        
        return $alamat;
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'dinilai' => '<span class="badge bg-info">Dinilai</span>',
            'final' => '<span class="badge bg-success">Final</span>',
            default => '<span class="badge bg-secondary">Unknown</span>',
        };
    }
}

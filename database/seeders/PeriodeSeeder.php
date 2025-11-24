<?php

namespace Database\Seeders;

use App\Models\Periode;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PeriodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Periode::create([
            'nama_periode' => 'Periode 2025-1',
            'kode_periode' => '2025-1',
            'tanggal_mulai' => '2025-01-01',
            'tanggal_selesai' => '2026-001-01',
            'is_active' => true,
            'status' => 'aktif'
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\SubKriteria;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SubKriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //SubKriteria Pertama
        SubKriteria::create([
            'kriteria_utama_id' => '1',
            'kode_sub_kriteria' => 'SK-001',
            'nama_sub_kriteria' => 'Luas Lantai Bangunan per Kapita',
            'bobot_lokal'       => '0.16',
            'tipe'              => 'cost',
        ]);
        SubKriteria::create([
            'kriteria_utama_id' => '1',
            'kode_sub_kriteria' => 'SK-002',
            'nama_sub_kriteria' => 'Sumber Air Utama/Minum',
            'bobot_lokal'       => '0.10',
            'tipe'              => 'cost',
        ]);
        SubKriteria::create([
            'kriteria_utama_id' => '1',
            'kode_sub_kriteria' => 'SK-003',
            'nama_sub_kriteria' => 'Fasilitas Buang Air Besar',
            'bobot_lokal'       => '0.06',
            'tipe'              => 'cost',
        ]);
        SubKriteria::create([
            'kriteria_utama_id' => '1',
            'kode_sub_kriteria' => 'SK-004',
            'nama_sub_kriteria' => 'Kualitas Dinding Utama',
            'bobot_lokal'       => '0.03',
            'tipe'              => 'cost',
        ]);


        //subKriteria Kedua
        SubKriteria::create([
            'kriteria_utama_id' => '2',
            'kode_sub_kriteria' => 'SK-005',
            'nama_sub_kriteria' => 'Pendapatan per Kapita per Bulan',
            'bobot_lokal'       => '0.20',
            'tipe'              => 'cost',
        ]);
        SubKriteria::create([
            'kriteria_utama_id' => '2',
            'kode_sub_kriteria' => 'SK-006',
            'nama_sub_kriteria' => 'Aset Produktif & Simpanan',
            'bobot_lokal'       => '0.14',
            'tipe'              => 'cost',
        ]);
        SubKriteria::create([
            'kriteria_utama_id' => '2',
            'kode_sub_kriteria' => 'SK-007',
            'nama_sub_kriteria' => 'Pekerjaan Kepala Rumah Tangga',
            'bobot_lokal'       => '0.06',
            'tipe'              => 'cost',
        ]);


        //subKriteria Ketiga
        SubKriteria::create([
            'kriteria_utama_id' => '3',
            'kode_sub_kriteria' => 'SK-008',
            'nama_sub_kriteria' => 'Konsumsi Listrik Rata - Rata (3 Bulan)',
            'bobot_lokal'       => '0.12',
            'tipe'              => 'cost',
        ]);SubKriteria::create([
            'kriteria_utama_id' => '3',
            'kode_sub_kriteria' => 'SK-009',
            'nama_sub_kriteria' => 'Beban Tanggungan Keluarga',
            'bobot_lokal'       => '0.08',
            'tipe'              => 'benefit',
        ]);SubKriteria::create([
            'kriteria_utama_id' => '3',
            'kode_sub_kriteria' => 'SK-010',
            'nama_sub_kriteria' => 'Keberadaan Kelompok Rentan',
            'bobot_lokal'       => '0.05',
            'tipe'              => 'benefit',
        ]);
    }
}

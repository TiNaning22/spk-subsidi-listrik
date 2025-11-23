<?php

namespace Database\Seeders;

use App\Models\ParameterNilai;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ParameterNilaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        //subKriteria 1
        ParameterNilai::create([
            'sub_kriteria_id' => 1,
            'deskripsi'       => '< 8 m² per orang',
            'nilai_mentah'   => 5,
            'urutan'         => 1,
        ]);
        ParameterNilai::create([
            'sub_kriteria_id' => 1,
            'deskripsi'       => '8 m² - 10 m² ',
            'nilai_mentah'   => 4,
            'urutan'         => 2,
        ]);
        ParameterNilai::create([
            'sub_kriteria_id' => 1,
            'deskripsi'       => '11 m² - 14 m²',
            'nilai_mentah'   => 3,
            'urutan'         => 3,
        ]);
        ParameterNilai::create([
            'sub_kriteria_id' => 1,
            'deskripsi'       => '15 m² - 20 m²',
            'nilai_mentah'   => 2,
            'urutan'         => 4,
        ]);
        ParameterNilai::create([
            'sub_kriteria_id' => 1,
            'deskripsi'       => '> 20 m²',
            'nilai_mentah'   => 1,
            'urutan'         => 5,
        ]);

        //subKriteria 2
        ParameterNilai::create([
            'sub_kriteria_id' => 2,
            'deskripsi'       => '> 20 m²',
            'nilai_mentah'   => 1,
            'urutan'         => 5,
        ]);ParameterNilai::create([
            'sub_kriteria_id' => 2,
            'deskripsi'       => '> 20 m²',
            'nilai_mentah'   => 1,
            'urutan'         => 5,
        ]);ParameterNilai::create([
            'sub_kriteria_id' => 2,
            'deskripsi'       => '> 20 m²',
            'nilai_mentah'   => 1,
            'urutan'         => 5,
        ]);ParameterNilai::create([
            'sub_kriteria_id' => 2,
            'deskripsi'       => '> 20 m²',
            'nilai_mentah'   => 1,
            'urutan'         => 5,
        ]);ParameterNilai::create([
            'sub_kriteria_id' => 2,
            'deskripsi'       => '> 20 m²',
            'nilai_mentah'   => 2,
            'urutan'         => 5,
        ]);
    }
}

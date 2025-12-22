<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\Periode;
use App\Models\KriteriaUtama;
use App\Models\SubKriteria;
use App\Models\ParameterNilai;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        // Reset data agar bersih saat di-seed ulang
        Schema::disableForeignKeyConstraints();
        ParameterNilai::truncate();
        SubKriteria::truncate();
        KriteriaUtama::truncate();
        Schema::enableForeignKeyConstraints();

        // Ambil atau buat periode aktif
        $periode = Periode::firstOrCreate(
            ['kode_periode' => 'PR' . date('Y') . 'S1'],
            [
                'nama_periode' => 'Periode ' . date('Y') . ' Semester 1',
                'tanggal_mulai' => date('Y') . '-01-01',
                'tanggal_selesai' => date('Y') . '-06-30',
                'is_active' => true,
                'status' => 'aktif',
            ]
        );

        // ==========================================================
        // 1. Kriteria Utama: Kondisi Perumahan & Sanitasi (Bobot: 35%)
        //    Tipe Group: Cost (Semakin buruk kondisi = Semakin prioritas)
        // ==========================================================
        $k1 = KriteriaUtama::create([
            'periode_id'    => $periode->id,
            'kode_kriteria' => 'KU-01',
            'nama_kriteria' => 'Kondisi Perumahan & Sanitasi',
            'bobot_global'  => 0.35,
            'is_active'     => true,
        ]);

        // 1.1 Luas Lantai (Bobot: 0.16) - Tipe: Cost
        $this->createSubAndParams($periode->id, $k1->id, 'SK1-1', 'Luas Lantai Bangunan per Kapita', 0.16, 'cost', [
            ['< 8 m²', 5],
            ['8 - 12 m²', 4],
            ['13 - 16 m²', 3],
            ['17 - 20 m²', 2],
            ['> 20 m²', 1],
        ]);

        // 1.2 Sumber Air (Bobot: 0.10) - Tipe: Cost
        $this->createSubAndParams($periode->id, $k1->id, 'SK1-2', 'Sumber Air Utama/Minum', 0.10, 'cost', [
            ['Sungai / Air Hujan / Sumur Tak Terlindung', 4],
            ['Sumur Terlindung / Mata Air', 3],
            ['Pompa / Ledeng Eceran', 2],
            ['Ledeng Meteran / PDAM', 1],
        ]);

        // 1.3 Fasilitas BAB (Bobot: 0.06) - Tipe: Cost
        $this->createSubAndParams($periode->id, $k1->id, 'SK1-3', 'Fasilitas Buang Air Besar', 0.06, 'cost', [
            ['Tidak Ada / Kebun / Sungai', 4],
            ['WC Umum', 3],
            ['Leher Angsa (Tanpa Septic)', 2],
            ['Jamban Pribadi (Septic Tank)', 1],
        ]);

        // 1.4 Dinding (Bobot: 0.03) - Tipe: Cost
        // *Revisi: Skor maksimal di sheet adalah 4*
        $this->createSubAndParams($periode->id, $k1->id, 'SK1-4', 'Kualitas Dinding Utama', 0.03, 'cost', [
            ['Bambu / Anyaman Kawat', 4],
            ['Kayu / Papan', 3],
            ['Setengah Tembok / Tembok Kualitas Rendah', 2],
            ['Tembok Berplester / Bata Ekspos', 1],
        ]);


        // ==========================================================
        // 2. Kriteria Utama: Profil Sosio-Ekonomi & Aset (Bobot: 40%)
        //    Tipe Group: Cost
        // ==========================================================
        $k2 = KriteriaUtama::create([
            'periode_id'    => $periode->id,
            'kode_kriteria' => 'KU-02',
            'nama_kriteria' => 'Profil Sosio-Ekonomi & Aset',
            'bobot_global'  => 0.40,
            'is_active'     => true,
        ]);

        // 2.1 Pendapatan (Bobot: 0.20) - Tipe: Cost
        $this->createSubAndParams($periode->id, $k2->id, 'SK2-1', 'Pendapatan per Kapita per Bulan', 0.20, 'cost', [
            ['≤ Rp 609.160', 5],
            ['Rp 609.161 - Rp 1.000.000', 4],
            ['Rp 1.000.001 - Rp 1.500.000', 3],
            ['Rp 1.500.001 - Rp 2.461.081', 2],
            ['> Rp 2.461.081', 1],
        ]);

        // 2.2 Aset (Bobot: 0.14) - Tipe: Cost
        // *Revisi: Skor maksimal di sheet adalah 4*
        $this->createSubAndParams($periode->id, $k2->id, 'SK2-2', 'Aset Produktif & Simpanan', 0.14, 'cost', [
            ['Tidak memiliki aset/tabungan', 4],
            ['Hanya memiliki ternak kecil (unggas)', 3],
            ['Memiliki ternak besar / lahan kecil / motor lama', 2],
            ['Memiliki lahan luas / mobil / tabungan besar', 1],
        ]);

        // 2.3 Pekerjaan (Bobot: 0.06) - Tipe: Cost
        $this->createSubAndParams($periode->id, $k2->id, 'SK2-3', 'Pekerjaan Kepala Rumah Tangga', 0.06, 'cost', [
            ['Tidak Bekerja / Lansia / Disabilitas', 5],
            ['Buruh Tani / Nelayan / Serabutan', 4],
            ['Wiraswasta Kecil / Pedagang Keliling', 3],
            ['Pegawai Swasta / Karyawan Toko', 2],
            ['PNS / TNI / POLRI / Pejabat', 1],
        ]);


        // ==========================================================
        // 3. Kriteria Utama: Pola Konsumsi Energi & Demografi (Bobot: 25%)
        // ==========================================================
        $k3 = KriteriaUtama::create([
            'periode_id'    => $periode->id,
            'kode_kriteria' => 'KU-03',
            'nama_kriteria' => 'Pola Konsumsi Energi & Demografi',
            'bobot_global'  => 0.25,
            'is_active'     => true,
        ]);

        // 3.1 Listrik (Bobot: 0.12) - Tipe: Cost
        $this->createSubAndParams($periode->id, $k3->id, 'SK3-1', 'Konsumsi Listrik Rata-rata', 0.12, 'cost', [
            ['Sangat Rendah (< 278 VA/kWh eq)', 5],
            ['Rendah (450 VA)', 4],
            ['Sedang (900 VA Subsidi)', 3],
            ['Cukup Tinggi (900 VA Non-Sub)', 2],
            ['Tinggi (> 1300 VA)', 1],
        ]);

        // 3.2 Tanggungan (Bobot: 0.08) - Tipe: Benefit (Semakin banyak tanggungan = Semakin prioritas)
        $this->createSubAndParams($periode->id, $k3->id, 'SK3-2', 'Beban Tanggungan Keluarga', 0.08, 'benefit', [
            ['> 5 Orang', 5],
            ['4 - 5 Orang', 4],
            ['3 Orang', 3],
            ['2 Orang', 2],
            ['1 Orang (Sendiri)', 1],
        ]);

        // 3.3 Kelompok Rentan (Bobot: 0.05) - Tipe: Benefit
        $this->createSubAndParams($periode->id, $k3->id, 'SK3-3', 'Keberadaan Kelompok Rentan', 0.05, 'benefit', [
            ['Ada Lansia, Disabilitas, & Ibu Hamil/Balita (Kompleks)', 5],
            ['Ada Disabilitas / Sakit Kronis', 4],
            ['Ada Ibu Hamil / Balita', 3],
            ['Ada Lansia', 2],
            ['Tidak Ada Kelompok Rentan', 1],
        ]);
    }

    /**
     * Helper function untuk membuat Sub Kriteria dan Parameter Nilainya.
     * Ditambahkan parameter $tipe (cost/benefit).
     */
    private function createSubAndParams($periodeId, $kriteriaId, $kode, $nama, $bobot, $tipe, $params)
    {
        // 1. Create Sub Kriteria
        $sub = SubKriteria::create([
            'periode_id'        => $periodeId,
            'kriteria_utama_id' => $kriteriaId,
            'kode_sub_kriteria' => $kode,
            'nama_sub_kriteria' => $nama,
            'bobot_lokal'       => $bobot,
            'tipe'              => $tipe, // Menggunakan tipe dinamis dari parameter
            'is_active'         => true,
        ]);

        // 2. Loop untuk Create Parameter Nilai
        $urutan = 1;
        foreach ($params as $data) {
            ParameterNilai::create([
                'periode_id'      => $periodeId,
                'sub_kriteria_id' => $sub->id,
                'deskripsi'       => $data[0],
                'nilai_mentah'    => $data[1],
                'urutan'          => $urutan++, 
            ]);
        }
    }
}
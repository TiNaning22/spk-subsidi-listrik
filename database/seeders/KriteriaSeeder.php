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
            // ['tahun' => date('Y'), 'semester' => 1],
            [
                'nama_periode' => 'Periode ' . date('Y') . ' Semester 1',
                'kode_periode' => 'PR' . date('Y') . 'S1',
                'tanggal_mulai' => '2024-01-01',
                'tanggal_selesai' => '2024-06-30',
                'is_active' => true,
                'status' => 'aktif',
                // 'keterangan' => 'Periode default untuk seeder'
            ]
        );

        // 1. Kriteria Utama: Kondisi Perumahan & Sanitasi
        $k1 = KriteriaUtama::create([
            'periode_id'    => $periode->id,
            'kode_kriteria' => 'KU-01',
            'nama_kriteria' => 'Kondisi Perumahan & Sanitasi',
            'bobot_global'  => 0.35,
            'is_active'     => true,
        ]);

        // --- Sub Kriteria K1 ---
        
        // 1.1 Luas Lantai
        $this->createSubAndParams($periode->id, $k1->id, 'SK1-1', 'Luas Lantai Bangunan per Kapita', 0.16, [
            ['< 8 m²', 5],
            ['8 - 12 m²', 4],
            ['13 - 16 m²', 3],
            ['17 - 20 m²', 2],
            ['> 20 m²', 1],
        ]);

        // 1.2 Sumber Air
        $this->createSubAndParams($periode->id, $k1->id, 'SK1-2', 'Sumber Air Utama/Minum', 0.10, [
            ['Sungai / Air Hujan', 5],
            ['Mata Air Tak Terlindung', 4],
            ['Sumur Tak Terlindung', 3],
            ['Sumur Terlindung', 2],
            ['Ledeng Meteran / PDAM', 1],
        ]);

        // 1.3 Fasilitas BAB
        $this->createSubAndParams($periode->id, $k1->id, 'SK1-3', 'Fasilitas Buang Air Besar', 0.06, [
            ['Tidak Ada / Kebun / Sungai', 5],
            ['WC Umum', 4],
            ['Jamban Cemplung', 3],
            ['Leher Angsa (Tanpa Septic)', 2],
            ['Jamban Pribadi (Septic Tank)', 1],
        ]);

        // 1.4 Dinding
        $this->createSubAndParams($periode->id, $k1->id, 'SK1-4', 'Kualitas Dinding Utama', 0.03, [
            ['Bambu / Anyaman Kawat', 5],
            ['Kayu / Papan', 4],
            ['Setengah Tembok', 3],
            ['Tembok Kualitas Rendah (Tanpa Plester)', 2],
            ['Tembok Berplester / Bata Ekspos', 1],
        ]);

        // 2. Kriteria Utama: Profil Sosio-Ekonomi & Aset
        $k2 = KriteriaUtama::create([
            'periode_id'    => $periode->id,
            'kode_kriteria' => 'KU-02',
            'nama_kriteria' => 'Profil Sosio-Ekonomi & Aset',
            'bobot_global'  => 0.40,
            'is_active'     => true,
        ]);

        // 2.1 Pendapatan
        $this->createSubAndParams($periode->id, $k2->id, 'SK2-1', 'Pendapatan per Kapita per Bulan', 0.20, [
            ['≤ Rp 609.160', 5],
            ['Rp 609.161 - Rp 1.000.000', 4],
            ['Rp 1.000.001 - Rp 1.500.000', 3],
            ['Rp 1.500.001 - Rp 2.461.081', 2],
            ['> Rp 2.461.081', 1],
        ]);

        // 2.2 Aset
        $this->createSubAndParams($periode->id, $k2->id, 'SK2-2', 'Kepemilikan Aset & Simpanan', 0.14, [
            ['Tidak memiliki aset/tabungan', 5],
            ['Hanya memiliki ternak kecil (unggas)', 4],
            ['Memiliki ternak besar (kambing/sapi)', 3],
            ['Memiliki lahan pertanian kecil / motor lama', 2],
            ['Memiliki lahan luas / mobil / tabungan besar', 1],
        ]);

        // 2.3 Pekerjaan
        $this->createSubAndParams($periode->id, $k2->id, 'SK2-3', 'Pekerjaan Kepala Rumah Tangga', 0.06, [
            ['Tidak Bekerja / Lansia / Disabilitas', 5],
            ['Buruh Tani / Nelayan / Serabutan', 4],
            ['Wiraswasta Kecil / Pedagang Keliling', 3],
            ['Pegawai Swasta / Karyawan Toko', 2],
            ['PNS / TNI / POLRI / Pejabat', 1],
        ]);

        // 3. Kriteria Utama: Pola Konsumsi Energi & Demografi
        $k3 = KriteriaUtama::create([
            'periode_id'    => $periode->id,
            'kode_kriteria' => 'KU-03',
            'nama_kriteria' => 'Pola Konsumsi Energi & Demografi',
            'bobot_global'  => 0.25,
            'is_active'     => true,
        ]);

        // 3.1 Listrik
        $this->createSubAndParams($periode->id, $k3->id, 'SK3-1', 'Konsumsi Listrik Rata-rata (3 Bulan)', 0.12, [
            ['Sangat Rendah (< 278 VA/kWh eq)', 5],
            ['Rendah (450 VA)', 4],
            ['Sedang (900 VA Subsidi)', 3],
            ['Cukup Tinggi (900 VA Non-Sub)', 2],
            ['Tinggi (> 1300 VA)', 1],
        ]);

        // 3.2 Tanggungan
        $this->createSubAndParams($periode->id, $k3->id, 'SK3-2', 'Beban Tanggungan Keluarga', 0.08, [
            ['> 5 Orang', 5],
            ['4 - 5 Orang', 4],
            ['3 Orang', 3],
            ['2 Orang', 2],
            ['1 Orang (Sendiri)', 1],
        ]);

        // 3.3 Kelompok Rentan
        $this->createSubAndParams($periode->id, $k3->id, 'SK3-3', 'Keberadaan Kelompok Rentan', 0.05, [
            ['Ada Lansia, Disabilitas, & Ibu Hamil/Balita (Kompleks)', 5],
            ['Ada Disabilitas / Sakit Kronis', 4],
            ['Ada Ibu Hamil / Balita', 3],
            ['Ada Lansia', 2],
            ['Tidak Ada Kelompok Rentan', 1],
        ]);
    }

    /**
     * Helper function untuk membuat Sub Kriteria dan Parameter Nilainya
     * menggunakan Eloquent Create.
     */
    private function createSubAndParams($periodeId, $kriteriaId, $kode, $nama, $bobot, $params)
    {
        // 1. Create Sub Kriteria
        $sub = SubKriteria::create([
            'periode_id'        => $periodeId,
            'kriteria_utama_id' => $kriteriaId,
            'kode_sub_kriteria' => $kode,
            'nama_sub_kriteria' => $nama,
            'bobot_lokal'       => $bobot,
            'tipe'              => 'benefit',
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
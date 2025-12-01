<?php

namespace App\Services;

use App\Models\CalonPenerima;
use App\Models\SubKriteria;
use App\Models\HasilPerhitungan;
use App\Models\Penilaian;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SMARTCalculationService
{
    protected $periodeService;

    public function __construct(PeriodeService $periodeService)
    {
        $this->periodeService = $periodeService;
    }

    /**
     * Hitung skor SMART untuk semua kandidat di periode aktif
     */
    public function calculateAllSMARTScores($periodeId = null)
    {
        DB::beginTransaction();

        try {
            $periode = $periodeId 
                ? \App\Models\Periode::findOrFail($periodeId)
                : $this->periodeService->getPeriodeAktif();

            if (!$periode) {
                throw new \Exception('Tidak ada periode aktif atau periode tidak ditemukan');
            }

            // Ambil semua kandidat yang sudah dinilai
            $kandidatList = CalonPenerima::with(['penilaian.subKriteria.kriteriaUtama'])
                ->where('periode_id', $periode->id)
                ->where('status', 'dinilai')
                ->get();

            if ($kandidatList->isEmpty()) {
                throw new \Exception('Tidak ada kandidat yang sudah dinilai untuk periode ini');
            }

            $results = [];

            foreach ($kandidatList as $kandidat) {
                // Hitung skor SMART untuk kandidat
                $skorData = $this->calculateSingleSMARTScore($kandidat, $periode->id);
                
                // Simpan hasil perhitungan
                $hasilPerhitungan = HasilPerhitungan::updateOrCreate(
                    [
                        'calon_penerima_id' => $kandidat->id,
                        'periode_id' => $periode->id
                    ],
                    [
                        'skor_akhir_smart' => $skorData['skor_akhir'],
                        'detail_skor' => json_encode($skorData['detail_skor']),
                        'peringkat' => null, // akan diupdate setelah semua dihitung
                        'status_rekomendasi' => 'Tidak Layak' // default, akan diupdate
                    ]
                );

                $results[] = [
                    'kandidat_id' => $kandidat->id,
                    'nama' => $kandidat->nama_kepala_keluarga,
                    'skor_akhir' => $skorData['skor_akhir']
                ];
            }

            // Update peringkat berdasarkan skor akhir
            $this->updateRankings($periode->id);

            // Update status kandidat menjadi 'final'
            CalonPenerima::where('periode_id', $periode->id)
                ->where('status', 'dinilai')
                ->update(['status' => 'final']);

            DB::commit();

            Log::info('Perhitungan SMART berhasil', [
                'periode_id' => $periode->id,
                'total_kandidat' => count($results)
            ]);

            return [
                'success' => true,
                'periode' => $periode,
                'total_kandidat' => count($results),
                'results' => $results
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error calculating SMART scores: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Hitung skor SMART untuk satu kandidat
     */
    public function calculateSingleSMARTScore(CalonPenerima $kandidat, $periodeId)
    {
        try {
            $skorAkhir = 0;
            $detailSkor = [];

            // Ambil semua penilaian kandidat
            $penilaianList = $kandidat->penilaian()
                ->with(['subKriteria.kriteriaUtama', 'parameterNilai'])
                ->where('periode_id', $periodeId)
                ->get();

            if ($penilaianList->isEmpty()) {
                throw new \Exception("Kandidat {$kandidat->nama_kepala_keluarga} belum memiliki penilaian");
            }

            // Loop setiap penilaian
            foreach ($penilaianList as $penilaian) {
                $subKriteria = $penilaian->subKriteria;
                $kriteriaUtama = $subKriteria->kriteriaUtama;

                // Hitung bobot global = bobot kriteria utama × bobot lokal sub kriteria
                $bobotGlobal = $kriteriaUtama->bobot_global * $subKriteria->bobot_lokal;

                // Ambil nilai normalisasi
                $nilaiNormalisasi = $penilaian->nilai_normalisasi;

                // Hitung utility = nilai normalisasi × bobot global
                $utility = $nilaiNormalisasi * $bobotGlobal;

                // Akumulasi skor akhir
                $skorAkhir += $utility;

                // Simpan detail per sub kriteria
                $detailSkor[$subKriteria->kode_sub_kriteria] = [
                    'kriteria_utama' => $kriteriaUtama->nama_kriteria,
                    'sub_kriteria' => $subKriteria->nama_sub_kriteria,
                    'nilai_mentah' => $penilaian->parameterNilai->nilai_mentah,
                    'nilai_normalisasi' => round($nilaiNormalisasi, 4),
                    'bobot_kriteria' => round($kriteriaUtama->bobot_global, 4),
                    'bobot_lokal' => round($subKriteria->bobot_lokal, 4),
                    'bobot_global' => round($bobotGlobal, 4),
                    'utility' => round($utility, 4),
                    'tipe' => $subKriteria->tipe
                ];
            }

            return [
                'skor_akhir' => round($skorAkhir, 4),
                'detail_skor' => $detailSkor
            ];

        } catch (\Exception $e) {
            Log::error('Error calculating single SMART score: ' . $e->getMessage(), [
                'kandidat_id' => $kandidat->id
            ]);
            throw $e;
        }
    }

    /**
     * Update ranking berdasarkan skor akhir
     */
    private function updateRankings($periodeId)
    {
        try {
            // Ambil semua hasil perhitungan, urutkan desc by skor
            $hasilList = HasilPerhitungan::where('periode_id', $periodeId)
                ->orderBy('skor_akhir_smart', 'desc')
                ->get();

            $rank = 1;
            $totalKandidat = $hasilList->count();

            foreach ($hasilList as $hasil) {
                // Tentukan status rekomendasi (contoh: top 50% = Layak)
                $statusRekomendasi = ($rank <= ($totalKandidat * 0.5)) 
                    ? 'Layak' 
                    : 'Tidak Layak';

                $hasil->update([
                    'peringkat' => $rank,
                    'status_rekomendasi' => $statusRekomendasi
                ]);

                $rank++;
            }

            Log::info('Rankings updated successfully', [
                'periode_id' => $periodeId,
                'total_kandidat' => $totalKandidat
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating rankings: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Recalculate normalization untuk semua penilaian di periode aktif
     * Digunakan jika ada perubahan data parameter atau kriteria
     */
    public function recalculateNormalization($periodeId = null)
    {
        DB::beginTransaction();

        try {
            $periode = $periodeId 
                ? \App\Models\Periode::findOrFail($periodeId)
                : $this->periodeService->getPeriodeAktif();

            if (!$periode) {
                throw new \Exception('Tidak ada periode aktif');
            }

            // Ambil semua penilaian di periode ini
            $penilaianList = Penilaian::with(['parameterNilai', 'subKriteria'])
                ->where('periode_id', $periode->id)
                ->get();

            $updated = 0;

            foreach ($penilaianList as $penilaian) {
                $nilaiMentah = $penilaian->parameterNilai->nilai_mentah;
                $subKriteriaId = $penilaian->sub_kriteria_id;

                // Recalculate normalization
                $nilaiNormalisasi = $this->calculateNormalization(
                    $nilaiMentah,
                    $subKriteriaId,
                    $periode->id
                );

                $penilaian->update([
                    'nilai_normalisasi' => $nilaiNormalisasi
                ]);

                $updated++;
            }

            DB::commit();

            Log::info('Normalization recalculated', [
                'periode_id' => $periode->id,
                'total_updated' => $updated
            ]);

            return [
                'success' => true,
                'periode' => $periode,
                'total_updated' => $updated
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error recalculating normalization: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Calculate normalization (benefit/cost)
     */
    private function calculateNormalization($nilai, $subKriteriaId, $periodeId)
    {
        try {
            $subKriteria = SubKriteria::findOrFail($subKriteriaId);
            $tipe = strtolower($subKriteria->tipe);

            $minNilai = \App\Models\ParameterNilai::where('sub_kriteria_id', $subKriteriaId)
                ->where('periode_id', $periodeId)
                ->min('nilai_mentah');
            
            $maxNilai = \App\Models\ParameterNilai::where('sub_kriteria_id', $subKriteriaId)
                ->where('periode_id', $periodeId)
                ->max('nilai_mentah');

            if ($maxNilai == $minNilai) {
                return 1.0000;
            }

            if ($tipe === 'benefit') {
                $normalized = ($nilai - $minNilai) / ($maxNilai - $minNilai);
            } elseif ($tipe === 'cost') {
                $normalized = ($maxNilai - $nilai) / ($maxNilai - $minNilai);
            } else {
                Log::warning("Tipe sub kriteria tidak dikenali: {$tipe}, menggunakan benefit", [
                    'sub_kriteria_id' => $subKriteriaId
                ]);
                $normalized = ($nilai - $minNilai) / ($maxNilai - $minNilai);
            }
            
            return round($normalized, 4);

        } catch (\Exception $e) {
            Log::error('Error calculating normalization: ' . $e->getMessage(), [
                'sub_kriteria_id' => $subKriteriaId,
                'periode_id' => $periodeId
            ]);
            return 0.0000;
        }
    }

    /**
     * Get hasil perhitungan dengan detail
     */
    public function getHasilPerhitungan($periodeId = null, $withPagination = true, $perPage = 20)
    {
        try {
            $periode = $periodeId 
                ? \App\Models\Periode::findOrFail($periodeId)
                : $this->periodeService->getPeriodeAktif();

            if (!$periode) {
                throw new \Exception('Tidak ada periode aktif');
            }

            $query = HasilPerhitungan::with(['calonPenerima'])
                ->where('periode_id', $periode->id)
                ->orderBy('peringkat', 'asc');

            $hasil = $withPagination 
                ? $query->paginate($perPage)
                : $query->get();

            return [
                'periode' => $periode,
                'hasil' => $hasil,
                'stats' => $this->getStatistics($periode->id)
            ];

        } catch (\Exception $e) {
            Log::error('Error getting hasil perhitungan: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get statistics untuk hasil perhitungan
     */
    public function getStatistics($periodeId)
    {
        try {
            $hasilList = HasilPerhitungan::where('periode_id', $periodeId)->get();

            if ($hasilList->isEmpty()) {
                return [
                    'total_kandidat' => 0,
                    'layak' => 0,
                    'tidak_layak' => 0,
                    'rata_rata_skor' => 0,
                    'skor_tertinggi' => 0,
                    'skor_terendah' => 0
                ];
            }

            return [
                'total_kandidat' => $hasilList->count(),
                'layak' => $hasilList->where('status_rekomendasi', 'Layak')->count(),
                'tidak_layak' => $hasilList->where('status_rekomendasi', 'Tidak Layak')->count(),
                'rata_rata_skor' => round($hasilList->avg('skor_akhir_smart'), 2),
                'skor_tertinggi' => $hasilList->max('skor_akhir_smart'),
                'skor_terendah' => $hasilList->min('skor_akhir_smart')
            ];

        } catch (\Exception $e) {
            Log::error('Error getting statistics: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get detail perhitungan untuk satu kandidat
     */
    public function getDetailPerhitungan($kandidatId)
    {
        try {
            $periode = $this->periodeService->getPeriodeAktif();

            if (!$periode) {
                throw new \Exception('Tidak ada periode aktif');
            }

            $hasil = HasilPerhitungan::with(['calonPenerima'])
                ->where('calon_penerima_id', $kandidatId)
                ->where('periode_id', $periode->id)
                ->firstOrFail();

            $detailSkor = json_decode($hasil->detail_skor, true);

            // Group by kriteria utama
            $detailByKriteria = [];
            foreach ($detailSkor as $kode => $detail) {
                $kriteriaUtama = $detail['kriteria_utama'];
                
                if (!isset($detailByKriteria[$kriteriaUtama])) {
                    $detailByKriteria[$kriteriaUtama] = [
                        'nama_kriteria' => $kriteriaUtama,
                        'sub_kriterias' => [],
                        'total_utility' => 0
                    ];
                }

                $detailByKriteria[$kriteriaUtama]['sub_kriterias'][] = $detail;
                $detailByKriteria[$kriteriaUtama]['total_utility'] += $detail['utility'];
            }

            return [
                'kandidat' => $hasil->calonPenerima,
                'hasil' => $hasil,
                'detail_by_kriteria' => $detailByKriteria,
                'periode' => $periode
            ];

        } catch (\Exception $e) {
            Log::error('Error getting detail perhitungan: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Validasi kelengkapan data sebelum perhitungan
     */
    public function validateBeforeCalculationOld($periodeId)
    {
        try {
            $errors = [];

            // EPSILON untuk toleransi float
            $epsilon = 0.0001;

            // 1. Cek kriteria utama
            $kriteriaCount = \App\Models\KriteriaUtama::where('periode_id', $periodeId)
                ->where('is_active', true)
                ->count();

            if ($kriteriaCount === 0) {
                $errors[] = 'Belum ada kriteria utama yang aktif untuk periode ini';
            }

            // 2. Validasi total bobot kriteria utama = 1.00
            $totalBobotKriteria = \App\Models\KriteriaUtama::where('periode_id', $periodeId)
                ->where('is_active', true)
                ->sum('bobot_global');

            if (abs($totalBobotKriteria - 1.0) > $epsilon) {
                $percent = round($totalBobotKriteria * 100, 2);
                $errors[] = "Total bobot kriteria utama harus 100% (saat ini: {$percent}%)";
            }

            // 3. Validasi total bobot sub kriteria per kriteria utama = 1.00
            $kriteriaList = \App\Models\KriteriaUtama::where('periode_id', $periodeId)
                ->where('is_active', true)
                ->get();

            foreach ($kriteriaList as $kriteria) {

                $totalBobotLokal = \App\Models\SubKriteria::where('kriteria_utama_id', $kriteria->id)
                    ->where('periode_id', $periodeId)
                    ->where('is_active', true)
                    ->sum('bobot_lokal');

                if (abs($totalBobotLokal - 1.0) > $epsilon) {
                    $percent = round($totalBobotLokal * 100, 2);
                    $errors[] = "Total bobot sub kriteria untuk '{$kriteria->nama_kriteria}' harus 100% (saat ini: {$percent}%)";
                }
            }

            // 4. Cek apakah ada kandidat dinilai
            $kandidatDinilai = CalonPenerima::where('periode_id', $periodeId)
                ->where('status', 'dinilai')
                ->count();

            if ($kandidatDinilai === 0) {
                $errors[] = 'Belum ada kandidat yang sudah dinilai';
            }

            // 5. Cek kelengkapan penilaian kandidat
            $totalSubKriteria = \App\Models\SubKriteria::where('periode_id', $periodeId)
                ->where('is_active', true)
                ->count();

            $kandidatList = CalonPenerima::where('periode_id', $periodeId)
                ->where('status', 'dinilai')
                ->withCount('penilaian')
                ->get();

            foreach ($kandidatList as $kandidat) {
                if ($kandidat->penilaian_count < $totalSubKriteria) {
                    $errors[] = "Penilaian untuk '{$kandidat->nama_kepala_keluarga}' belum lengkap ({$kandidat->penilaian_count}/{$totalSubKriteria} sub kriteria)";
                }
            }

            return [
                'valid' => empty($errors),
                'errors' => $errors
            ];

        } catch (\Exception $e) {
            Log::error('Error validating before calculation: ' . $e->getMessage());
            return [
                'valid' => false,
                'errors' => ['Terjadi kesalahan saat validasi: ' . $e->getMessage()]
            ];
        }
    }

    public function validateBeforeCalculation($periodeId)
    {
        try {
            $errors = [];
            $epsilon = 0.0001;

            // 1. Cek kriteria utama
            $kriteriaCount = \App\Models\KriteriaUtama::where('periode_id', $periodeId)
                ->where('is_active', true)
                ->count();

            if ($kriteriaCount === 0) {
                $errors[] = 'Belum ada kriteria utama yang aktif untuk periode ini';
            }

            // 2. Validasi total bobot kriteria utama = 1.00
            $totalBobotKriteria = \App\Models\KriteriaUtama::where('periode_id', $periodeId)
                ->where('is_active', true)
                ->sum('bobot_global');

            if (abs($totalBobotKriteria - 1.0) > $epsilon) {
                $percent = round($totalBobotKriteria * 100, 2);
                $errors[] = "Total bobot kriteria utama harus 100% (saat ini: {$percent}%)";
            }

            // 3. UBAH DISINI: Validasi total bobot sub kriteria sesuai bobot kriteria utama
            $kriteriaList = \App\Models\KriteriaUtama::where('periode_id', $periodeId)
                ->where('is_active', true)
                ->get();

            foreach ($kriteriaList as $kriteria) {
                $totalBobotLokal = \App\Models\SubKriteria::where('kriteria_utama_id', $kriteria->id)
                    ->where('periode_id', $periodeId)
                    ->where('is_active', true)
                    ->sum('bobot_lokal');

                // Validasi: total bobot lokal harus sama dengan bobot global kriteria
                if (abs($totalBobotLokal - $kriteria->bobot_global) > $epsilon) {
                    $percentExpected = round($kriteria->bobot_global * 100, 2);
                    $percentActual = round($totalBobotLokal * 100, 2);
                    $errors[] = "Total bobot sub kriteria untuk '{$kriteria->nama_kriteria}' harus {$percentExpected}% (saat ini: {$percentActual}%)";
                }
            }

            // 4. Cek apakah ada kandidat dinilai
            $kandidatDinilai = CalonPenerima::where('periode_id', $periodeId)
                ->where('status', 'dinilai')
                ->count();

            if ($kandidatDinilai === 0) {
                $errors[] = 'Belum ada kandidat yang sudah dinilai';
            }

            // 5. Cek kelengkapan penilaian kandidat
            $totalSubKriteria = \App\Models\SubKriteria::where('periode_id', $periodeId)
                ->where('is_active', true)
                ->count();

            $kandidatList = CalonPenerima::where('periode_id', $periodeId)
                ->where('status', 'dinilai')
                ->withCount('penilaian')
                ->get();

            foreach ($kandidatList as $kandidat) {
                if ($kandidat->penilaian_count < $totalSubKriteria) {
                    $errors[] = "Penilaian untuk '{$kandidat->nama_kepala_keluarga}' belum lengkap ({$kandidat->penilaian_count}/{$totalSubKriteria} sub kriteria)";
                }
            }

            return [
                'valid' => empty($errors),
                'errors' => $errors
            ];

        } catch (\Exception $e) {
            Log::error('Error validating before calculation: ' . $e->getMessage());
            return [
                'valid' => false,
                'errors' => ['Terjadi kesalahan saat validasi: ' . $e->getMessage()]
            ];
        }
    }

}
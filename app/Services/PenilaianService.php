<?php

namespace App\Services;

use App\Models\CalonPenerima;
use App\Models\KriteriaUtama;
use App\Models\SubKriteria;
use App\Models\ParameterNilai;
use App\Models\Penilaian;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PenilaianService
{
    protected $periodeService;

    public function __construct(PeriodeService $periodeService)
    {
        $this->periodeService = $periodeService;
    }

    /**
     * Get all kandidat with penilaian data for active periode
     */
    public function getKandidatList()
    {
        $periodeAktif = $this->periodeService->getPeriodeAktif();

        if (!$periodeAktif) {
            throw new \Exception('Tidak ada periode aktif');
        }

        $kandidatData = CalonPenerima::with([
            'penilaian.subKriteria.kriteriaUtama',
            'penilaian.parameterNilai',
            'hasilPerhitungan'
        ])
        ->where('periode_id', $periodeAktif->id)
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($kandidat) use ($periodeAktif) {
            return $this->formatKandidatData($kandidat, $periodeAktif);
        });

        return [
            'kandidat' => $kandidatData,
            'periode' => $periodeAktif,
            'stats' => $this->calculateStats($kandidatData)
        ];
    }

    /**
     * Calculate statistics
     */
    private function calculateStats($kandidatData)
    {
        $belumDinilai = $kandidatData->where('status', 'pending')->count();
        $sudahDinilai = $kandidatData->whereIn('status', ['dinilai', 'final'])->count();
        
        $dinilaiKandidat = $kandidatData->whereIn('status', ['dinilai', 'final'])->where('skor', '>', 0);
        $rataSkor = $dinilaiKandidat->count() > 0 
            ? round($dinilaiKandidat->avg('skor'))
            : 0;

        return [
            'belum_dinilai' => $belumDinilai,
            'sudah_dinilai' => $sudahDinilai,
            'rata_skor' => $rataSkor
        ];
    }

    /**
     * Get kriteria structure with sub kriteria
     */
    public function getKriteriaStructure($periodeId)
    {
        return KriteriaUtama::with(['subKriterias' => function($query) use ($periodeId) {
            $query->where('periode_id', $periodeId)
                  ->where('is_active', true)
                  ->orderBy('id', 'asc');
        }])
        ->where('periode_id', $periodeId)
        ->where('is_active', true)
        ->orderBy('id', 'asc')
        ->get()
        ->map(function ($kriteria) {
            return [
                'id' => $kriteria->id,
                'nama' => $kriteria->nama_kriteria,
                'kode' => $kriteria->kode_kriteria,
                'key' => $this->getKriteriaKey($kriteria->nama_kriteria),
                'icon' => $this->getKriteriaIcon($kriteria->nama_kriteria),
                'sub_kriterias' => $kriteria->subKriterias->map(function ($sub) {
                    return [
                        'id' => $sub->id,
                        'nama' => $sub->nama_sub_kriteria,
                        'kode' => $sub->kode_sub_kriteria,
                    ];
                })
            ];
        });
    }

    /**
     * Get sub kriteria structure with parameter nilai
     */
    public function getSubKriteriaStructure($periodeId)
    {
        return SubKriteria::with(['kriteriaUtama', 'parameterNilais' => function($query) use ($periodeId) {
            $query->where('periode_id', $periodeId)
                  ->orderBy('nilai_mentah', 'asc');
        }])
        ->where('periode_id', $periodeId)
        ->where('is_active', true)
        ->orderBy('id', 'asc')
        ->get()
        ->groupBy(function($subKriteria) {
            return $subKriteria->kriteriaUtama->nama_kriteria ?? 'Unknown';
        })
        ->map(function ($subKriterias) {
            return $subKriterias->map(function ($subKriteria) {
                return [
                    'id' => $subKriteria->id,
                    'nama_sub_kriteria' => $subKriteria->nama_sub_kriteria,
                    'parameter_nilais' => $subKriteria->parameterNilais->map(function ($param) {
                        return [
                            'id' => $param->id,
                            'nilai' => $param->nilai_mentah,
                            'deskripsi' => $param->deskripsi
                        ];
                    })
                ];
            });
        });
    }

    /**
     * Get kriteria data for penilaian form
     */
    public function getKriteriaDataForForm($periodeId)
    {
        $kriteriaData = KriteriaUtama::with(['subKriterias' => function($query) use ($periodeId) {
            $query->where('periode_id', $periodeId)
                ->where('is_active', true)
                ->orderBy('id', 'asc')
                ->with(['parameterNilais' => function($q) use ($periodeId) {
                    $q->where('periode_id', $periodeId)
                      ->orderBy('nilai_mentah', 'asc');
                }]);
        }])
        ->where('periode_id', $periodeId)
        ->where('is_active', true)
        ->orderBy('id', 'asc')
        ->get()
        ->map(function ($kriteria) {
            return [
                'id' => $kriteria->id,
                'nama' => $kriteria->nama_kriteria,
                'kode' => $kriteria->kode_kriteria,
                'key' => $this->getKriteriaKey($kriteria->nama_kriteria),
                'sub_kriterias' => $kriteria->subKriterias->map(function ($sub) {
                    return [
                        'id' => $sub->id,
                        'nama' => $sub->nama_sub_kriteria,
                        'kode' => $sub->kode_sub_kriteria,
                        'parameters' => $sub->parameterNilais->map(function ($param) {
                            return [
                                'id' => $param->id,
                                'deskripsi' => $param->deskripsi,
                                'nilai' => $param->nilai_mentah,
                                'urutan' => $param->urutan
                            ];
                        })
                    ];
                })
            ];
        });

        if ($kriteriaData->isEmpty()) {
            throw new \Exception('Belum ada kriteria penilaian untuk periode ini');
        }

        return $kriteriaData;
    }

    /**
     * Format kandidat data for view
     */
    private function formatKandidatData($kandidat, $periode)
    {
        $allSubKriterias = $this->getSubKriteriaStructure($periode->id);
        
        // Initialize kriteria data dynamically
        $kriteriaData = [];
        foreach ($allSubKriterias as $kriteriaName => $subKriterias) {
            $key = $this->getKriteriaKey($kriteriaName);
            $kriteriaData[$key] = [];
        }

        // Map existing penilaian by sub_kriteria_id
        $existingPenilaian = $kandidat->penilaian->keyBy('sub_kriteria_id');

        // Build complete structure
        foreach ($allSubKriterias as $kriteriaName => $subKriterias) {
            $kriteriaKey = $this->getKriteriaKey($kriteriaName);
            
            foreach ($subKriterias as $subKriteria) {
                $penilaian = $existingPenilaian->get($subKriteria['id']);
                
                $kriteriaData[$kriteriaKey][] = [
                    'id' => $subKriteria['id'],
                    'nama' => $subKriteria['nama_sub_kriteria'],
                    'nilai' => $penilaian ? ($penilaian->parameterNilai->nilai_mentah ?? null) : null,
                    'label' => $penilaian ? ($penilaian->parameterNilai->deskripsi ?? 'Belum dinilai') : 'Belum dinilai',
                    'parameter_nilais' => $subKriteria['parameter_nilais']
                ];
            }
        }

        // Tentukan status dan skor
        $status = 'pending';
        $skor = null;
        $kategori = null;

        if ($kandidat->hasilPerhitungan) {
            $skor = $kandidat->hasilPerhitungan->skor_akhir_smart;
            $kategori = $kandidat->hasilPerhitungan->status_rekomendasi;
        }

        if ($kandidat->status === 'dinilai' || $kandidat->status === 'final') {
            $status = 'sudah_dinilai';
        }

        return [
            'id' => $kandidat->id,
            'nama' => $kandidat->nama_kepala_keluarga,
            'id_pln' => $kandidat->id_pelanggan_pln,
            'lokasi' => $kandidat->alamat,
            'tanggal_daftar' => $kandidat->created_at->format('d M Y'),
            'status' => $status,
            'skor' => $skor,
            'kategori' => $kategori,
            'kriteria' => $kriteriaData
        ];
    }

    /**
     * Save penilaian
     */
    public function savePenilaian(array $data, int $userId)
    {
        DB::beginTransaction();

        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                throw new \Exception('Tidak ada periode aktif!');
            }

            $kandidat = CalonPenerima::where('periode_id', $periodeAktif->id)
                ->findOrFail($data['calon_penerima_id']);

            // Validasi kandidat dari periode aktif
            if ($kandidat->periode_id !== $periodeAktif->id) {
                throw new \Exception('Kandidat bukan dari periode aktif!');
            }

            // Cek apakah sudah dinilai
            if ($kandidat->penilaian()->exists()) {
                throw new \Exception('Kandidat ini sudah dinilai sebelumnya');
            }

            // Simpan setiap penilaian
            $savedPenilaian = [];
            foreach ($data['penilaian'] as $item) {
                // Validasi parameter dan sub kriteria dari periode yang sama
                $parameterNilai = ParameterNilai::where('id', $item['parameter_nilai_id'])
                    ->where('periode_id', $periodeAktif->id)
                    ->firstOrFail();

                $subKriteria = SubKriteria::where('id', $item['sub_kriteria_id'])
                    ->where('periode_id', $periodeAktif->id)
                    ->firstOrFail();
                
                $penilaian = new Penilaian([
                    'periode_id' => $periodeAktif->id,
                    'calon_penerima_id' => $kandidat->id,
                    'sub_kriteria_id' => $item['sub_kriteria_id'],
                    'parameter_nilai_id' => $parameterNilai->id,
                    'user_id' => $userId,
                    'keterangan' => $item['keterangan'] ?? null,
                ]);

                // Hitung nilai normalisasi
                $penilaian->nilai_normalisasi = $this->calculateNormalization(
                    $parameterNilai->nilai_mentah,
                    $item['sub_kriteria_id'],
                    $periodeAktif->id
                );

                $penilaian->save();
                $savedPenilaian[] = $penilaian;
            }

            // Update status kandidat
            $kandidat->update(['status' => 'dinilai']);

            DB::commit();

            Log::info('Penilaian berhasil disimpan', [
                'kandidat_id' => $kandidat->id,
                'periode_id' => $periodeAktif->id,
                'user_id' => $userId,
                'total_penilaian' => count($savedPenilaian)
            ]);

            return [
                'success' => true,
                'kandidat' => $kandidat,
                'periode' => $periodeAktif,
                'total_penilaian' => count($savedPenilaian)
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving penilaian: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Calculate normalization (benefit/cost)
     */
    public function calculateNormalization($nilai, $subKriteriaId, $periodeId)
    {
        try {
            $subKriteria = SubKriteria::findOrFail($subKriteriaId);
            $tipe = strtolower($subKriteria->tipe);

            $minNilai = ParameterNilai::where('sub_kriteria_id', $subKriteriaId)
                ->where('periode_id', $periodeId)
                ->min('nilai_mentah');
            
            $maxNilai = ParameterNilai::where('sub_kriteria_id', $subKriteriaId)
                ->where('periode_id', $periodeId)
                ->max('nilai_mentah');

            if ($maxNilai == $minNilai) {
                return 1.0000;
            }

            if ($tipe === 'benefit') {
                // Benefit: semakin besar semakin baik
                $normalized = ($nilai - $minNilai) / ($maxNilai - $minNilai);
            } elseif ($tipe === 'cost') {
                // Cost: semakin kecil semakin baik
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
                'periode_id' => $periodeId,
                'trace' => $e->getTraceAsString()
            ]);
            return 0.0000;
        }
    }

    /**
     * Get penilaian detail by kandidat ID
     */
    public function getPenilaianDetail($kandidatId)
    {
        $periodeAktif = $this->periodeService->getPeriodeAktif();

        if (!$periodeAktif) {
            throw new \Exception('Tidak ada periode aktif');
        }

        $kandidat = CalonPenerima::with([
            'penilaian.subKriteria.kriteriaUtama',
            'penilaian.parameterNilai',
            'penilaian.user',
            'hasilPerhitungan'
        ])
        ->where('periode_id', $periodeAktif->id)
        ->findOrFail($kandidatId);

        if (!$kandidat->penilaian()->exists()) {
            throw new \Exception('Kandidat ini belum dinilai');
        }

        $penilaianByKriteria = $kandidat->penilaian->groupBy(function($item) {
            return $item->subKriteria->kriteriaUtama->nama_kriteria ?? 'Unknown';
        });

        return [
            'kandidat' => $kandidat,
            'penilaian_by_kriteria' => $penilaianByKriteria,
            'periode' => $periodeAktif
        ];
    }

    /**
     * Helper: Get kriteria key mapping
     */
    private function getKriteriaKey($kriteriaName)
    {
        $mapping = [
            'Kondisi Fisik Rumah' => 'kondisi_fisik',
            'Profil Ekonomi' => 'ekonomi',
            'Konsumsi & Demografi' => 'konsumsi',
        ];

        if (!isset($mapping[$kriteriaName])) {
            $key = strtolower(trim($kriteriaName));
            $key = preg_replace('/[^a-z0-9]+/', '_', $key);
            $key = trim($key, '_');
            return $key ?: 'umum';
        }

        return $mapping[$kriteriaName];
    }

    /**
     * Helper: Get kriteria icon SVG path
     */
    private function getKriteriaIcon($kriteriaName)
    {
        $icons = [
            'Kondisi Fisik Rumah' => 'M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z',
            'Profil Ekonomi' => 'M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6',
            'Konsumsi & Demografi' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2',
        ];

        return $icons[$kriteriaName] ?? 'M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5';
    }
}
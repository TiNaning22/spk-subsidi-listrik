<?php
// app/Services/PeriodeService.php

namespace App\Services;

use App\Models\Periode;
use App\Models\KriteriaUtama;
use App\Models\SubKriteria;
use App\Models\ParameterNilai;
use App\Models\Penilaian;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PeriodeService
{
    /**
     * Buat periode baru dan nonaktifkan periode lama
     */
    public function createPeriodeBaru(array $data): Periode
    {
        try {
            return DB::transaction(function () use ($data) {
                // Log sebelum nonaktifkan periode lama
                $oldActivePeriodes = Periode::where('is_active', true)->get();
                Log::info('Deactivating old periodes', [
                    'count' => $oldActivePeriodes->count(),
                    'ids' => $oldActivePeriodes->pluck('id')->toArray()
                ]);

                // Nonaktifkan periode lama
                Periode::where('is_active', true)->update([
                    'is_active' => false,
                    'status' => 'selesai'
                ]);

                // Buat periode baru
                $periodeBaru = Periode::create([
                    'nama_periode' => $data['nama_periode'],
                    'kode_periode' => $data['kode_periode'],
                    'tanggal_mulai' => $data['tanggal_mulai'],
                    'tanggal_selesai' => $data['tanggal_selesai'],
                    'deskripsi' => $data['deskripsi'] ?? null,
                    'is_active' => true,
                    'status' => 'aktif'
                ]);

                Log::info('New periode created', [
                    'id' => $periodeBaru->id,
                    'nama' => $periodeBaru->nama_periode,
                    'kode' => $periodeBaru->kode_periode
                ]);

                return $periodeBaru;
            });
        } catch (\Exception $e) {
            Log::error('Error creating periode: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $data
            ]);
            throw new \RuntimeException('Gagal membuat periode baru: ' . $e->getMessage());
        }
    }

    /**
     * Restore kriteria dari periode sebelumnya
     */
    public function restoreKriteriaFromPeriode(int $periodeTujuanId, int $periodeSumberId): void
    {
        try {
            DB::transaction(function () use ($periodeTujuanId, $periodeSumberId) {
                // Validasi periode sumber exists
                $periodeSumber = Periode::find($periodeSumberId);
                if (!$periodeSumber) {
                    throw new \RuntimeException("Periode sumber (ID: {$periodeSumberId}) tidak ditemukan");
                }

                // Validasi periode tujuan exists
                $periodeTujuan = Periode::find($periodeTujuanId);
                if (!$periodeTujuan) {
                    throw new \RuntimeException("Periode tujuan (ID: {$periodeTujuanId}) tidak ditemukan");
                }

                // Copy kriteria utama
                $kriteriaLama = KriteriaUtama::where('periode_id', $periodeSumberId)
                    ->where('is_active', true)
                    ->get();

                if ($kriteriaLama->isEmpty()) {
                    Log::warning('No kriteria found to restore', [
                        'periode_sumber_id' => $periodeSumberId
                    ]);
                    throw new \RuntimeException('Tidak ada kriteria aktif di periode sumber untuk di-restore');
                }

                $restoredCount = 0;
                foreach ($kriteriaLama as $kriteria) {
                    try {
                        $kriteriaBaru = KriteriaUtama::create([
                            'periode_id' => $periodeTujuanId,
                            'kode_kriteria' => $kriteria->kode_kriteria,
                            'nama_kriteria' => $kriteria->nama_kriteria,
                            'bobot_global' => $kriteria->bobot_global,
                            'is_active' => true
                        ]);

                        // Copy sub kriteria dan parameter
                        $this->copySubKriteria($kriteria->id, $kriteriaBaru->id, $periodeTujuanId);
                        $restoredCount++;

                    } catch (\Exception $e) {
                        Log::error('Error copying kriteria', [
                            'kriteria_id' => $kriteria->id,
                            'error' => $e->getMessage()
                        ]);
                        throw $e;
                    }
                }
            });
        } catch (\Exception $e) {
            Log::error('Error in restoreKriteriaFromPeriode: ' . $e->getMessage(), [
                'periode_tujuan_id' => $periodeTujuanId,
                'periode_sumber_id' => $periodeSumberId,
                'trace' => $e->getTraceAsString()
            ]);
            throw new \RuntimeException('Gagal restore kriteria: ' . $e->getMessage());
        }
    }

    /**
     * Copy sub kriteria
     */
    private function copySubKriteria(int $kriteriaLamaId, int $kriteriaBaruId, int $periodeId): void
    {
        try {
            $subKriteriaLama = SubKriteria::where('kriteria_utama_id', $kriteriaLamaId)
                ->where('is_active', true)
                ->get();

            if ($subKriteriaLama->isEmpty()) {
                Log::warning('No sub kriteria found', [
                    'kriteria_lama_id' => $kriteriaLamaId
                ]);
                return;
            }

            foreach ($subKriteriaLama as $subKriteria) {
                $subKriteriaBaru = SubKriteria::create([
                    'periode_id' => $periodeId,
                    'kriteria_utama_id' => $kriteriaBaruId,
                    'kode_sub_kriteria' => $subKriteria->kode_sub_kriteria,
                    'nama_sub_kriteria' => $subKriteria->nama_sub_kriteria,
                    'bobot_lokal' => $subKriteria->bobot_lokal,
                    'is_active' => true
                ]);

                // Copy parameter nilai
                $this->copyParameterNilai($subKriteria->id, $subKriteriaBaru->id, $periodeId);
            }
        } catch (\Exception $e) {
            Log::error('Error copying sub kriteria', [
                'kriteria_lama_id' => $kriteriaLamaId,
                'kriteria_baru_id' => $kriteriaBaruId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Copy parameter nilai
     */
    private function copyParameterNilai(int $subKriteriaLamaId, int $subKriteriaBaruId, int $periodeId): void
    {
        try {
            $parameterLama = ParameterNilai::where('sub_kriteria_id', $subKriteriaLamaId)
                ->orderBy('urutan')
                ->get();

            if ($parameterLama->isEmpty()) {
                Log::warning('No parameter nilai found', [
                    'sub_kriteria_lama_id' => $subKriteriaLamaId
                ]);
                return;
            }

            foreach ($parameterLama as $parameter) {
                ParameterNilai::create([
                    'periode_id' => $periodeId,
                    'sub_kriteria_id' => $subKriteriaBaruId,
                    'deskripsi' => $parameter->deskripsi,
                    'nilai_mentah' => $parameter->nilai_mentah,
                    'urutan' => $parameter->urutan
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error copying parameter nilai', [
                'sub_kriteria_lama_id' => $subKriteriaLamaId,
                'sub_kriteria_baru_id' => $subKriteriaBaruId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Preview kriteria dari periode tertentu
     */
    public function previewKriteriaPeriode(int $periodeId): array
    {
        try {
            // Validasi periode exists
            $periode = Periode::find($periodeId);
            if (!$periode) {
                throw new \RuntimeException("Periode dengan ID {$periodeId} tidak ditemukan");
            }

            $totalKriteria = KriteriaUtama::where('periode_id', $periodeId)
                ->where('is_active', true)
                ->count();
            
            $totalSubKriteria = SubKriteria::where('periode_id', $periodeId)
                ->where('is_active', true)
                ->count();
            
            $totalParameter = ParameterNilai::where('periode_id', $periodeId)->count();

            $detail = KriteriaUtama::with(['subKriterias' => function ($query) {
                    $query->where('is_active', true);
                }, 'subKriterias.parameterNilais' => function ($query) {
                    $query->orderBy('urutan');
                }])
                ->where('periode_id', $periodeId)
                ->where('is_active', true)
                ->get();

            Log::info('Preview kriteria loaded', [
                'periode_id' => $periodeId,
                'total_kriteria' => $totalKriteria,
                'total_sub_kriteria' => $totalSubKriteria,
                'total_parameter' => $totalParameter
            ]);

            return [
                'total_kriteria' => $totalKriteria,
                'total_sub_kriteria' => $totalSubKriteria,
                'total_parameter' => $totalParameter,
                'detail' => $detail
            ];
        } catch (\Exception $e) {
            Log::error('Error loading preview kriteria: ' . $e->getMessage(), [
                'periode_id' => $periodeId,
                'trace' => $e->getTraceAsString()
            ]);
            throw new \RuntimeException('Gagal memuat preview kriteria: ' . $e->getMessage());
        }
    }

    /**
     * Update bobot kriteria secara bulk
     */
    public function updateBobotBulk(int $periodeId, array $updates): void
    {
        try {
            if (empty($updates)) {
                throw new \RuntimeException('Data bobot tidak boleh kosong');
            }

            // Validasi periode exists
            $periode = Periode::find($periodeId);
            if (!$periode) {
                throw new \RuntimeException("Periode dengan ID {$periodeId} tidak ditemukan");
            }

            DB::transaction(function () use ($periodeId, $updates) {
                $updatedCount = 0;
                
                foreach ($updates as $kriteriaId => $bobot) {
                    // Validasi kriteria exists dan belongs to periode
                    $kriteria = KriteriaUtama::where('id', $kriteriaId)
                        ->where('periode_id', $periodeId)
                        ->first();

                    if (!$kriteria) {
                        Log::warning('Kriteria not found or not in periode', [
                            'kriteria_id' => $kriteriaId,
                            'periode_id' => $periodeId
                        ]);
                        continue;
                    }

                    // Validasi bobot
                    if (!is_numeric($bobot) || $bobot < 0 || $bobot > 1) {
                        throw new \RuntimeException("Bobot tidak valid untuk kriteria ID {$kriteriaId}: {$bobot}");
                    }

                    $kriteria->update(['bobot_global' => $bobot]);
                    $updatedCount++;
                }

                Log::info('Bobot updated successfully', [
                    'periode_id' => $periodeId,
                    'updated_count' => $updatedCount,
                    'total_updates' => count($updates)
                ]);

                if ($updatedCount === 0) {
                    throw new \RuntimeException('Tidak ada bobot yang berhasil diupdate');
                }
            });
        } catch (\Exception $e) {
            Log::error('Error updating bobot: ' . $e->getMessage(), [
                'periode_id' => $periodeId,
                'updates' => $updates,
                'trace' => $e->getTraceAsString()
            ]);
            throw new \RuntimeException('Gagal mengupdate bobot: ' . $e->getMessage());
        }
    }

    /**
     * Validasi sebelum restore
     */
    public function validateBeforeRestore(int $periodeId): bool
    {
        try {
            // Validasi periode exists
            $periode = Periode::find($periodeId);
            if (!$periode) {
                throw new \RuntimeException("Periode dengan ID {$periodeId} tidak ditemukan");
            }

            // Cek apakah sudah ada penilaian
            $penilaianCount = Penilaian::where('periode_id', $periodeId)->count();
            if ($penilaianCount > 0) {
                Log::warning('Cannot restore - penilaian exists', [
                    'periode_id' => $periodeId,
                    'penilaian_count' => $penilaianCount
                ]);
                throw new \RuntimeException(
                    "Tidak dapat restore kriteria karena sudah ada {$penilaianCount} data penilaian di periode ini!"
                );
            }

            // Cek apakah sudah ada kriteria
            $kriteriaCount = KriteriaUtama::where('periode_id', $periodeId)->count();
            if ($kriteriaCount > 0) {
                Log::warning('Cannot restore - kriteria exists', [
                    'periode_id' => $periodeId,
                    'kriteria_count' => $kriteriaCount
                ]);
                throw new \RuntimeException(
                    "Periode ini sudah memiliki {$kriteriaCount} kriteria. Hapus terlebih dahulu sebelum restore."
                );
            }

            Log::info('Validation before restore passed', [
                'periode_id' => $periodeId
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Validation before restore failed: ' . $e->getMessage(), [
                'periode_id' => $periodeId
            ]);
            throw $e;
        }
    }

    /**
     * Validasi total bobot
     */
    public function validateTotalBobot(int $periodeId): bool
    {
        try {
            // Validasi periode exists
            $periode = Periode::find($periodeId);
            if (!$periode) {
                throw new \RuntimeException("Periode dengan ID {$periodeId} tidak ditemukan");
            }

            $totalBobot = KriteriaUtama::where('periode_id', $periodeId)
                ->where('is_active', true)
                ->sum('bobot_global');

            $totalPersen = round($totalBobot * 100, 2);

            Log::info('Total bobot calculated', [
                'periode_id' => $periodeId,
                'total_bobot' => $totalBobot,
                'total_persen' => $totalPersen
            ]);

            if (abs($totalBobot - 1.0) > 0.01) { // Toleransi 0.01
                throw new \RuntimeException(
                    "Total bobot kriteria harus 100% (saat ini: {$totalPersen}%)"
                );
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Validation total bobot failed: ' . $e->getMessage(), [
                'periode_id' => $periodeId
            ]);
            throw $e;
        }
    }

    /**
     * Get periode aktif
     */
    public function getPeriodeAktif(): ?Periode
    {
        try {
            $periodeAktif = Periode::where('is_active', true)
                ->where('status', 'aktif')
                ->first();

            if ($periodeAktif) {
                // Log::info('Active periode found', [
                //     'periode_id' => $periodeAktif->id,
                //     'nama' => $periodeAktif->nama_periode
                // ]);
            } else {
                Log::info('No active periode found');
            }

            return $periodeAktif;
        } catch (\Exception $e) {
            Log::error('Error getting active periode: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    /**
     * Get all periodes with pagination
     */
    public function getAllPeriodes(int $perPage = 10)
    {
        try {
            $periodes = Periode::latest('created_at')
                ->paginate($perPage);

            // Log::info('Periodes loaded', [
            //     'total' => $periodes->total(),
            //     'per_page' => $perPage,
            //     'current_page' => $periodes->currentPage()
            // ]);

            return $periodes;
        } catch (\Exception $e) {
            Log::error('Error loading periodes: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            throw new \RuntimeException('Gagal memuat data periode: ' . $e->getMessage());
        }
    }
}
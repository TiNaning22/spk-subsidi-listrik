<?php
// app/Services/PeriodeService.php

namespace App\Services;

use App\Models\Periode;
use App\Models\KriteriaUtama;
use App\Models\SubKriteria;
use App\Models\ParameterNilai;
use App\Models\Penilaian;
use Illuminate\Support\Facades\DB;

class PeriodeService
{
    /**
     * Buat periode baru dan nonaktifkan periode lama
     */
    public function createPeriodeBaru(array $data): Periode
    {
        return DB::transaction(function () use ($data) {
            // Nonaktifkan periode lama
            Periode::where('is_active', true)->update([
                'is_active' => false,
                'status' => 'selesai'
            ]);

            // Buat periode baru
            return Periode::create([
                'nama_periode' => $data['nama_periode'],
                'kode_periode' => $data['kode_periode'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'is_active' => true,
                'status' => 'aktif'
            ]);
        });
    }

    /**
     * Restore kriteria dari periode sebelumnya
     */
    public function restoreKriteriaFromPeriode(int $periodeTujuanId, int $periodeSumberId): void
    {
        DB::transaction(function () use ($periodeTujuanId, $periodeSumberId) {
            // Copy kriteria utama
            $kriteriaLama = KriteriaUtama::where('periode_id', $periodeSumberId)
                ->where('is_active', true)
                ->get();

            foreach ($kriteriaLama as $kriteria) {
                $kriteriaBaru = KriteriaUtama::create([
                    'periode_id' => $periodeTujuanId,
                    'kode_kriteria' => $kriteria->kode_kriteria,
                    'nama_kriteria' => $kriteria->nama_kriteria,
                    'bobot_global' => $kriteria->bobot_global,
                    'tipe' => $kriteria->tipe,
                    'is_active' => true
                ]);

                // Copy sub kriteria dan parameter
                $this->copySubKriteria($kriteria->id, $kriteriaBaru->id, $periodeTujuanId);
            }
        });
    }

    /**
     * Copy sub kriteria
     */
    private function copySubKriteria(int $kriteriaLamaId, int $kriteriaBaruId, int $periodeId): void
    {
        $subKriteriaLama = SubKriteria::where('kriteria_utama_id', $kriteriaLamaId)
            ->where('is_active', true)
            ->get();

        foreach ($subKriteriaLama as $subKriteria) {
            $subKriteriaBaru = SubKriteria::create([
                'periode_id' => $periodeId,
                'kriteria_utama_id' => $kriteriaBaruId,
                'kode_sub_kriteria' => $subKriteria->kode_sub_kriteria,
                'nama_sub_kriteria' => $subKriteria->nama_sub_kriteria,
                'bobot_lokal' => $subKriteria->bobot_lokal,
                'tipe' => $subKriteria->tipe,
                'is_active' => true
            ]);

            // Copy parameter nilai
            $this->copyParameterNilai($subKriteria->id, $subKriteriaBaru->id, $periodeId);
        }
    }

    /**
     * Copy parameter nilai
     */
    private function copyParameterNilai(int $subKriteriaLamaId, int $subKriteriaBaruId, int $periodeId): void
    {
        $parameterLama = ParameterNilai::where('sub_kriteria_id', $subKriteriaLamaId)
            ->orderBy('urutan')
            ->get();

        foreach ($parameterLama as $parameter) {
            ParameterNilai::create([
                'periode_id' => $periodeId,
                'sub_kriteria_id' => $subKriteriaBaruId,
                'deskripsi' => $parameter->deskripsi,
                'nilai_mentah' => $parameter->nilai_mentah,
                'urutan' => $parameter->urutan
            ]);
        }
    }

    /**
     * Preview kriteria dari periode tertentu
     */
    public function previewKriteriaPeriode(int $periodeId): array
    {
        return [
            'total_kriteria' => KriteriaUtama::where('periode_id', $periodeId)->count(),
            'total_sub_kriteria' => SubKriteria::where('periode_id', $periodeId)->count(),
            'total_parameter' => ParameterNilai::where('periode_id', $periodeId)->count(),
            'detail' => KriteriaUtama::with(['subKriterias.parameterNilais'])
                ->where('periode_id', $periodeId)
                ->where('is_active', true)
                ->get()
        ];
    }

    /**
     * Update bobot kriteria secara bulk
     */
    public function updateBobotBulk(int $periodeId, array $updates): void
    {
        DB::transaction(function () use ($periodeId, $updates) {
            foreach ($updates as $kriteriaId => $bobot) {
                KriteriaUtama::where('id', $kriteriaId)
                    ->where('periode_id', $periodeId)
                    ->update(['bobot_global' => $bobot]);
            }
        });
    }

    /**
     * Validasi sebelum restore
     */
    public function validateBeforeRestore(int $periodeId): bool
    {
        // Cek apakah sudah ada penilaian
        if (Penilaian::where('periode_id', $periodeId)->exists()) {
            throw new \Exception(
                'Tidak dapat restore kriteria karena sudah ada data penilaian di periode ini!'
            );
        }

        // Cek apakah sudah ada kriteria
        if (KriteriaUtama::where('periode_id', $periodeId)->exists()) {
            throw new \Exception(
                'Periode ini sudah memiliki kriteria. Hapus terlebih dahulu sebelum restore.'
            );
        }

        return true;
    }

    /**
     * Validasi total bobot
     */
    public function validateTotalBobot(int $periodeId): bool
    {
        $totalBobot = KriteriaUtama::where('periode_id', $periodeId)
            ->where('is_active', true)
            ->sum('bobot_global');

        if (abs($totalBobot - 1.0) > 0.01) { // Toleransi 0.01
            throw new \Exception(
                "Total bobot kriteria harus 100% (saat ini: " . ($totalBobot * 100) . "%)"
            );
        }

        return true;
    }

    /**
     * Get periode aktif
     */
    public function getPeriodeAktif(): ?Periode
    {
        return Periode::where('is_active', true)->first();
    }
}
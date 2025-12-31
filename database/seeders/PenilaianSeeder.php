<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Penilaian;
use App\Models\CalonPenerima;
use App\Models\SubKriteria;
use App\Models\ParameterNilai;
use App\Models\Periode;
use App\Models\User;
use Carbon\Carbon;

class PenilaianSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil periode aktif
        $periode = Periode::where('is_active', true)->first();
        if (!$periode) {
            $this->command->error('Tidak ada periode aktif!');
            return;
        }

        // Ambil semua sub kriteria aktif
        $subKriterias = SubKriteria::where('periode_id', $periode->id)
            ->where('is_active', true)
            ->get();

        if ($subKriterias->isEmpty()) {
            $this->command->error('Tidak ada sub kriteria aktif!');
            return;
        }

        // Ambil parameter nilai untuk semua sub kriteria sekaligus
        $subKriteriaIds = $subKriterias->pluck('id')->toArray();
        $allParameters = ParameterNilai::whereIn('sub_kriteria_id', $subKriteriaIds)
            ->get()
            ->groupBy('sub_kriteria_id');

        // AMBIL USER DENGAN ROLE SURVEYOR SAJA
        $surveyors = User::where('role', 'surveyor')
            ->where('is_active', true)
            ->get();

        // if ($surveyors->isEmpty()) {
        //     // Jika tidak ada surveyor, buat dummy surveyor
        //     $this->command->warn('Tidak ada user dengan role surveyor. Membuat dummy surveyor...');
            
        //     $surveyors = collect([
        //         User::create([
        //             'name' => 'Surveyor 1',
        //             'email' => 'surveyor1@bansos.test',
        //             'password' => bcrypt('password'),
        //             'role' => 'surveyor',
        //             'is_active' => true,
        //         ]),
        //         User::create([
        //             'name' => 'Surveyor 2',
        //             'email' => 'surveyor2@bansos.test',
        //             'password' => bcrypt('password'),
        //             'role' => 'surveyor',
        //             'is_active' => true,
        //         ]),
        //         User::create([
        //             'name' => 'Surveyor 3',
        //             'email' => 'surveyor3@bansos.test',
        //             'password' => bcrypt('password'),
        //             'role' => 'surveyor',
        //             'is_active' => true,
        //         ])
        //     ]);
            
        //     $this->command->info('✓ 3 dummy surveyor berhasil dibuat.');
        // }

        $this->command->info("Total surveyor tersedia: {$surveyors->count()}");

        // Ambil calon dengan status 'dinilai' saja
        $calons = CalonPenerima::where('periode_id', $periode->id)
            ->where('status', 'dinilai')
            ->get();

        if ($calons->isEmpty()) {
            $this->command->info('Tidak ada calon dengan status "dinilai".');
            return;
        }

        $totalPenilaian = 0;
        $this->command->info("Membuat penilaian untuk {$calons->count()} calon...");

        foreach ($calons as $index => $calon) {
            $penilaianData = [];
            
            // Assign surveyor untuk calon ini (satu calon bisa dinilai oleh surveyor berbeda)
            $assignedSurveyor = $surveyors->random();
            
            foreach ($subKriterias as $subKriteria) {
                // Ambil parameter nilai untuk sub kriteria ini dari grouped data
                $parameters = $allParameters->get($subKriteria->id);
                
                if (!$parameters || $parameters->isEmpty()) {
                    $this->command->warn("Tidak ada parameter untuk sub kriteria: {$subKriteria->nama_sub_kriteria}");
                    continue;
                }

                // Pilih parameter acak (dengan distribusi realistik)
                $parameter = $this->getRandomParameter($parameters, $subKriteria->kode_sub_kriteria);
                
                // Hitung nilai normalisasi berdasarkan tipe
                $nilaiNormalisasi = $this->calculateNormalization(
                    $parameter->nilai_mentah,
                    $subKriteria->tipe,
                    $parameters
                );
                
                $penilaianData[] = [
                    'periode_id' => $periode->id,
                    'calon_penerima_id' => $calon->id,
                    'sub_kriteria_id' => $subKriteria->id,
                    'parameter_nilai_id' => $parameter->id,
                    'user_id' => $assignedSurveyor->id, // Gunakan surveyor yang sudah di-assign
                    'nilai_normalisasi' => $nilaiNormalisasi,
                    'keterangan' => $this->generateKeterangan($subKriteria, $parameter, $assignedSurveyor),
                    'created_at' => Carbon::now()->subDays(rand(0, 30)),
                    'updated_at' => Carbon::now(),
                ];
                
                $totalPenilaian++;
            }
            
            // Insert penilaian untuk calon ini
            if (!empty($penilaianData)) {
                Penilaian::insert($penilaianData);
            }
            
            // Tampilkan progress setiap 20 calon
            if (($index + 1) % 20 === 0) {
                $this->command->info("Progress: " . ($index + 1) . "/{$calons->count()} calon dinilai");
            }
        }

        $this->command->info("✓ {$totalPenilaian} penilaian berhasil dibuat!");
        
        // Tampilkan statistik
        $this->showStatistics($periode->id);
    }

    /**
     * Pilih parameter dengan distribusi realistik
     */
    private function getRandomParameter($parameters, $kodeSubKriteria)
    {
        $parameterArray = $parameters->values()->toArray();
        
        // Berikan bobot berbeda berdasarkan kode sub kriteria
        $weights = $this->getWeights($kodeSubKriteria, count($parameterArray));
        
        // Pilih berdasarkan weighted random
        $rand = mt_rand() / mt_getrandmax();
        $cumulative = 0;
        
        foreach ($parameterArray as $index => $parameter) {
            $cumulative += $weights[$index];
            if ($rand <= $cumulative) {
                return (object) $parameter;
            }
        }
        
        return (object) end($parameterArray);
    }

    /**
     * Dapatkan bobot berdasarkan kode sub kriteria
     */
    private function getWeights($kodeSubKriteria, $count)
    {
        $defaultWeights = array_fill(0, $count, 1 / $count);
        
        $weightConfigs = [
            // Untuk kriteria buruk (skor tinggi) - lebih berat ke kondisi buruk
            'SK1-1' => [0.35, 0.25, 0.20, 0.15, 0.05], // Luas Lantai
            'SK1-2' => [0.40, 0.30, 0.20, 0.10],       // Sumber Air
            'SK1-3' => [0.40, 0.30, 0.20, 0.10],       // Fasilitas BAB
            'SK1-4' => [0.35, 0.30, 0.20, 0.15],       // Dinding
            'SK2-1' => [0.35, 0.25, 0.20, 0.15, 0.05], // Pendapatan
            'SK2-2' => [0.40, 0.30, 0.20, 0.10],       // Aset
            'SK2-3' => [0.10, 0.15, 0.25, 0.30, 0.20], // Pekerjaan
            'SK3-1' => [0.35, 0.25, 0.20, 0.15, 0.05], // Listrik
            'SK3-2' => [0.25, 0.25, 0.20, 0.20, 0.10], // Tanggungan
            'SK3-3' => [0.25, 0.25, 0.20, 0.20, 0.10], // Kelompok Rentan
        ];
        
        $weights = $weightConfigs[$kodeSubKriteria] ?? $defaultWeights;
        
        // Pastikan jumlah weights sesuai dengan jumlah parameter
        if (count($weights) > $count) {
            $weights = array_slice($weights, 0, $count);
        } elseif (count($weights) < $count) {
            $weights = array_pad($weights, $count, end($weights));
        }
        
        // Normalize weights
        $totalWeight = array_sum($weights);
        return array_map(fn($w) => $w / $totalWeight, $weights);
    }

    /**
     * Hitung nilai normalisasi
     */
    private function calculateNormalization($nilaiMentah, $tipe, $parameters)
    {
        // Ambil min dan max dari parameter yang tersedia
        $minNilai = $parameters->min('nilai_mentah');
        $maxNilai = $parameters->max('nilai_mentah');
        
        if ($maxNilai == $minNilai) {
            return 1.0000;
        }
        
        if (strtolower($tipe) === 'benefit') {
            $normalized = ($nilaiMentah - $minNilai) / ($maxNilai - $minNilai);
        } else { // cost
            $normalized = ($maxNilai - $nilaiMentah) / ($maxNilai - $minNilai);
        }
        
        return round($normalized, 4);
    }

    /**
     * Generate keterangan penilaian
     */
    private function generateKeterangan($subKriteria, $parameter, $surveyor)
    {
        $templates = [
            "Hasil verifikasi lapangan sesuai data",
            "Telah dilakukan survey dan wawancara",
            "Kondisi sesuai dengan parameter yang ditetapkan",
            "Data valid berdasarkan dokumen yang diperiksa",
            "Hasil observasi langsung di lokasi",
            "Telah dikonfirmasi dengan RT/RW setempat"
        ];
        
        $template = $templates[array_rand($templates)];
        
        // Cast $parameter ke array jika perlu
        $parameterData = is_array($parameter) ? $parameter : (array) $parameter;
        $deskripsi = $parameterData['deskripsi'] ?? 'Tidak ada deskripsi';
        
        return "{$template}. {$subKriteria->nama_sub_kriteria}: {$deskripsi}. Surveyor: {$surveyor->name}";
    }

    /**
     * Tampilkan statistik penilaian
     */
    private function showStatistics($periodeId): void
    {
        $totalPenilaian = Penilaian::where('periode_id', $periodeId)->count();
        $calonDinilai = CalonPenerima::where('periode_id', $periodeId)
            ->where('status', 'dinilai')
            ->count();
        
        $subKriteriaCount = SubKriteria::where('periode_id', $periodeId)
            ->where('is_active', true)
            ->count();
        
        $expectedTotal = $calonDinilai * $subKriteriaCount;
        
        // Statistik surveyor
        $surveyorStats = DB::table('penilaians')
            ->join('users', 'penilaians.user_id', '=', 'users.id')
            ->where('penilaians.periode_id', $periodeId)
            ->where('users.role', 'surveyor')
            ->select('users.name', DB::raw('COUNT(*) as total_penilaian'))
            ->groupBy('users.id', 'users.name')
            ->get();
        
        $this->command->info("\nSTATISTIK PENILAIAN:");
        $this->command->info("========================");
        $this->command->info("Total Penilaian: {$totalPenilaian}");
        $this->command->info("Calon Dinilai: {$calonDinilai}");
        $this->command->info("Sub Kriteria Aktif: {$subKriteriaCount}");
        $this->command->info("Expected Total: {$expectedTotal}");
        
        if ($expectedTotal > 0) {
            $completionRate = round(($totalPenilaian / $expectedTotal) * 100, 2);
            $this->command->info("Completion Rate: {$completionRate}%");
        }
        
        $this->command->info("\n👥 STATISTIK SURVEYOR:");
        $this->command->info("------------------------");
        foreach ($surveyorStats as $stat) {
            $this->command->info("- {$stat->name}: {$stat->total_penilaian} penilaian");
        }
        
        $this->command->info("========================");
        
        // Tampilkan sample penilaian
        if ($totalPenilaian > 0) {
            $this->command->info("\nSAMPLE PENILAIAN:");
            
            // Ambil 1 calon acak dengan penilaiannya
            $sampleCalon = CalonPenerima::where('periode_id', $periodeId)
                ->where('status', 'dinilai')
                ->withCount('penilaian')
                ->having('penilaian_count', '>', 0)
                ->inRandomOrder()
                ->first();
            
            if ($sampleCalon) {
                $this->command->info("Calon: {$sampleCalon->nama_kepala_keluarga}");
                $this->command->info("No KK: {$sampleCalon->no_kk}");
                $this->command->info("Jumlah Penilaian: {$sampleCalon->penilaian_count}");
                
                // Ambil surveyor yang menilai calon ini
                $surveyorCalon = Penilaian::where('calon_penerima_id', $sampleCalon->id)
                    ->with('user')
                    ->first();
                
                if ($surveyorCalon && $surveyorCalon->user) {
                    $this->command->info("Surveyor: {$surveyorCalon->user->name}");
                }
                
                $this->command->info("\nDetail Penilaian:");
                
                // Ambil 3 penilaian acak
                $samplePenilaian = Penilaian::where('calon_penerima_id', $sampleCalon->id)
                    ->with(['subKriteria', 'parameterNilai'])
                    ->limit(3)
                    ->get();
                
                foreach ($samplePenilaian as $pen) {
                    $subKriteriaName = $pen->subKriteria->nama_sub_kriteria ?? 'N/A';
                    $parameterDesc = $pen->parameterNilai->deskripsi ?? 'N/A';
                    $this->command->info("  - {$subKriteriaName}: {$parameterDesc}");
                    $this->command->info("    Nilai Mentah: {$pen->parameterNilai->nilai_mentah}");
                    $this->command->info("    Normalisasi: {$pen->nilai_normalisasi}");
                    $this->command->info("    Tipe: {$pen->subKriteria->tipe}");
                }
            }
        }
    }
}
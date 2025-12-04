<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\CalonPenerima;
use App\Models\HasilPerhitungan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class DashboardService
{
    /**
     * Get statistics untuk Admin Dashboard
     */
    public function getAdminStatistics($periodeId)
    {
        try {
            // Total data yang sudah final (sudah dihitung)
            $totalFinal = HasilPerhitungan::where('periode_id', $periodeId)->count();
            
            // Jika belum ada hasil perhitungan, ambil dari calon penerima
            if ($totalFinal === 0) {
                $totalInput = CalonPenerima::where('periode_id', $periodeId)->count();
                $menungguVerifikasi = CalonPenerima::where('periode_id', $periodeId)
                    ->where('status', 'pending')
                    ->count();
                
                return [
                    'total_input' => $totalInput,
                    'layak_subsidi' => 0,
                    'menunggu_verifikasi' => $menungguVerifikasi,
                    'tidak_layak' => 0,
                    'persentase_layak' => 0,
                    'persentase_menunggu' => $totalInput > 0 ? round(($menungguVerifikasi / $totalInput) * 100, 1) : 0,
                    'persentase_tidak_layak' => 0,
                    'has_calculation' => false
                ];
            }

            // Jika sudah ada hasil perhitungan
            $layakSubsidi = HasilPerhitungan::where('periode_id', $periodeId)
                ->where('status_rekomendasi', 'Layak')
                ->count();
            
            $tidakLayak = HasilPerhitungan::where('periode_id', $periodeId)
                ->where('status_rekomendasi', 'Tidak Layak')
                ->count();
            
            // Menunggu = kandidat yang sudah dinilai tapi belum dihitung
            $menungguVerifikasi = CalonPenerima::where('periode_id', $periodeId)
                ->where('status', 'dinilai')
                ->whereNotIn('id', function($query) use ($periodeId) {
                    $query->select('calon_penerima_id')
                        ->from('hasil_perhitungans')
                        ->where('periode_id', $periodeId);
                })
                ->count();

            $totalInput = $totalFinal + $menungguVerifikasi;

            return [
                'total_input' => $totalInput,
                'layak_subsidi' => $layakSubsidi,
                'menunggu_verifikasi' => $menungguVerifikasi,
                'tidak_layak' => $tidakLayak,
                'persentase_layak' => $totalInput > 0 ? round(($layakSubsidi / $totalInput) * 100, 1) : 0,
                'persentase_menunggu' => $totalInput > 0 ? round(($menungguVerifikasi / $totalInput) * 100, 1) : 0,
                'persentase_tidak_layak' => $totalInput > 0 ? round(($tidakLayak / $totalInput) * 100, 1) : 0,
                'has_calculation' => true
            ];

        } catch (\Exception $e) {
            Log::error('Error getting admin statistics: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get statistics untuk Surveyor Dashboard
     * Bisa difilter berdasarkan surveyor jika ada kolom created_by
     */
    public function getSurveyorStatisticsOld($periodeId, $userId = null)
    {
        try {
            $query = CalonPenerima::where('periode_id', $periodeId);
            
            // Filter by surveyor jika ada kolom created_by atau user_id
            if ($userId && \Schema::hasColumn('calon_penerima', 'created_by')) {
                $query->where('created_by', $userId);
            }

            $totalInput = $query->count();

            // Cek apakah sudah ada hasil perhitungan
            $hasilQuery = HasilPerhitungan::where('periode_id', $periodeId);
            
            if ($userId && \Schema::hasColumn('calon_penerima', 'created_by')) {
                $hasilQuery->whereHas('calonPenerima', function($q) use ($userId) {
                    $q->where('created_by', $userId);
                });
            }

            $hasCalculation = $hasilQuery->exists();

            if (!$hasCalculation) {
                $menungguVerifikasi = (clone $query)->where('status', 'pending')->count();
                
                return [
                    'total_input' => $totalInput,
                    'layak_subsidi' => 0,
                    'menunggu_verifikasi' => $menungguVerifikasi,
                    'tidak_layak' => 0,
                    'persentase_layak' => 0,
                    'persentase_menunggu' => $totalInput > 0 ? round(($menungguVerifikasi / $totalInput) * 100, 1) : 0,
                    'persentase_tidak_layak' => 0,
                    'has_calculation' => false
                ];
            }

            $layakSubsidi = (clone $hasilQuery)->where('status_rekomendasi', 'Layak')->count();
            $tidakLayak = (clone $hasilQuery)->where('status_rekomendasi', 'Tidak Layak')->count();
            
            $menungguQuery = (clone $query)->where('status', 'dinilai')
                ->whereNotIn('id', function($subquery) use ($periodeId) {
                    $subquery->select('calon_penerima_id')
                        ->from('hasil_perhitungans')
                        ->where('periode_id', $periodeId);
                });
            
            $menungguVerifikasi = $menungguQuery->count();

            return [
                'total_input' => $totalInput,
                'layak_subsidi' => $layakSubsidi,
                'menunggu_verifikasi' => $menungguVerifikasi,
                'tidak_layak' => $tidakLayak,
                'persentase_layak' => $totalInput > 0 ? round(($layakSubsidi / $totalInput) * 100, 1) : 0,
                'persentase_menunggu' => $totalInput > 0 ? round(($menungguVerifikasi / $totalInput) * 100, 1) : 0,
                'persentase_tidak_layak' => $totalInput > 0 ? round(($tidakLayak / $totalInput) * 100, 1) : 0,
                'has_calculation' => true
            ];

        } catch (\Exception $e) {
            Log::error('Error getting surveyor statistics: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getSurveyorStatistics($periodeId, $userId = null)
    {
        try {
            $query = CalonPenerima::where('periode_id', $periodeId);
            
            // Filter by surveyor jika ada kolom created_by atau user_id
            if ($userId && \Schema::hasColumn('calon_penerima', 'created_by')) {
                $query->where('created_by', $userId);
            }

            $totalInput = $query->count();

            // Hitung berdasarkan status
            $pending = (clone $query)->where('status', 'pending')->count();
            $dinilai = (clone $query)->where('status', 'dinilai')->count();
            $final = (clone $query)->where('status', 'final')->count();

            // Cek apakah sudah ada hasil perhitungan
            $hasilQuery = HasilPerhitungan::where('periode_id', $periodeId);
            
            if ($userId && \Schema::hasColumn('calon_penerima', 'created_by')) {
                $hasilQuery->whereHas('calonPenerima', function($q) use ($userId) {
                    $q->where('created_by', $userId);
                });
            }

            $hasCalculation = $hasilQuery->exists();

            if (!$hasCalculation) {
                // Belum ada perhitungan, semua masih berdasarkan status di calon penerima
                return [
                    'total_input' => $totalInput,
                    'layak_subsidi' => 0,
                    'dinilai' => $dinilai, // Tambahkan status dinilai
                    'menunggu_verifikasi' => $pending, // Pending = menunggu verifikasi
                    'tidak_layak' => 0,
                    'final' => $final, // Tambahkan status final
                    'persentase_layak' => 0,
                    'persentase_dinilai' => $totalInput > 0 ? round(($dinilai / $totalInput) * 100, 1) : 0, // Tambahkan persentase dinilai
                    'persentase_menunggu' => $totalInput > 0 ? round(($pending / $totalInput) * 100, 1) : 0,
                    'persentase_tidak_layak' => 0,
                    'persentase_final' => $totalInput > 0 ? round(($final / $totalInput) * 100, 1) : 0, // Tambahkan persentase final
                    'has_calculation' => false
                ];
            }

            // Jika sudah ada hasil perhitungan
            $layakSubsidi = (clone $hasilQuery)->where('status_rekomendasi', 'Layak')->count();
            $tidakLayak = (clone $hasilQuery)->where('status_rekomendasi', 'Tidak Layak')->count();
            
            // Data yang sudah dinilai tapi belum dihitung (status dinilai tapi belum ada di hasil perhitungan)
            $dinilaiBelumHitung = (clone $query)
                ->where('status', 'dinilai')
                ->whereNotIn('id', function($subquery) use ($periodeId) {
                    $subquery->select('calon_penerima_id')
                        ->from('hasil_perhitungans')
                        ->where('periode_id', $periodeId);
                })
                ->count();

            // Data pending (menunggu verifikasi/penilaian)
            $pending = (clone $query)->where('status', 'pending')->count();
            
            // Data final (sudah selesai)
            $final = (clone $query)->where('status', 'final')->count();

            return [
                'total_input' => $totalInput,
                'layak_subsidi' => $layakSubsidi,
                'dinilai' => $dinilaiBelumHitung, // Data yang sudah dinilai tapi belum dihitung
                'menunggu_verifikasi' => $pending, // Data yang masih pending
                'tidak_layak' => $tidakLayak,
                'final' => $final, // Data yang sudah final
                'persentase_layak' => $totalInput > 0 ? round(($layakSubsidi / $totalInput) * 100, 1) : 0,
                'persentase_dinilai' => $totalInput > 0 ? round(($dinilaiBelumHitung / $totalInput) * 100, 1) : 0,
                'persentase_menunggu' => $totalInput > 0 ? round(($pending / $totalInput) * 100, 1) : 0,
                'persentase_tidak_layak' => $totalInput > 0 ? round(($tidakLayak / $totalInput) * 100, 1) : 0,
                'persentase_final' => $totalInput > 0 ? round(($final / $totalInput) * 100, 1) : 0,
                'has_calculation' => true
            ];

        } catch (\Exception $e) {
            Log::error('Error getting surveyor statistics: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get data untuk chart (pie/donut chart)
     */
    public function getChartDataOld($periodeId, $userId = null)
    {
        try {
            $stats = $userId 
                ? $this->getSurveyorStatistics($periodeId, $userId)
                : $this->getAdminStatistics($periodeId);

            return [
                'labels' => ['Layak', 'Sedang Dinilai', 'Menunggu', 'Tidak Layak'],
                'data' => [
                    $stats['layak_subsidi'],
                    $stats['dinilai'],
                    $stats['menunggu_verifikasi'],
                    $stats['tidak_layak']
                ],
                'percentages' => [
                    $stats['persentase_layak'],
                    $stats['persentase_dinilai'],
                    $stats['persentase_menunggu'],
                    $stats['persentase_tidak_layak']
                ],
                'colors' => ['#14a2ba', '#f59e0b', '#ef4444'],
                'total' => $stats['total_input']
            ];

        } catch (\Exception $e) {
            Log::error('Error getting chart data: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get data untuk chart (pie/donut chart)
     */
    public function getChartData($periodeId, $userId = null)
    {
        try {
            $stats = $userId 
                ? $this->getSurveyorStatistics($periodeId, $userId)
                : $this->getAdminStatistics($periodeId);

            // Handle untuk admin vs surveyor yang memiliki struktur berbeda
            if ($userId) {
                // Untuk surveyor - ada 4 kategori
                return [
                    'labels' => ['Layak', 'Dinilai', 'Menunggu', 'Tidak Layak'],
                    'data' => [
                        $stats['layak_subsidi'] ?? 0,
                        $stats['dinilai'] ?? 0,
                        $stats['menunggu_verifikasi'] ?? 0,
                        $stats['tidak_layak'] ?? 0
                    ],
                    'percentages' => [
                        $stats['persentase_layak'] ?? 0,
                        $stats['persentase_dinilai'] ?? 0,
                        $stats['persentase_menunggu'] ?? 0,
                        $stats['persentase_tidak_layak'] ?? 0
                    ],
                    'colors' => ['#14a2ba', '#3b82f6', '#f59e0b', '#ef4444'],
                    'total' => $stats['total_input'] ?? 0
                ];
            } else {
                // Untuk admin - 3 kategori
                return [
                    'labels' => ['Layak', 'Menunggu', 'Tidak Layak'],
                    'data' => [
                        $stats['layak_subsidi'] ?? 0,
                        $stats['menunggu_verifikasi'] ?? 0,
                        $stats['tidak_layak'] ?? 0
                    ],
                    'percentages' => [
                        $stats['persentase_layak'] ?? 0,
                        $stats['persentase_menunggu'] ?? 0,
                        $stats['persentase_tidak_layak'] ?? 0
                    ],
                    'colors' => ['#14a2ba', '#f59e0b', '#ef4444'],
                    'total' => $stats['total_input'] ?? 0
                ];
            }

        } catch (\Exception $e) {
            Log::error('Error getting chart data: ' . $e->getMessage());
            
            // Return empty chart data
            return $userId 
                ? [
                    'labels' => ['Layak', 'Dinilai', 'Menunggu', 'Tidak Layak'],
                    'data' => [0, 0, 0, 0],
                    'percentages' => [0, 0, 0, 0],
                    'colors' => ['#14a2ba', '#3b82f6', '#f59e0b', '#ef4444'],
                    'total' => 0
                ]
                : [
                    'labels' => ['Layak', 'Menunggu', 'Tidak Layak'],
                    'data' => [0, 0, 0],
                    'percentages' => [0, 0, 0],
                    'colors' => ['#14a2ba', '#f59e0b', '#ef4444'],
                    'total' => 0
                ];
        }
    }

    /**
     * Get recent data (5 terakhir)
     */
    public function getRecentData($periodeId, $limit = 5)
    {
        try {
            $recentData = CalonPenerima::where('periode_id', $periodeId)
                ->with(['hasilPerhitungan' => function($query) use ($periodeId) {
                    $query->where('periode_id', $periodeId);
                }])
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get()
                ->map(function($item) {
                    return [
                        'id' => $item->id,
                        'no_id' => $item->no_kk ?? 'CP-' . str_pad($item->id, 6, '0', STR_PAD_LEFT),
                        'nama' => $item->nama_kepala_keluarga,
                        'alamat' => $item->alamat ?? '-',
                        'status' => $this->mapStatus($item),
                        'status_label' => $this->getStatusLabel($item),
                        'status_class' => $this->getStatusClass($item),
                        'tanggal_input' => $item->created_at->format('d M Y')
                    ];
                });

            return $recentData;

        } catch (\Exception $e) {
            Log::error('Error getting recent data: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get recent data by surveyor
     */
    public function getRecentDataBySurveyor($periodeId, $userId, $limit = 5)
    {
        try {
            $query = CalonPenerima::where('periode_id', $periodeId);
            
            if (\Schema::hasColumn('calon_penerima', 'created_by')) {
                $query->where('created_by', $userId);
            }

            $recentData = $query->with(['hasilPerhitungan' => function($query) use ($periodeId) {
                    $query->where('periode_id', $periodeId);
                }])
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get()
                ->map(function($item) {
                    return [
                        'id' => $item->id,
                        'no_id' => $item->no_kk ?? 'CP-' . str_pad($item->id, 6, '0', STR_PAD_LEFT),
                        'nama' => $item->nama_kepala_keluarga,
                        'alamat' => $item->alamat ?? '-',
                        'status' => $this->mapStatus($item),
                        'status_label' => $this->getStatusLabel($item),
                        'status_class' => $this->getStatusClass($item),
                        'tanggal_input' => $item->created_at->format('d M Y')
                    ];
                });

            return $recentData;

        } catch (\Exception $e) {
            Log::error('Error getting recent data by surveyor: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get monthly comparison (bulan ini vs bulan lalu)
     */
    public function getMonthlyComparisonOld()
    {
        try {
            $bulanIni = Carbon::now();
            $bulanLalu = Carbon::now()->subMonth();

            $totalBulanIni = CalonPenerima::whereYear('created_at', $bulanIni->year)
                ->whereMonth('created_at', $bulanIni->month)
                ->count();

            $totalBulanLalu = CalonPenerima::whereYear('created_at', $bulanLalu->year)
                ->whereMonth('created_at', $bulanLalu->month)
                ->count();

            $persentasePerubahan = 0;
            $isIncrease = true;

            if ($totalBulanLalu > 0) {
                $persentasePerubahan = round((($totalBulanIni - $totalBulanLalu) / $totalBulanLalu) * 100, 1);
                $isIncrease = $persentasePerubahan >= 0;
            } else if ($totalBulanIni > 0) {
                $persentasePerubahan = 100;
                $isIncrease = true;
            }

            return [
                'bulan_ini' => $totalBulanIni,
                'bulan_lalu' => $totalBulanLalu,
                'persentase_perubahan' => abs($persentasePerubahan),
                'is_increase' => $isIncrease,
                'label' => $isIncrease ? '↑' : '↓'
            ];

        } catch (\Exception $e) {
            Log::error('Error getting monthly comparison: ' . $e->getMessage());
            return [
                'bulan_ini' => 0,
                'bulan_lalu' => 0,
                'persentase_perubahan' => 0,
                'is_increase' => true,
                'label' => '↑'
            ];
        }
    }

    public function getMonthlyComparison($periodeId = null)
    {
        try {
            $bulanIni = Carbon::now();
            $bulanLalu = Carbon::now()->subMonth();

            // Query untuk calon penerima
            $queryCalonBulanIni = CalonPenerima::whereYear('created_at', $bulanIni->year)
                ->whereMonth('created_at', $bulanIni->month);
            
            $queryCalonBulanLalu = CalonPenerima::whereYear('created_at', $bulanLalu->year)
                ->whereMonth('created_at', $bulanLalu->month);

            // Filter berdasarkan periode jika ada
            if ($periodeId) {
                $queryCalonBulanIni->where('periode_id', $periodeId);
                $queryCalonBulanLalu->where('periode_id', $periodeId);
            }

            $totalBulanIni = $queryCalonBulanIni->count();
            $totalBulanLalu = $queryCalonBulanLalu->count();

            $persentasePerubahan = 0;
            $isIncrease = true;

            if ($totalBulanLalu > 0) {
                $persentasePerubahan = round((($totalBulanIni - $totalBulanLalu) / $totalBulanLalu) * 100, 1);
                $isIncrease = $persentasePerubahan >= 0;
            } else if ($totalBulanIni > 0) {
                $persentasePerubahan = 100;
                $isIncrease = true;
            }

            // Comparison untuk surveyor
            $surveyorBulanIni = \App\Models\User::where('role', 'surveyor')
                ->where('is_active', true)
                ->whereYear('created_at', $bulanIni->year)
                ->whereMonth('created_at', $bulanIni->month)
                ->count();

            $surveyorBulanLalu = \App\Models\User::where('role', 'surveyor')
                ->where('is_active', true)
                ->whereYear('created_at', $bulanLalu->year)
                ->whereMonth('created_at', $bulanLalu->month)
                ->count();

            $persentasePerubahanSurveyor = 0;
            $isIncreaseSurveyor = true;

            if ($surveyorBulanLalu > 0) {
                $persentasePerubahanSurveyor = round((($surveyorBulanIni - $surveyorBulanLalu) / $surveyorBulanLalu) * 100, 1);
                $isIncreaseSurveyor = $persentasePerubahanSurveyor >= 0;
            } else if ($surveyorBulanIni > 0) {
                $persentasePerubahanSurveyor = 100;
                $isIncreaseSurveyor = true;
            }

            return [
                // Data Penilaian Masuk
                'data_penilaian' => [
                    'bulan_ini' => $totalBulanIni,
                    'bulan_lalu' => $totalBulanLalu,
                    'persentase_perubahan' => abs($persentasePerubahan),
                    'is_increase' => $isIncrease,
                    'label' => $isIncrease ? '↑' : '↓'
                ],
                // Surveyor
                'surveyor' => [
                    'bulan_ini' => $surveyorBulanIni,
                    'bulan_lalu' => $surveyorBulanLalu,
                    'persentase_perubahan' => abs($persentasePerubahanSurveyor),
                    'is_increase' => $isIncreaseSurveyor,
                    'label' => $isIncreaseSurveyor ? '↑' : '↓'
                ],
                // Backward compatibility (default ke data penilaian)
                'bulan_ini' => $totalBulanIni,
                'bulan_lalu' => $totalBulanLalu,
                'persentase_perubahan' => abs($persentasePerubahan),
                'is_increase' => $isIncrease,
                'label' => $isIncrease ? '↑' : '↓'
            ];

        } catch (\Exception $e) {
            Log::error('Error getting monthly comparison: ' . $e->getMessage());
            return [
                'data_penilaian' => [
                    'bulan_ini' => 0,
                    'bulan_lalu' => 0,
                    'persentase_perubahan' => 0,
                    'is_increase' => true,
                    'label' => '↑'
                ],
                'surveyor' => [
                    'bulan_ini' => 0,
                    'bulan_lalu' => 0,
                    'persentase_perubahan' => 0,
                    'is_increase' => true,
                    'label' => '↑'
                ],
                'bulan_ini' => 0,
                'bulan_lalu' => 0,
                'persentase_perubahan' => 0,
                'is_increase' => true,
                'label' => '↑'
            ];
        }
    }

    /**
     * Map status kandidat
     */
    private function mapStatus($kandidat)
    {
        if ($kandidat->hasilPerhitungan) {
            return $kandidat->hasilPerhitungan->status_rekomendasi;
        }

        return match($kandidat->status) {
            'pending' => 'Menunggu',
            'dinilai' => 'Sedang Dinilai',
            'final' => 'Menunggu',
            default => 'Menunggu'
        };
    }

    /**
     * Get status label
     */
    private function getStatusLabel($kandidat)
    {
        $status = $this->mapStatus($kandidat);
        
        return match($status) {
            'Layak' => 'Layak',
            'Tidak Layak' => 'Tidak Layak',
            'Dinilai' => 'Dinilai',
            default => 'Menunggu'
        };
    }

    /**
     * Get status CSS class
     */
    private function getStatusClass($kandidat)
    {
        $status = $this->mapStatus($kandidat);
        
        return match($status) {
            'Layak' => 'bg-green-100 text-green-800',
            'Tidak Layak' => 'bg-red-100 text-red-800',
            'Dinilai' => 'bg-blue-100 text-blue-800',
            default => 'bg-amber-100 text-amber-800'
        };
    }

    /**
     * Get trend data untuk grafik timeline (opsional)
     */
    public function getTrendData($periodeId, $days = 7)
    {
        try {
            $trendData = [];
            $startDate = Carbon::now()->subDays($days);

            for ($i = 0; $i < $days; $i++) {
                $date = $startDate->copy()->addDays($i);
                
                $count = CalonPenerima::where('periode_id', $periodeId)
                    ->whereDate('created_at', $date->format('Y-m-d'))
                    ->count();

                $trendData[] = [
                    'date' => $date->format('d M'),
                    'count' => $count
                ];
            }

            return $trendData;

        } catch (\Exception $e) {
            Log::error('Error getting trend data: ' . $e->getMessage());
            return [];
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Periode;
use Illuminate\Http\Request;
use App\Services\PeriodeService;
use App\Services\DashboardService;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Services\SMARTCalculationService;

class DashboardController extends Controller
{
    protected $smartService;
    protected $periodeService;
    protected $dashboardService;

    public function __construct(
        SMARTCalculationService $smartService,
        PeriodeService $periodeService,
        DashboardService $dashboardService
    ) {
        $this->smartService = $smartService;
        $this->periodeService = $periodeService;
        $this->dashboardService = $dashboardService;
    }

    /**
     * Dashboard untuk Admin
     */
    public function adminDashboardOld(Request $request)
    {
        try {
            $periodeList = $this->periodeService->getAllPeriodes();
            
            // Ambil periode dari request atau gunakan aktif
            $periodeId = $request->get('periode');
            $periodeAktif = null;
            
            if ($periodeId) {
                $periodeAktif = Periode::find($periodeId);
            } else {
                $periodeAktif = $this->periodeService->getPeriodeAktif();
            }

            if (!$periodeAktif) {
                return view('dashboard.admin.index', [
                    'periodeAktif' => null,
                    'periodeList' => $periodeList,
                    'stats' => [
                        'total_input' => 0,
                        'layak_subsidi' => 0,
                        'menunggu_verifikasi' => 0,
                        'tidak_layak' => 0,
                        'persentase_layak' => 0,
                        'persentase_menunggu' => 0,
                        'persentase_tidak_layak' => 0
                    ],
                    'chartData' => [],
                    'recentData' => [],
                    'monthlyComparison' => []
                ]);
            }

            // Ambil statistik dashboard berdasarkan periode yang dipilih
            $stats = $this->dashboardService->getAdminStatistics($periodeAktif->id);
            
            // Ambil data untuk chart
            $chartData = $this->dashboardService->getChartData($periodeAktif->id);
            
            // Ambil data terbaru (5 terakhir)
            $recentData = $this->dashboardService->getRecentData($periodeAktif->id, 5);
            
            // Ambil perbandingan bulan ini vs bulan lalu
            $monthlyComparison = $this->dashboardService->getMonthlyComparison();

            return view('dashboard.admin.index', [
                'periodeAktif' => $periodeAktif,
                'periodeList' => $periodeList,
                'stats' => $stats,
                'chartData' => $chartData,
                'recentData' => $recentData,
                'monthlyComparison' => $monthlyComparison
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading admin dashboard: ' . $e->getMessage());
            
            return view('dashboard.admin.index')
                ->with('error', 'Terjadi kesalahan saat memuat dashboard');
        }
    }

    /**
     * Dashboard untuk Admin
     */
    public function adminDashboard(Request $request)
    {
        try {
            $periodeList = $this->periodeService->getAllPeriodes();
            
            // Ambil periode dari request atau gunakan aktif
            $periodeId = $request->get('periode');
            $periodeAktif = null;
            
            if ($periodeId) {
                $periodeAktif = Periode::find($periodeId);
            } else {
                $periodeAktif = $this->periodeService->getPeriodeAktif();
            }

            // Hitung total surveyor berdasarkan kolom role
            $totalSurveyor = \App\Models\User::where('role', 'surveyor')
                ->where('is_active', true)
                ->count();

            // Inisialisasi data default
            $defaultStats = [
                'total_input' => 0,
                'layak_subsidi' => 0,
                'menunggu_verifikasi' => 0,
                'tidak_layak' => 0,
                'persentase_layak' => 0,
                'persentase_menunggu' => 0,
                'persentase_tidak_layak' => 0,
                'has_calculation' => false,
                'total_surveyor' => $totalSurveyor
            ];
            
            $defaultChartData = [
                'labels' => ['Layak', 'Menunggu', 'Tidak Layak'],
                'data' => [0, 0, 0],
                'percentages' => [0, 0, 0],
                'colors' => ['#14a2ba', '#f59e0b', '#ef4444'],
                'total' => 0
            ];

            $stats = $defaultStats;
            $chartData = $defaultChartData;
            $recentData = [];
            $monthlyComparison = [];

            if ($periodeAktif) {
                $stats = $this->dashboardService->getAdminStatistics($periodeAktif->id);
                $stats['total_surveyor'] = $totalSurveyor;
                
                $chartData = $this->dashboardService->getChartData($periodeAktif->id);
                $recentData = $this->dashboardService->getRecentData($periodeAktif->id, 5);
                $monthlyComparison = $this->dashboardService->getMonthlyComparison($periodeAktif->id);
            } else {
                // Jika tidak ada periode aktif, tetap ambil comparison tanpa filter periode
                $monthlyComparison = $this->dashboardService->getMonthlyComparison();
            }

            return view('dashboard.admin.index', compact(
                'periodeAktif',
                'periodeList',
                'stats',
                'chartData',
                'recentData',
                'monthlyComparison'
            ));

        } catch (\Exception $e) {
            Log::error('Error loading admin dashboard: ' . $e->getMessage());
            
            $totalSurveyor = \App\Models\User::where('role', 'surveyor')
                ->where('is_active', true)
                ->count();
            
            return view('dashboard.admin.index', [
                'periodeAktif' => null,
                'periodeList' => $this->periodeService->getAllPeriodes() ?? [],
                'stats' => [
                    'total_input' => 0,
                    'layak_subsidi' => 0,
                    'menunggu_verifikasi' => 0,
                    'tidak_layak' => 0,
                    'persentase_layak' => 0,
                    'persentase_menunggu' => 0,
                    'persentase_tidak_layak' => 0,
                    'has_calculation' => false,
                    'total_surveyor' => $totalSurveyor
                ],
                'chartData' => [
                    'labels' => ['Layak', 'Menunggu', 'Tidak Layak'],
                    'data' => [0, 0, 0],
                    'percentages' => [0, 0, 0],
                    'colors' => ['#14a2ba', '#f59e0b', '#ef4444'],
                    'total' => 0
                ],
                'recentData' => [],
                'monthlyComparison' => [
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
                    ]
                ],
                'error' => 'Terjadi kesalahan saat memuat dashboard: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Dashboard untuk Surveyor
     */
    public function surveyorDashboard(Request $request)
    {
        try {
            $user = Auth::user();
            $periodeList = $this->periodeService->getAllPeriodes();
            
            // Ambil periode dari request atau gunakan aktif
            $periodeId = $request->get('periode');
            $periodeAktif = null;
            
            if ($periodeId) {
                $periodeAktif = Periode::find($periodeId);
            } else {
                $periodeAktif = $this->periodeService->getPeriodeAktif();
            }

            if (!$periodeAktif) {
                return view('dashboard.surveyor.index', [
                    'periodeAktif' => $periodeAktif,
                    'periodeList' => $periodeList,
                    'stats' => [
                        'total_input' => 0,
                        'layak_subsidi' => 0,
                        // 'dinilai' => 0,
                        'menunggu_verifikasi' => 0,
                        'tidak_layak' => 0,
                        'final' => 0,
                        'persentase_layak' => 0,
                        // 'persentase_dinilai' => 0,
                        'persentase_menunggu' => 0,
                        'persentase_tidak_layak' => 0,
                        'persentase_final' => 0,
                        'has_calculation' => false
                    ],
                    'chartData' => [
                        'labels' => ['Layak', 'Menunggu', 'Tidak Layak'],
                        'data' => [0, 0, 0, 0],
                        'percentages' => [0, 0, 0, 0],
                        'colors' => ['#14a2ba', '#3b82f6', '#f59e0b', '#ef4444'],
                        'total' => 0
                    ],
                    'recentData' => []
                ]);
            }

            // Ambil statistik untuk surveyor berdasarkan periode yang dipilih
            $stats = $this->dashboardService->getSurveyorStatistics($periodeAktif->id, $user->id);
            
            // Ambil data untuk chart dengan format yang benar untuk surveyor
            $chartData = $this->getChartDataForSurveyor($periodeAktif->id, $user->id);
            
            // Ambil data terbaru yang diinput surveyor
            $recentData = $this->dashboardService->getRecentDataBySurveyor($periodeAktif->id, $user->id, 5);
            
            // Ambil perbandingan bulan ini vs bulan lalu
            $monthlyComparison = $this->dashboardService->getMonthlyComparison();

            return view('dashboard.surveyor.index', [
                'periodeAktif' => $periodeAktif,
                'periodeList' => $periodeList,
                'stats' => $stats,
                'chartData' => $chartData,
                'recentData' => $recentData,
                'monthlyComparison' => $monthlyComparison
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading surveyor dashboard: ' . $e->getMessage());
            
            return view('dashboard.surveyor.index')
                ->with('error', 'Terjadi kesalahan saat memuat dashboard');
        }
    }

    /**
     * Get chart data khusus untuk surveyor (4 kategori)
     */
    private function getChartDataForSurveyor($periodeId, $userId)
    {
        $stats = $this->dashboardService->getSurveyorStatistics($periodeId, $userId);
        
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
    }

    /**
     * Get dashboard stats via AJAX
     */
    public function getStats(Request $request)
    {
        try {
            $periodeId = $request->get('periode_id');
            $periodeAktif = null;
            
            if ($periodeId) {
                $periodeAktif = Periode::find($periodeId);
            } else {
                $periodeAktif = $this->periodeService->getPeriodeAktif();
            }

            if (!$periodeAktif) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada periode aktif'
                ], 404);
            }

            $user = Auth::user();
            $stats = $user->hasRole('admin') 
                ? $this->dashboardService->getAdminStatistics($periodeAktif->id)
                : $this->dashboardService->getSurveyorStatistics($periodeAktif->id, $user->id);

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting dashboard stats: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan'
            ], 500);
        }
    }

    /**
     * Get chart data via AJAX
     */
    public function getChartData(Request $request)
    {
        try {
            $periodeId = $request->get('periode_id');
            $periodeAktif = null;
            
            if ($periodeId) {
                $periodeAktif = Periode::find($periodeId);
            } else {
                $periodeAktif = $this->periodeService->getPeriodeAktif();
            }

            if (!$periodeAktif) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada periode aktif'
                ], 404);
            }

            $user = Auth::user();
            $userId = $user->hasRole('surveyor') ? $user->id : null;
            
            if ($userId) {
                $chartData = $this->getChartDataForSurveyor($periodeAktif->id, $userId);
            } else {
                $chartData = $this->dashboardService->getChartData($periodeAktif->id);
            }

            return response()->json([
                'success' => true,
                'data' => $chartData
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting chart data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan'
            ], 500);
        }
    }
}
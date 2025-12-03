<?php

namespace App\Http\Controllers;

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
    public function adminDashboard()
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return view('dashboard.admin.index', [
                    'periodeAktif' => null,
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

            // Ambil statistik dashboard
            $stats = $this->dashboardService->getAdminStatistics($periodeAktif->id);
            
            // Ambil data untuk chart
            $chartData = $this->dashboardService->getChartData($periodeAktif->id);
            
            // Ambil data terbaru (5 terakhir)
            $recentData = $this->dashboardService->getRecentData($periodeAktif->id, 5);
            
            // Ambil perbandingan bulan ini vs bulan lalu
            $monthlyComparison = $this->dashboardService->getMonthlyComparison();

            return view('dashboard.admin.index', [
                'periodeAktif' => $periodeAktif,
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
     * Dashboard untuk Surveyor
     */
    public function surveyorDashboard()
    {
        try {
            $user = Auth::user();
            $periodeAktif = $this->periodeService->getPeriodeAktif();
            $periodeList = $this->periodeService->getAllPeriodes();

            if (!$periodeAktif) {
                return view('dashboard.surveyor.index', [
                    'periodeAktif' => $periodeAktif,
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
                    'recentData' => [
                        'no_id' => 0,
                        'nama' => '',
                    ]
                ]);
            }

            // Ambil statistik untuk surveyor (bisa difilter berdasarkan user_id jika ada)
            $stats = $this->dashboardService->getSurveyorStatistics($periodeAktif->id, $user->id);
            
            // Ambil data untuk chart
            $chartData = $this->dashboardService->getChartData($periodeAktif->id, $user->id);
            
            // Ambil data terbaru yang diinput surveyor
            $recentData = $this->dashboardService->getRecentData($periodeAktif->id, $user->id, 5);

            return view('dashboard.surveyor.index', [
                'periodeAktif' => $periodeAktif,
                'periodeList' => $periodeList,
                'stats' => $stats,
                'chartData' => $chartData,
                'recentData' => $recentData
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading surveyor dashboard: ' . $e->getMessage());
            
            return view('dashboard.surveyor.index')
                ->with('error', 'Terjadi kesalahan saat memuat dashboard');
        }
    }

    public function surveyorDashboardOld(Request $request)
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();
            $periodeList = $this->periodeService->getAllPeriodes();
            
            // Ambil periode dari request jika ada
            $periodeId = $request->get('periode');
            if ($periodeId) {
                $periodeAktif = Periode::find($periodeId);
            }

            if (!$periodeAktif) {
                return view('dashboard.surveyor.index', [
                    'periodeAktif' => null,
                    'periodeList' => $periodeList,
                    'stats' => [
                        'total_input' => 0,
                        'layak_subsidi' => 0,
                        'tidak_layak' => 0,
                        'pending' => 0,
                        'dinilai' => 0,
                        'persentase_layak' => 0,
                        'persentase_tidak_layak' => 0,
                        'persentase_pending' => 0,
                        'persentase_dinilai' => 0
                    ],
                    'chartData' => [],
                    'recentData' => []
                ]);
            }

            // Ambil statistik berdasarkan periode
            $stats = $this->dashboardService->getAdminStatistics($periodeAktif->id);
            
            // Ambil data chart
            $chartData = $this->dashboardService->getChartData($periodeAktif->id);
            
            // Ambil data terbaru
            $recentData = $this->dashboardService->getRecentData($periodeAktif->id, 5);
            
            // Ambil comparison data
            $monthlyComparison = $this->dashboardService->getMonthlyComparison($periodeAktif->id);

            return view('dashboard.surveyor.index', [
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
     * Get dashboard stats via AJAX
     */
    public function getStats(Request $request)
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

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
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada periode aktif'
                ], 404);
            }

            $user = Auth::user();
            $userId = $user->hasRole('surveyor') ? $user->id : null;
            
            $chartData = $this->dashboardService->getChartData($periodeAktif->id, $userId);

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
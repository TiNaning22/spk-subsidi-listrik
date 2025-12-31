<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\PeriodeService;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\HasilPerhitunganExport;
use App\Services\SMARTCalculationService;

class HasilPerhitunganController extends Controller
{
    protected $smartService;
    protected $periodeService;

    public function __construct(
        SMARTCalculationService $smartService,
        PeriodeService $periodeService
    ) {
        $this->smartService = $smartService;
        $this->periodeService = $periodeService;
    }

    /**
     * Display hasil perhitungan SMART
     */
    public function indexOld(Request $request)
    {
        try {
            // $periodeList = $this->periodeService->getAllPeriodes();

            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return redirect()->route('periode.create')
                    ->with('warning', 'Tidak ada periode aktif.');
            }

            $perPage = $request->get('per_page', 20);
            $hasilPerhitungan = $this->smartService->getHasilPerhitungan(
                $periodeAktif->id, 
                true, 
                $perPage
            );

            return view('dashboard.admin.laporan.hasil-perhitungan', [
                // 'periodeList' => $periodeList,
                'hasilList' => $hasilPerhitungan['hasil'],
                'stats' => $hasilPerhitungan['stats'],
                'periodeAktif' => $hasilPerhitungan['periode']
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading hasil perhitungan: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memuat hasil perhitungan');
        }
    }

    public function index(Request $request)
    {
        try {
            $periodeList = $this->periodeService->getAllPeriodes();

            // Ambil periode dari dropdown
            $periodeId = $request->get('periode_id');

            if ($periodeId) {
                $periodeAktif = \App\Models\Periode::find($periodeId);

            } else {
                $periodeAktif = $this->periodeService->getPeriodeAktif();
            }

            if (!$periodeAktif) {
                return redirect()->route('periode.create')
                    ->with('warning', 'Tidak ada periode aktif.');
            }

            $perPage = $request->get('per_page', 20);

            $hasilPerhitungan = $this->smartService->getHasilPerhitungan(
                $periodeAktif->id,
                true,
                $perPage
            );

            return view('dashboard.admin.laporan.hasil-perhitungan', [
                'periodeList' => $periodeList,
                'hasilList' => $hasilPerhitungan['hasil'],
                'stats' => $hasilPerhitungan['stats'],
                'periodeAktif' => $periodeAktif
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading hasil perhitungan: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memuat hasil perhitungan');
        }
    }


    /**
     * Show detail perhitungan untuk kandidat
     */
    public function show($kandidatId)
    {
        try {
            $data = $this->smartService->getDetailPerhitungan($kandidatId);

            return view('dashboard.admin.hasil.detail', [
                'kandidat' => $data['kandidat'],
                'hasil' => $data['hasil'],
                'detailByKriteria' => $data['detail_by_kriteria'],
                'periodeAktif' => $data['periode']
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading detail perhitungan: ' . $e->getMessage());

            return redirect()->route('hasil.index')
                ->with('error', 'Terjadi kesalahan saat memuat detail perhitungan');
        }
    }

    /**
     * Trigger perhitungan SMART
     */
    public function calculate(Request $request)
    {
        try {
            Log::info('[SMART] Memulai proses perhitungan SMART');

            $periodeAktif = $this->periodeService->getPeriodeAktif();
            Log::info('[SMART] Hasil cek periode aktif', [
                'periode_aktif' => $periodeAktif ? $periodeAktif->id : null
            ]);

            if (!$periodeAktif) {
                Log::warning('[SMART] Tidak ada periode aktif ditemukan');

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tidak ada periode aktif'
                    ], 400);
                }

                return redirect()->back()
                    ->with('error', 'Tidak ada periode aktif');
            }

            // Validasi sebelum perhitungan
            Log::info('[SMART] Memulai validasi data sebelum perhitungan', [
                'periode_id' => $periodeAktif->id
            ]);

            $validation = $this->smartService->validateBeforeCalculation($periodeAktif->id);

            Log::info('[SMART] Hasil validasi', $validation);

            if (!$validation['valid']) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validasi gagal',
                        'errors' => $validation['errors']
                    ], 422);
                }

                return redirect()->back()
                    ->with('error', 'Validasi gagal')
                    ->with('validation_errors', $validation['errors']);
            }

            // Jalankan perhitungan
            Log::info('[SMART] Validasi berhasil. Memulai perhitungan SMART', [
                'periode_id' => $periodeAktif->id
            ]);

            $result = $this->smartService->calculateAllSMARTScores($periodeAktif->id);

            Log::info('[SMART] Perhitungan SMART selesai', [
                'total_kandidat' => $result['total_kandidat'],
                'periode' => $result['periode']->nama_periode
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Perhitungan SMART berhasil untuk {$result['total_kandidat']} kandidat",
                    'data' => [
                        'total_kandidat' => $result['total_kandidat'],
                        'periode' => $result['periode']->nama_periode
                    ]
                ], 200);
            }

            return redirect()->route('admin.master.penilaian')
                ->with('success', "Perhitungan SMART berhasil untuk {$result['total_kandidat']} kandidat");

        } catch (\Exception $e) {
            Log::error('[SMART] Error calculating SMART', [
                'error_message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }


    /**
     * Recalculate normalization
     */
    public function recalculateNormalization(Request $request)
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return redirect()->back()
                    ->with('error', 'Tidak ada periode aktif');
            }

            $result = $this->smartService->recalculateNormalization($periodeAktif->id);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Normalisasi berhasil diperbarui untuk {$result['total_updated']} penilaian",
                    'data' => $result
                ], 200);
            }

            return redirect()->back()
                ->with('success', "Normalisasi berhasil diperbarui untuk {$result['total_updated']} penilaian. Silakan lakukan perhitungan SMART ulang.");

        } catch (\Exception $e) {
            Log::error('Error recalculating normalization: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Check apakah ada data untuk export
     */
    public function checkData(Request $request)
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return response()->json([
                    'has_data' => false,
                    'message' => 'Tidak ada periode aktif. Silakan aktifkan periode terlebih dahulu.'
                ]);
            }

            $data = $this->smartService->getHasilPerhitungan($periodeAktif->id, false);
            $hasilPerhitungan = $data['hasil'];

            // Convert to collection if array
            if (is_array($hasilPerhitungan)) {
                $hasilPerhitungan = collect($hasilPerhitungan);
            }

            if ($hasilPerhitungan->isEmpty()) {
                return response()->json([
                    'has_data' => false,
                    'message' => 'Tidak ada data hasil perhitungan untuk periode ini. Silakan lakukan perhitungan terlebih dahulu.'
                ]);
            }

            return response()->json([
                'has_data' => true,
                'total_data' => $hasilPerhitungan->count()
            ]);

        } catch (\Exception $e) {
            Log::error('Error checking data: ' . $e->getMessage());
            
            return response()->json([
                'has_data' => false,
                'message' => 'Terjadi kesalahan saat memeriksa data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return back()->with('error', 'Tidak ada periode aktif. Silakan aktifkan periode terlebih dahulu.');
            }

            $data = $this->smartService->getHasilPerhitungan($periodeAktif->id, false);
            $hasilPerhitungan = $data['hasil'];

            // Convert to collection if array
            if (is_array($hasilPerhitungan)) {
                $hasilPerhitungan = collect($hasilPerhitungan);
            }

            if ($hasilPerhitungan->isEmpty()) {
                return back()->with('warning', 'Tidak ada data hasil perhitungan untuk periode ini. Silakan lakukan perhitungan terlebih dahulu.');
            }

            // Generate filename
            $filename = 'Hasil_Perhitungan_' . 
                        str_replace(' ', '_', $periodeAktif->nama_periode) . '_' . 
                        date('YmdHis') . '.xlsx';

            // Export menggunakan Laravel Excel
            return Excel::download(
                new HasilPerhitunganExport($hasilPerhitungan, $periodeAktif), 
                $filename
            );

        } catch (\Exception $e) {
            Log::error('Error exporting Excel: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Terjadi kesalahan saat export Excel: ' . $e->getMessage());
        }
    }

    public function exportPdf(Request $request)
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return back()->with('error', 'Tidak ada periode aktif. Silakan aktifkan periode terlebih dahulu.');
            }

            $data = $this->smartService->getHasilPerhitungan($periodeAktif->id, false);
            $hasilPerhitungan = $data['hasil'];

            // Convert to collection if array
            if (is_array($hasilPerhitungan)) {
                $hasilPerhitungan = collect($hasilPerhitungan);
            }

            if ($hasilPerhitungan->isEmpty()) {
                return back()->with('warning', 'Tidak ada data hasil perhitungan untuk periode ini. Silakan lakukan perhitungan terlebih dahulu.');
            }

            // Hitung statistik
            $stats = [
                'total_kandidat' => $hasilPerhitungan->count(),
                'layak' => $hasilPerhitungan->where('status_rekomendasi', 'Layak')->count(),
                'tidak_layak' => $hasilPerhitungan->where('status_rekomendasi', 'Tidak Layak')->count(),
                'rata_rata_skor' => $hasilPerhitungan->avg('skor_akhir_smart'),
            ];

            // Generate PDF
            $pdf = Pdf::loadView('pdf.hasil-perhitungan-pdf', [
                'hasilPerhitungan' => $hasilPerhitungan,
                'periode' => $periodeAktif,
                'stats' => $stats
            ]);

            // Set paper dan orientasi
            $pdf->setPaper('A4', 'landscape');

            // Generate filename
            $filename = 'Laporan_Hasil_' . 
                        str_replace(' ', '_', $periodeAktif->nama_periode) . '_' . 
                        date('YmdHis') . '.pdf';

            // Download PDF
            return $pdf->download($filename);

        } catch (\Exception $e) {
            Log::error('Error exporting PDF: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Terjadi kesalahan saat export PDF: ' . $e->getMessage());
        }
    }

}
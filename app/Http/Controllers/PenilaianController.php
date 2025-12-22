<?php

namespace App\Http\Controllers;

use App\Services\PenilaianService;
use App\Services\PeriodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PenilaianController extends Controller
{
    protected $penilaianService;
    protected $periodeService;

    public function __construct(
        PenilaianService $penilaianService,
        PeriodeService $periodeService
    ) {
        $this->penilaianService = $penilaianService;
        $this->periodeService = $periodeService;
    }

    /**
     * Display a listing of candidates in queue
     */
    public function index()
    {
        try {
            $data = $this->penilaianService->getKandidatList();
            
            $periodeAktif = $data['periode'];
            $kandidatData = $data['kandidat'];
            $stats = $data['stats'];
            $totalKandidat = $kandidatData->count();

            $kriteriaStructure = $this->penilaianService->getKriteriaStructure($periodeAktif->id);

            return view('dashboard.surveyor.penilaian.index', compact(
                'kandidatData', 
                'stats', 
                'totalKandidat',
                'kriteriaStructure',
                'periodeAktif'
            ));

        } catch (\Exception $e) {
            Log::error('Error loading kandidat list: ' . $e->getMessage());

            if ($e->getMessage() === 'Tidak ada periode aktif') {
                return redirect()->route('periode.create')
                    ->with('warning', 'Tidak ada periode aktif. Silakan buat periode terlebih dahulu.');
            }

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memuat data kandidat');
        }
    }

    /**
     * Show the form for assessing a candidate
     */
    public function create($id)
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return redirect()->route('periode.create')
                    ->with('warning', 'Tidak ada periode aktif.');
            }

            $kandidat = \App\Models\CalonPenerima::where('periode_id', $periodeAktif->id)
                ->findOrFail($id);
            
            // Cek apakah sudah dinilai
            if ($kandidat->penilaian()->exists() || $kandidat->status !== 'pending') {
                return redirect()
                    ->route('penilaian.show', $id)
                    ->with('info', 'Kandidat ini sudah dinilai. Anda dapat melihat hasilnya.');
            }

            $kriteriaData = $this->penilaianService->getKriteriaDataForForm($periodeAktif->id);

            return view('dashboard.surveyor.penilaian.penilaian', compact(
                'kandidat', 
                'kriteriaData',
                'periodeAktif'
            ));
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('Kandidat not found or not in active periode: ' . $id);
            
            return redirect()
                ->route('admin.master.penilaian')
                ->with('error', 'Kandidat tidak ditemukan atau bukan dari periode aktif');
                
        } catch (\Exception $e) {
            Log::error('Error loading penilaian form: ' . $e->getMessage());

            if ($e->getMessage() === 'Belum ada kriteria penilaian untuk periode ini') {
                return redirect()
                    ->route('admin.master.penilaian')
                    ->with('error', $e->getMessage() . '. Silakan tambahkan kriteria terlebih dahulu.');
            }

            return redirect()
                ->route('admin.master.penilaian')
                ->with('error', 'Terjadi kesalahan saat memuat form penilaian');
        }
    }

    /**
     * Store a newly created assessment
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'calon_penerima_id' => 'required|exists:calon_penerimas,id',
            'penilaian' => 'required|array',
            'penilaian.*.sub_kriteria_id' => 'required|exists:sub_kriterias,id',
            'penilaian.*.parameter_nilai_id' => 'required|exists:parameter_nilais,id',
            'penilaian.*.keterangan' => 'nullable|string|max:500',
        ], [
            'calon_penerima_id.required' => 'ID kandidat tidak valid',
            'calon_penerima_id.exists' => 'Kandidat tidak ditemukan',
            'penilaian.required' => 'Data penilaian harus diisi',
            'penilaian.array' => 'Format data penilaian tidak valid',
            'penilaian.*.sub_kriteria_id.required' => 'Sub kriteria harus dipilih',
            'penilaian.*.sub_kriteria_id.exists' => 'Sub kriteria tidak valid',
            'penilaian.*.parameter_nilai_id.required' => 'Parameter nilai harus dipilih',
            'penilaian.*.parameter_nilai_id.exists' => 'Parameter nilai tidak valid',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Terjadi kesalahan validasi data');
        }

        try {
            $result = $this->penilaianService->savePenilaian(
                $request->all(),
                auth()->id()
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Penilaian berhasil disimpan. Silakan lakukan perhitungan SMART untuk mendapatkan skor akhir.',
                    'redirect' => route('admin.master.penilaian'),
                    'data' => [
                        'kandidat_id' => $result['kandidat']->id,
                        'periode_id' => $result['periode']->id,
                        'total_penilaian' => $result['total_penilaian']
                    ]
                ], 200);
            }

            return redirect()->route('admin.master.penilaian')
                ->with('success', 'Penilaian berhasil disimpan. Silakan lakukan perhitungan SMART untuk mendapatkan skor akhir.');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Model not found: ' . $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan atau bukan dari periode aktif'
                ], 404);
            }

            return redirect()->back()
                ->with('error', 'Data tidak ditemukan atau bukan dari periode aktif')
                ->withInput();

        } catch (\Exception $e) {
            Log::error('Error saving penilaian: ' . $e->getMessage());

            $message = $e->getMessage() === 'Kandidat ini sudah dinilai sebelumnya'
                ? $e->getMessage()
                : 'Terjadi kesalahan saat menyimpan penilaian: ' . $e->getMessage();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message
                ], 500);
            }

            return redirect()->back()
                ->with('error', $message)
                ->withInput();
        }
    }

    /**
     * Display the specified assessment
     */
    public function showOld($id)
    {
        try {
            $data = $this->penilaianService->getPenilaianDetail($id);

            return view('dashboard.surveyor.penilaian.detail-penilaian-kandidat', [
                'kandidat' => $data['kandidat'],
                'penilaianByKriteria' => $data['penilaian_by_kriteria'],
                'periodeAktif' => $data['periode']
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Kandidat not found: ' . $id);

            return redirect()->route('admin.master.penilaian')
                ->with('error', 'Kandidat tidak ditemukan atau bukan dari periode aktif');

        } catch (\Exception $e) {
            Log::error('Error showing penilaian: ' . $e->getMessage());

            if ($e->getMessage() === 'Kandidat ini belum dinilai') {
                return redirect()->route('penilaian.create', $id)
                    ->with('info', 'Kandidat ini belum dinilai.');
            }

            return redirect()->route('admin.master.penilaian')
                ->with('error', 'Terjadi kesalahan saat memuat detail penilaian');
        }
    }

    public function show($id)
    {
        try {
            $data = $this->penilaianService->getPenilaianDetail($id);
            
            // Get periode aktif for additional context
            $periodeAktif = $data['periode'];
            
            // Get stats if needed by the view
            $kandidatData = \App\Models\CalonPenerima::where('periode_id', $periodeAktif->id)->get();
            $stats = [
                'belum_dinilai' => $kandidatData->where('status', 'pending')->count(),
                'sudah_dinilai' => $kandidatData->whereIn('status', ['dinilai', 'final'])->count(),
                'rata_skor' => 0
            ];

            // Get kriteria structure for the view
            $kriteriaStructure = $this->penilaianService->getKriteriaStructure($periodeAktif->id);

            return view('dashboard.surveyor.penilaian.detail-penilaian-kandidat', [
                'kandidat' => $data['kandidat'],
                'penilaianByKriteria' => $data['penilaian_by_kriteria'],
                'periodeAktif' => $periodeAktif,
                'stats' => $stats,
                'kriteriaStructure' => $kriteriaStructure  // Add this line
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Kandidat not found: ' . $id);

            return redirect()->route('admin.master.penilaian')
                ->with('error', 'Kandidat tidak ditemukan atau bukan dari periode aktif');

        } catch (\Exception $e) {
            Log::error('Error showing penilaian: ' . $e->getMessage());

            if ($e->getMessage() === 'Kandidat ini belum dinilai') {
                return redirect()->route('penilaian.create', $id)
                    ->with('info', 'Kandidat ini belum dinilai.');
            }

            return redirect()->route('admin.master.penilaian')
                ->with('error', 'Terjadi kesalahan saat memuat detail penilaian');
        }
    }
}
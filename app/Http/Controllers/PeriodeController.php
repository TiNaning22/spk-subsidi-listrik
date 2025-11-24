<?php
namespace App\Http\Controllers;

use App\Services\PeriodeService;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PeriodeController extends Controller
{
    protected $periodeService;

    public function __construct(PeriodeService $periodeService)
    {
        $this->periodeService = $periodeService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $periodes = Periode::latest()->paginate(10);
        $periodeAktif = $this->periodeService->getPeriodeAktif();

        return view('periode.index', compact('periodes', 'periodeAktif'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil periode terakhir untuk preview restore
        $periodeTerakhir = Periode::where('status', 'selesai')
            ->latest()
            ->first();

        $previewKriteria = null;
        if ($periodeTerakhir) {
            $previewKriteria = $this->periodeService->previewKriteriaPeriode($periodeTerakhir->id);
        }

        return view('periode.create', compact('periodeTerakhir', 'previewKriteria'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_periode' => 'required|string|max:50',
            'kode_periode' => 'required|string|max:20|unique:periodes',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'deskripsi' => 'nullable|string',
            'kriteria_option' => 'required|in:blank,restore_last',
        ]);

        try {
            // Buat periode baru
            $periodeBaru = $this->periodeService->createPeriodeBaru($validated);

            // Handle restore kriteria bila dipilih
            if ($validated['kriteria_option'] === 'restore_last') {

                $periodeTerakhir = Periode::where('status', 'selesai')
                    ->latest()
                    ->first();

                if ($periodeTerakhir) {
                    $this->periodeService->validateBeforeRestore($periodeBaru->id);

                    $this->periodeService->restoreKriteriaFromPeriode(
                        $periodeBaru->id,
                        $periodeTerakhir->id
                    );

                    $this->periodeService->validateTotalBobot($periodeBaru->id);
                }
            }

            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Periode berhasil dibuat!',
                    'data' => $periodeBaru
                ], 201);
            }

            return redirect()
                ->route('periode.index')
                ->with('success', 'Periode berhasil dibuat!');

        } catch (\Exception $e) {

            Log::error('Error creating periode: ' . $e->getMessage());

            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membuat periode.',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(Periode $periode)
    {
        $preview = $this->periodeService->previewKriteriaPeriode($periode->id);

        return view('periode.show', compact('periode', 'preview'));
    }

    /**
     * Update bobot kriteria
     */
    public function updateBobot(Request $request, Periode $periode)
    {
        $validated = $request->validate([
            'bobot' => 'required|array',
            'bobot.*' => 'required|numeric|min:0|max:1'
        ]);

        try {
            $this->periodeService->updateBobotBulk($periode->id, $validated['bobot']);
            $this->periodeService->validateTotalBobot($periode->id);

            return back()->with('success', 'Bobot kriteria berhasil diupdate!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * API: Preview kriteria untuk AJAX
     */
    public function apiPreview($periodeId)
    {
        try {
            $preview = $this->periodeService->previewKriteriaPeriode($periodeId);
            return response()->json($preview);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
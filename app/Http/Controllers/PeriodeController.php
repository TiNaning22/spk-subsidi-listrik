<?php
namespace App\Http\Controllers;

use App\Services\PeriodeService;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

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
        try {
            $periodes = Periode::latest()->get();
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            return view('dashboard.admin.periode', compact('periodes', 'periodeAktif'));
        } catch (\Exception $e) {
            Log::error('Error loading periode index: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors([
                'error' => 'Gagal memuat data periode. Silakan coba lagi.'
            ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function createOld()
    {
        try {
            $periodeTerakhir = Periode::where('status', 'selesai')
                ->latest()
                ->first();

            $previewKriteria = null;
            if ($periodeTerakhir) {
                try {
                    $previewKriteria = $this->periodeService->previewKriteriaPeriode($periodeTerakhir->id);
                } catch (\Exception $e) {
                    Log::warning('Failed to load preview kriteria: ' . $e->getMessage());
                    // Preview gagal tidak perlu menghentikan halaman
                }
            }

            return view('dashboard.admin.create.tambah-periode', compact('periodeTerakhir', 'previewKriteria'));
        } catch (\Exception $e) {
            Log::error('Error loading create periode form: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors([
                'error' => 'Gagal memuat form periode. Silakan coba lagi.'
            ]);
        }
    }

    public function create()
    {
        try {
            // ✅ Cari periode terakhir (tidak peduli status)
            // Urutkan berdasarkan created_at untuk mendapat periode terbaru
            $periodeTerakhir = Periode::latest('created_at')->first();
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            Log::info('Loading create form', [
                'periode_terakhir_found' => $periodeTerakhir ? true : false,
                'periode_terakhir_id' => $periodeTerakhir->id ?? null,
                'periode_terakhir_nama' => $periodeTerakhir->nama_periode ?? null,
                'periode_terakhir_status' => $periodeTerakhir->status ?? null
            ]);

            $previewKriteria = null;
            if ($periodeTerakhir) {
                try {
                    $previewKriteria = $this->periodeService->previewKriteriaPeriode($periodeTerakhir->id);
                    Log::info('Preview kriteria loaded', [
                        'total_kriteria' => $previewKriteria['total_kriteria'] ?? 0
                    ]);
                } catch (\Exception $e) {
                    Log::warning('Failed to load preview kriteria: ' . $e->getMessage());
                }
            } else {
                Log::warning('No previous periode found for restore preview');
            }

            return view('dashboard.admin.create.tambah-periode', compact('periodeTerakhir', 'previewKriteria', 'periodeAktif'));
        } catch (\Exception $e) {
            Log::error('Error loading create periode form: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors([
                'error' => 'Gagal memuat form periode. Silakan coba lagi.'
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validasi input
            $validated = $request->validate([
                'nama_periode' => 'required|string|max:50',
                'kode_periode' => 'required|string|max:20|unique:periodes',
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'required|date|after:tanggal_mulai',
                'deskripsi' => 'nullable|string|max:500',
                'kriteria_option' => 'required|in:blank,restore_last',
            ]);

            DB::beginTransaction();

            try {
                // Buat periode baru
                $periodeBaru = $this->periodeService->createPeriodeBaru($validated);

                if (!$periodeBaru) {
                    throw new \RuntimeException('Gagal membuat periode baru');
                }

                // Handle restore kriteria bila dipilih
                if ($validated['kriteria_option'] === 'restore_last') {
                    try {
                        $periodeTerakhir = Periode::where('status', 'selesai')
                            ->latest()
                            ->first();

                        if (!$periodeTerakhir) {
                            throw new \RuntimeException('Tidak ada periode sebelumnya untuk di-restore');
                        }

                        // Validasi sebelum restore
                        $this->periodeService->validateBeforeRestore($periodeBaru->id);

                        // Restore kriteria
                        $this->periodeService->restoreKriteriaFromPeriode(
                            $periodeBaru->id,
                            $periodeTerakhir->id
                        );

                        // Validasi total bobot
                        $this->periodeService->validateTotalBobot($periodeBaru->id);

                    } catch (\Exception $e) {
                        Log::error('Error restoring kriteria: ' . $e->getMessage());
                        throw new \RuntimeException('Gagal restore kriteria: ' . $e->getMessage());
                    }
                }

                DB::commit();

                Log::info('Periode created successfully', [
                    'periode_id' => $periodeBaru->id,
                    'nama' => $periodeBaru->nama_periode,
                    'kode' => $periodeBaru->kode_periode
                ]);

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
                DB::rollBack();
                throw $e;
            }

        } catch (ValidationException $e) {
            Log::warning('Validation failed when creating periode', [
                'errors' => $e->errors()
            ]);

            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $e->errors()
                ], 422);
            }

            return back()
                ->withInput()
                ->withErrors($e->errors());

        } catch (\RuntimeException $e) {
            Log::error('Runtime error creating periode: ' . $e->getMessage());

            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);

        } catch (\Exception $e) {
            Log::error('Unexpected error creating periode: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->except(['_token'])
            ]);

            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.',
                    'error' => config('app.debug') ? $e->getMessage() : null
                ], 500);
            }

            return back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan sistem. Silakan coba lagi.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Periode $periode)
    {
        try {
            if (!$periode) {
                throw new ModelNotFoundException('Periode tidak ditemukan');
            }

            $preview = null;
            try {
                $preview = $this->periodeService->previewKriteriaPeriode($periode->id);
            } catch (\Exception $e) {
                Log::warning('Failed to load preview for periode: ' . $e->getMessage(), [
                    'periode_id' => $periode->id
                ]);
                // Preview gagal tidak perlu menghentikan halaman
            }

            return view('periode.show', compact('periode', 'preview'));

        } catch (ModelNotFoundException $e) {
            Log::warning('Periode not found', ['message' => $e->getMessage()]);

            return redirect()
                ->route('periode.index')
                ->withErrors(['error' => 'Periode tidak ditemukan']);

        } catch (\Exception $e) {
            Log::error('Error displaying periode: ' . $e->getMessage(), [
                'periode_id' => $periode->id ?? null,
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors([
                'error' => 'Gagal menampilkan detail periode'
            ]);
        }
    }

    /**
     * Update bobot kriteria
     */
    public function updateBobot(Request $request, Periode $periode)
    {
        try {
            if (!$periode) {
                throw new ModelNotFoundException('Periode tidak ditemukan');
            }

            // Validasi input
            $validated = $request->validate([
                'bobot' => 'required|array',
                'bobot.*' => 'required|numeric|min:0|max:1'
            ]);

            DB::beginTransaction();

            try {
                // Update bobot
                $this->periodeService->updateBobotBulk($periode->id, $validated['bobot']);

                // Validasi total bobot
                $this->periodeService->validateTotalBobot($periode->id);

                DB::commit();

                Log::info('Bobot kriteria updated successfully', [
                    'periode_id' => $periode->id,
                    'total_kriteria' => count($validated['bobot'])
                ]);

                if ($request->wantsJson() || $request->expectsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Bobot kriteria berhasil diupdate!'
                    ]);
                }

                return back()->with('success', 'Bobot kriteria berhasil diupdate!');

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (ValidationException $e) {
            Log::warning('Validation failed when updating bobot', [
                'periode_id' => $periode->id ?? null,
                'errors' => $e->errors()
            ]);

            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $e->errors()
                ], 422);
            }

            return back()->withErrors($e->errors());

        } catch (ModelNotFoundException $e) {
            Log::warning('Periode not found for bobot update', [
                'message' => $e->getMessage()
            ]);

            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periode tidak ditemukan'
                ], 404);
            }

            return redirect()
                ->route('periode.index')
                ->withErrors(['error' => 'Periode tidak ditemukan']);

        } catch (\Exception $e) {
            Log::error('Error updating bobot: ' . $e->getMessage(), [
                'periode_id' => $periode->id ?? null,
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengupdate bobot kriteria',
                    'error' => config('app.debug') ? $e->getMessage() : null
                ], 500);
            }

            return back()->withErrors([
                'error' => 'Gagal mengupdate bobot kriteria: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * API: Preview kriteria untuk AJAX
     */
    public function apiPreview($periodeId)
    {
        try {
            // Validasi periode ID
            if (!is_numeric($periodeId) || $periodeId <= 0) {
                throw new \InvalidArgumentException('ID periode tidak valid');
            }

            // Cek apakah periode exists
            $periode = Periode::find($periodeId);
            if (!$periode) {
                throw new ModelNotFoundException('Periode tidak ditemukan');
            }

            $preview = $this->periodeService->previewKriteriaPeriode($periodeId);

            return response()->json([
                'success' => true,
                'data' => $preview
            ]);

        } catch (ModelNotFoundException $e) {
            Log::warning('Periode not found for preview', [
                'periode_id' => $periodeId
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Periode tidak ditemukan'
            ], 404);

        } catch (\InvalidArgumentException $e) {
            Log::warning('Invalid argument for preview', [
                'periode_id' => $periodeId,
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);

        } catch (\Exception $e) {
            Log::error('Error loading preview: ' . $e->getMessage(), [
                'periode_id' => $periodeId,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat preview kriteria',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}
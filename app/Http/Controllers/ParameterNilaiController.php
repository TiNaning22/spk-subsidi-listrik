<?php

namespace App\Http\Controllers;

use App\Models\SubKriteria;
use Illuminate\Http\Request;
use App\Models\ParameterNilai;
use App\Services\PeriodeService;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ParameterNilaiController extends Controller
{
    protected $periodeService;

    public function __construct(PeriodeService $periodeService)
    {
        $this->periodeService = $periodeService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            // ✅ AMBIL PERIODE AKTIF
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tidak ada periode aktif.',
                        'data' => []
                    ], 404);
                }

                return redirect()->route('periode.create')
                    ->with('warning', 'Tidak ada periode aktif. Silakan buat periode terlebih dahulu.');
            }

            if ($request->wantsJson()) {
                $parameterNilai = ParameterNilai::with([
                        'subKriteria:id,nama_sub_kriteria,kriteria_utama_id',
                        'subKriteria.kriteriaUtama:id,nama_kriteria'
                    ])
                    // ✅ FILTER BY PERIODE AKTIF
                    ->where('periode_id', $periodeAktif->id)
                    ->when($request->sub_kriteria_id, function ($query, $subKriteriaId) {
                        return $query->where('sub_kriteria_id', $subKriteriaId);
                    })
                    ->when($request->search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('deskripsi', 'like', "%{$search}%")
                                ->orWhere('nilai_mentah', 'like', "%{$search}%")
                                ->orWhereHas('subKriteria', function ($q) use ($search) {
                                    $q->where('nama_sub_kriteria', 'like', "%{$search}%");
                                });
                        });
                    })
                    ->orderBy('sub_kriteria_id')
                    ->orderBy('urutan')
                    ->paginate($request->input('per_page', 10))
                    ->withQueryString();

                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diambil',
                    'data' => $parameterNilai->items(),
                    'periode' => [
                        'id' => $periodeAktif->id,
                        'nama' => $periodeAktif->nama_periode,
                        'kode' => $periodeAktif->kode_periode,
                    ],
                    'meta' => [
                        'current_page' => $parameterNilai->currentPage(),
                        'last_page' => $parameterNilai->lastPage(),
                        'per_page' => $parameterNilai->perPage(),
                        'total' => $parameterNilai->total(),
                        'from' => $parameterNilai->firstItem(),
                        'to' => $parameterNilai->lastItem(),
                    ],
                    'links' => [
                        'first' => $parameterNilai->url(1),
                        'last' => $parameterNilai->url($parameterNilai->lastPage()),
                        'prev' => $parameterNilai->previousPageUrl(),
                        'next' => $parameterNilai->nextPageUrl(),
                    ]
                ], 200);
            }

            // For web view with pagination
            $perPage = $request->input('per_page', 10);
            
            $parameterNilai = ParameterNilai::with([
                    'subKriteria:id,nama_sub_kriteria,kriteria_utama_id',
                    'subKriteria.kriteriaUtama:id,nama_kriteria'
                ])
                // ✅ FILTER BY PERIODE AKTIF
                ->where('periode_id', $periodeAktif->id)
                ->when($request->sub_kriteria_id, function ($query, $subKriteriaId) {
                    return $query->where('sub_kriteria_id', $subKriteriaId);
                })
                ->when($request->search, function ($query, $search) {
                    return $query->where(function ($q) use ($search) {
                        $q->where('deskripsi', 'like', "%{$search}%")
                            ->orWhere('nilai_mentah', 'like', "%{$search}%")
                            ->orWhereHas('subKriteria', function ($q) use ($search) {
                                $q->where('nama_sub_kriteria', 'like', "%{$search}%");
                            });
                    });
                })
                ->orderBy('sub_kriteria_id')
                ->orderBy('urutan')
                ->paginate($perPage)
                ->withQueryString();
            
            // ✅ SUB KRITERIA LIST - HANYA PERIODE AKTIF
            $subKriteriaList = SubKriteria::with('kriteriaUtama:id,nama_kriteria')
                ->select('id', 'nama_sub_kriteria', 'kriteria_utama_id')
                ->where('periode_id', $periodeAktif->id)
                ->where('is_active', true)
                ->get();
            
            // ✅ STATISTIK - HANYA PERIODE AKTIF
            $statistics = DB::table('parameter_nilais')
                ->selectRaw('
                    COUNT(*) as total_parameter,
                    MIN(nilai_mentah) as min_nilai,
                    MAX(nilai_mentah) as max_nilai
                ')
                ->where('periode_id', $periodeAktif->id)
                ->first();
            
            // ✅ GROUP STATISTIK - HANYA PERIODE AKTIF
            $parameterPerSubKriteria = ParameterNilai::selectRaw('sub_kriteria_id, COUNT(*) as total')
                ->where('periode_id', $periodeAktif->id)
                ->groupBy('sub_kriteria_id')
                ->with('subKriteria:id,nama_sub_kriteria')
                ->get();

            // ✅ KIRIM PERIODE KE VIEW
            return view('dashboard.admin.parameter', compact(
                'parameterNilai',
                'subKriteriaList',
                'parameterPerSubKriteria',
                'periodeAktif'
            ))->with([
                'totalParameter' => $statistics->total_parameter ?? 0,
                'minNilai' => $statistics->min_nilai ?? 0,
                'maxNilai' => $statistics->max_nilai ?? 0,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching parameter nilai: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengambil data',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal mengambil data: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return redirect()->route('periode.create')
                    ->with('warning', 'Tidak ada periode aktif. Silakan buat periode terlebih dahulu.');
            }

            $subKriteriaList = SubKriteria::with('kriteriaUtama')
                ->where('periode_id', $periodeAktif->id)
                ->where('is_active', true)
                ->get();
            
            if ($subKriteriaList->isEmpty()) {
                return back()->with('warning', 'Tidak ada sub kriteria aktif di periode ini. Silakan tambahkan sub kriteria terlebih dahulu.');
            }

            return view('dashboard.admin.create.tambah-parameter', compact('subKriteriaList', 'periodeAktif'));
            
        } catch (\Exception $e) {
            Log::error('Error loading create form: ' . $e->getMessage());
            return back()->with('error', 'Gagal memuat form: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // ✅ AMBIL PERIODE AKTIF
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                $message = 'Tidak ada periode aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 400);
                }

                return back()->withErrors(['error' => $message])->withInput();
            }

            $validator = Validator::make($request->all(), [
                'sub_kriteria_id' => 'required|exists:sub_kriterias,id',
                'deskripsi' => 'required|string|max:255',
                'nilai_mentah' => 'required|integer|min:0|max:255',
                'urutan' => 'nullable|integer|min:0|max:255'
            ], [
                'sub_kriteria_id.required' => 'Sub kriteria wajib dipilih',
                'sub_kriteria_id.exists' => 'Sub kriteria tidak valid',
                'deskripsi.required' => 'Deskripsi parameter wajib diisi',
                'deskripsi.max' => 'Deskripsi parameter maksimal 255 karakter',
                'nilai_mentah.required' => 'Nilai mentah wajib diisi',
                'nilai_mentah.integer' => 'Nilai mentah harus berupa angka',
                'nilai_mentah.min' => 'Nilai mentah minimal 0',
                'nilai_mentah.max' => 'Nilai mentah maksimal 255',
                'urutan.integer' => 'Urutan harus berupa angka',
                'urutan.min' => 'Urutan minimal 0',
                'urutan.max' => 'Urutan maksimal 255'
            ]);

            if ($validator->fails()) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validasi gagal',
                        'errors' => $validator->errors()
                    ], 422);
                }

                return back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // ✅ VALIDASI: Sub kriteria harus dari periode aktif
            $subKriteria = SubKriteria::with('kriteriaUtama')
                ->where('id', $request->sub_kriteria_id)
                ->where('periode_id', $periodeAktif->id)
                ->first();

            if (!$subKriteria) {
                $message = 'Sub kriteria tidak valid atau bukan dari periode aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 422);
                }

                return back()
                    ->with('error', $message)
                    ->withInput();
            }

            // Validasi sub kriteria aktif
            if (!$subKriteria->is_active) {
                $message = 'Sub kriteria yang dipilih sedang tidak aktif';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 422);
                }

                return back()
                    ->with('error', $message)
                    ->withInput();
            }

            // ✅ URUTAN: Auto increment per sub kriteria & periode
            $urutan = $request->urutan;
            if ($urutan === null || $urutan === '') {
                $maxUrutan = ParameterNilai::where('sub_kriteria_id', $request->sub_kriteria_id)
                    ->where('periode_id', $periodeAktif->id)
                    ->max('urutan') ?? -1;
                $urutan = $maxUrutan + 1;
            }

            // ✅ VALIDASI: Duplikasi nilai mentah dalam sub kriteria & periode yang sama
            $existingNilai = ParameterNilai::where('sub_kriteria_id', $request->sub_kriteria_id)
                ->where('periode_id', $periodeAktif->id)
                ->where('nilai_mentah', $request->nilai_mentah)
                ->exists();

            if ($existingNilai) {
                $message = 'Nilai mentah ' . $request->nilai_mentah . ' sudah digunakan untuk sub kriteria ini di periode ini';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 422);
                }

                return back()
                    ->with('error', $message)
                    ->withInput();
            }

            // ✅ TAMBAHKAN PERIODE_ID
            $parameterNilai = ParameterNilai::create([
                'periode_id' => $periodeAktif->id,
                'sub_kriteria_id' => $request->sub_kriteria_id,
                'deskripsi' => $request->deskripsi,
                'nilai_mentah' => $request->nilai_mentah,
                'urutan' => $urutan
            ]);

            // Load relasi untuk response
            $parameterNilai->load('subKriteria.kriteriaUtama');

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Parameter nilai berhasil ditambahkan',
                    'data' => $parameterNilai,
                    'periode' => $periodeAktif
                ], 201);
            }

            return redirect()
                ->route('admin.parameter')
                ->with('success', 'Parameter nilai berhasil ditambahkan');
            
        } catch (\Exception $e) {
            Log::error('Error storing parameter nilai: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan data',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();
            $parameterNilai = ParameterNilai::with('subKriteria.kriteriaUtama')->findOrFail($id);

            // ✅ VALIDASI: Parameter harus dari periode aktif
            if ($parameterNilai->periode_id !== $periodeAktif->id) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Parameter ini bukan dari periode aktif saat ini'
                    ], 403);
                }
                
                return back()->with('warning', 'Parameter ini bukan dari periode aktif saat ini');
            }

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diambil',
                    'data' => $parameterNilai,
                    'periode' => $periodeAktif
                ], 200);
            }

            return view('dashboard.parameter-nilai.show', compact('parameterNilai', 'periodeAktif'));
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Parameter nilai not found: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Data tidak ditemukan');
            
        } catch (\Exception $e) {
            Log::error('Error showing parameter nilai: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengambil data',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal mengambil data: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return redirect()->route('periode.create')
                    ->with('warning', 'Tidak ada periode aktif. Silakan buat periode terlebih dahulu.');
            }

            $parameterNilai = ParameterNilai::with('subKriteria.kriteriaUtama')->findOrFail($id);
            
            // ✅ VALIDASI: Parameter harus dari periode aktif
            if ($parameterNilai->periode_id !== $periodeAktif->id) {
                return back()->with('warning', 'Tidak dapat mengedit parameter dari periode yang tidak aktif.');
            }

            $subKriteriaList = SubKriteria::with('kriteriaUtama')
                ->where('periode_id', $periodeAktif->id)
                ->where('is_active', true)
                ->get();
            
            return view('dashboard.parameter-nilai.edit', compact('parameterNilai', 'subKriteriaList', 'periodeAktif'));
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Parameter nilai not found: ' . $id);
            return back()->with('error', 'Data tidak ditemukan');
            
        } catch (\Exception $e) {
            Log::error('Error loading edit form: ' . $e->getMessage());
            return back()->with('error', 'Gagal memuat form: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                $message = 'Tidak ada periode aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 400);
                }

                return back()->withErrors(['error' => $message])->withInput();
            }

            $parameterNilai = ParameterNilai::findOrFail($id);

            // ✅ VALIDASI: Parameter harus dari periode aktif
            if ($parameterNilai->periode_id !== $periodeAktif->id) {
                $message = 'Tidak dapat mengedit parameter dari periode yang tidak aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 403);
                }

                return back()->withErrors(['error' => $message])->withInput();
            }

            $validator = Validator::make($request->all(), [
                'sub_kriteria_id' => 'required|exists:sub_kriterias,id',
                'deskripsi' => 'required|string|max:255',
                'nilai_mentah' => 'required|integer|min:0|max:255',
                'urutan' => 'nullable|integer|min:0|max:255'
            ], [
                'sub_kriteria_id.required' => 'Sub kriteria wajib dipilih',
                'sub_kriteria_id.exists' => 'Sub kriteria tidak valid',
                'deskripsi.required' => 'Deskripsi parameter wajib diisi',
                'deskripsi.max' => 'Deskripsi parameter maksimal 255 karakter',
                'nilai_mentah.required' => 'Nilai mentah wajib diisi',
                'nilai_mentah.integer' => 'Nilai mentah harus berupa angka',
                'nilai_mentah.min' => 'Nilai mentah minimal 0',
                'nilai_mentah.max' => 'Nilai mentah maksimal 255',
                'urutan.integer' => 'Urutan harus berupa angka',
                'urutan.min' => 'Urutan minimal 0',
                'urutan.max' => 'Urutan maksimal 255'
            ]);

            if ($validator->fails()) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validasi gagal',
                        'errors' => $validator->errors()
                    ], 422);
                }

                return back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // ✅ VALIDASI: Sub kriteria harus dari periode aktif
            $subKriteria = SubKriteria::with('kriteriaUtama')
                ->where('id', $request->sub_kriteria_id)
                ->where('periode_id', $periodeAktif->id)
                ->first();

            if (!$subKriteria) {
                $message = 'Sub kriteria tidak valid atau bukan dari periode aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 422);
                }

                return back()
                    ->with('error', $message)
                    ->withInput();
            }

            // Validasi sub kriteria aktif
            if (!$subKriteria->is_active) {
                $message = 'Sub kriteria yang dipilih sedang tidak aktif';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 422);
                }

                return back()
                    ->with('error', $message)
                    ->withInput();
            }

            // ✅ VALIDASI: Duplikasi nilai mentah dalam sub kriteria & periode yang sama (exclude current record)
            $existingNilai = ParameterNilai::where('sub_kriteria_id', $request->sub_kriteria_id)
                ->where('periode_id', $periodeAktif->id)
                ->where('nilai_mentah', $request->nilai_mentah)
                ->where('id', '!=', $id)
                ->exists();

            if ($existingNilai) {
                $message = 'Nilai mentah ' . $request->nilai_mentah . ' sudah digunakan untuk sub kriteria ini di periode ini';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 422);
                }

                return back()
                    ->with('error', $message)
                    ->withInput();
            }

            // Jika urutan tidak diisi, gunakan urutan lama
            $urutan = $request->urutan ?? $parameterNilai->urutan;

            $parameterNilai->update([
                'sub_kriteria_id' => $request->sub_kriteria_id,
                'deskripsi' => $request->deskripsi,
                'nilai_mentah' => $request->nilai_mentah,
                'urutan' => $urutan
            ]);

            // Load relasi untuk response
            $parameterNilai->load('subKriteria.kriteriaUtama');

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Parameter nilai berhasil diperbarui',
                    'data' => $parameterNilai->fresh(['subKriteria.kriteriaUtama']),
                    'periode' => $periodeAktif
                ], 200);
            }

            return redirect()
                ->route('dashboard.admin.parameter')
                ->with('success', 'Parameter nilai berhasil diperbarui');
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Parameter nilai not found: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Data tidak ditemukan');
            
        } catch (\Exception $e) {
            Log::error('Error updating parameter nilai: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui data',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        try {
            // ✅ AMBIL PERIODE AKTIF
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                $message = 'Tidak ada periode aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 400);
                }

                return back()->withErrors(['error' => $message]);
            }

            $parameterNilai = ParameterNilai::findOrFail($id);

            // ✅ VALIDASI: Parameter harus dari periode aktif
            if ($parameterNilai->periode_id !== $periodeAktif->id) {
                $message = 'Tidak dapat menghapus parameter dari periode yang tidak aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 403);
                }

                return back()->withErrors(['error' => $message]);
            }

            $parameterNilai->delete();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Parameter nilai berhasil dihapus',
                    'periode' => $periodeAktif
                ], 200);
            }

            return redirect()
                ->route('admin.parameter')
                ->with('success', 'Parameter nilai berhasil dihapus');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Parameter nilai not found: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Data tidak ditemukan');

        } catch (\Exception $e) {
            Log::error('Error deleting parameter nilai: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus data',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Get parameter nilai by sub kriteria
     */
    public function getBySubKriteria(Request $request, $subKriteriaId)
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada periode aktif.'
                ], 404);
            }

            $parameterNilai = ParameterNilai::where('sub_kriteria_id', $subKriteriaId)
                ->where('periode_id', $periodeAktif->id)
                ->orderBy('urutan')
                ->orderBy('nilai_mentah')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diambil',
                'data' => $parameterNilai,
                'periode' => $periodeAktif
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Error fetching parameter nilai by sub kriteria: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk update urutan
     */
    public function updateUrutan(Request $request)
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada periode aktif.'
                ], 400);
            }

            $validator = Validator::make($request->all(), [
                'items' => 'required|array',
                'items.*.id' => 'required|exists:parameter_nilais,id',
                'items.*.urutan' => 'required|integer|min:0|max:255'
            ], [
                'items.required' => 'Data items wajib diisi',
                'items.array' => 'Format data items tidak valid',
                'items.*.id.required' => 'ID parameter wajib diisi',
                'items.*.id.exists' => 'Parameter tidak ditemukan',
                'items.*.urutan.required' => 'Urutan wajib diisi',
                'items.*.urutan.integer' => 'Urutan harus berupa angka'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();
            
            foreach ($request->items as $item) {
                // ✅ VALIDASI: Pastikan parameter dari periode aktif
                $parameter = ParameterNilai::find($item['id']);
                if ($parameter && $parameter->periode_id === $periodeAktif->id) {
                    $parameter->update(['urutan' => $item['urutan']]);
                }
            }
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Urutan berhasil diperbarui',
                'periode' => $periodeAktif
            ], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating urutan: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui urutan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
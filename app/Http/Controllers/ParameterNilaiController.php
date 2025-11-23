<?php

namespace App\Http\Controllers;

use App\Models\ParameterNilai;
use App\Models\SubKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller;

class ParameterNilaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->wantsJson()) {
                $parameterNilai = ParameterNilai::with([
                        'subKriteria:id,nama_sub_kriteria,kriteria_utama_id',
                        'subKriteria.kriteriaUtama:id,nama_kriteria'
                    ])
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
                    ->withQueryString(); // Maintain query parameters in pagination links

                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diambil',
                    'data' => $parameterNilai->items(),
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
            
            // Optimized: Only select necessary columns
            $subKriteriaList = SubKriteria::with('kriteriaUtama:id,nama_kriteria')
                ->select('id', 'nama_sub_kriteria', 'kriteria_utama_id')
                ->where('is_active', true)
                ->get();
            
            // Optimized: Use single query for statistics
            $statistics = DB::table('parameter_nilais')
                ->selectRaw('
                    COUNT(*) as total_parameter,
                    MIN(nilai_mentah) as min_nilai,
                    MAX(nilai_mentah) as max_nilai
                ')
                ->first();
            
            // Optimized: Group statistics with proper selection
            $parameterPerSubKriteria = ParameterNilai::selectRaw('sub_kriteria_id, COUNT(*) as total')
                ->groupBy('sub_kriteria_id')
                ->with('subKriteria:id,nama_sub_kriteria')
                ->get();

            return view('dashboard.admin.parameter', compact(
                'parameterNilai',
                'subKriteriaList',
                'parameterPerSubKriteria'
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
            $subKriteriaList = SubKriteria::with('kriteriaUtama')
                ->where('is_active', true)
                ->get();
            
            if ($subKriteriaList->isEmpty()) {
                return back()->with('warning', 'Tidak ada sub kriteria aktif. Silakan tambahkan sub kriteria terlebih dahulu.');
            }

            return view('dashboard.admin.create.tambah-parameter', compact('subKriteriaList'));
            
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

            // Validasi sub kriteria aktif
            $subKriteria = SubKriteria::with('kriteriaUtama')->find($request->sub_kriteria_id);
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

            // Jika urutan tidak diisi, otomatis ambil urutan tertinggi + 1
            $urutan = $request->urutan;
            if ($urutan === null || $urutan === '') {
                $maxUrutan = ParameterNilai::where('sub_kriteria_id', $request->sub_kriteria_id)
                    ->max('urutan') ?? -1;
                $urutan = $maxUrutan + 1;
            }

            // Validasi duplikasi nilai mentah dalam sub kriteria yang sama
            $existingNilai = ParameterNilai::where('sub_kriteria_id', $request->sub_kriteria_id)
                ->where('nilai_mentah', $request->nilai_mentah)
                ->exists();

            if ($existingNilai) {
                $message = 'Nilai mentah ' . $request->nilai_mentah . ' sudah digunakan untuk sub kriteria ini';
                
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

            $parameterNilai = ParameterNilai::create([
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
                    'data' => $parameterNilai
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
            $parameterNilai = ParameterNilai::with('subKriteria.kriteriaUtama')->findOrFail($id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diambil',
                    'data' => $parameterNilai
                ], 200);
            }

            return view('dashboard.parameter-nilai.show', compact('parameterNilai'));
            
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
            $parameterNilai = ParameterNilai::with('subKriteria.kriteriaUtama')->findOrFail($id);
            $subKriteriaList = SubKriteria::with('kriteriaUtama')
                ->where('is_active', true)
                ->get();
            
            return view('dashboard.parameter-nilai.edit', compact('parameterNilai', 'subKriteriaList'));
            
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
            $parameterNilai = ParameterNilai::findOrFail($id);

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

            // Validasi sub kriteria aktif
            $subKriteria = SubKriteria::with('kriteriaUtama')->find($request->sub_kriteria_id);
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

            // Validasi duplikasi nilai mentah dalam sub kriteria yang sama (exclude current record)
            $existingNilai = ParameterNilai::where('sub_kriteria_id', $request->sub_kriteria_id)
                ->where('nilai_mentah', $request->nilai_mentah)
                ->where('id', '!=', $id)
                ->exists();

            if ($existingNilai) {
                $message = 'Nilai mentah ' . $request->nilai_mentah . ' sudah digunakan untuk sub kriteria ini';
                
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
                    'data' => $parameterNilai->fresh(['subKriteria.kriteriaUtama'])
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
            $parameterNilai = ParameterNilai::findOrFail($id);
            $parameterNilai->delete();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Parameter nilai berhasil dihapus'
                ], 200);
            }

            return redirect()
                ->route('parameter-nilai.index')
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
            $parameterNilai = ParameterNilai::where('sub_kriteria_id', $subKriteriaId)
                ->orderBy('urutan')
                ->orderBy('nilai_mentah')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diambil',
                'data' => $parameterNilai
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
                ParameterNilai::where('id', $item['id'])
                    ->update(['urutan' => $item['urutan']]);
            }
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Urutan berhasil diperbarui'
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
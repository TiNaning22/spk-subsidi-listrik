<?php

namespace App\Http\Controllers;

use App\Models\KriteriaUtama;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class KriteriaUtamaController extends Controller
{
        /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->wantsJson()) {
                $kriteria = KriteriaUtama::query()
                    ->when($request->is_active !== null, function ($query) use ($request) {
                        return $query->where('is_active', $request->is_active);
                    })
                    // ->when($request->tipe, function ($query, $tipe) {
                    //     return $query->where('tipe', $tipe);
                    // })
                    ->when($request->search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('kode_kriteria', 'like', "%{$search}%")
                                ->orWhere('nama_kriteria', 'like', "%{$search}%");
                        });
                    })
                    ->latest()
                    ->paginate($request->per_page ?? 10);

                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diambil',
                    'data' => $kriteria
                ], 200);
            }

            $kriteria = KriteriaUtama::latest()->get();
            
            // Hitung statistik
            $totalKriteria = KriteriaUtama::count();
            $totalActive = KriteriaUtama::where('is_active', true)->count();
            // $totalBenefit = KriteriaUtama::where('tipe', 'benefit')->count();
            // $totalCost = KriteriaUtama::where('tipe', 'cost')->count();
            $totalBobot = KriteriaUtama::where('is_active', true)->sum('bobot_global');

            return view('dashboard.admin.kriteria-utama', compact(
                'kriteria',
                'totalKriteria',
                'totalActive',
                // 'totalBenefit',
                // 'totalCost',
                'totalBobot'
            ));
            
        } catch (\Exception $e) {
            Log::error('Error fetching kriteria utama: ' . $e->getMessage());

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
            return view('dashboard.admin.create.tambah-kriteria');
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
                'kode_kriteria' => 'required|string|max:10|unique:kriteria_utamas,kode_kriteria',
                'nama_kriteria' => 'required|string|max:255',
                'bobot_global' => 'required|numeric|min:0|max:1',
                'tipe' => 'required|in:benefit,cost',
                'is_active' => 'boolean'
            ], [
                'kode_kriteria.required' => 'Kode kriteria wajib diisi',
                'kode_kriteria.unique' => 'Kode kriteria sudah digunakan',
                'nama_kriteria.required' => 'Nama kriteria wajib diisi',
                'bobot_global.required' => 'Bobot global wajib diisi',
                'bobot_global.min' => 'Bobot global minimal 0',
                'bobot_global.max' => 'Bobot global maksimal 1',
                'tipe.required' => 'Tipe kriteria wajib dipilih',
                'tipe.in' => 'Tipe kriteria harus benefit atau cost'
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

            // Validasi total bobot tidak melebihi 1 (100%)
            $totalBobotExisting = KriteriaUtama::where('is_active', true)->sum('bobot_global');
            $newBobot = $request->bobot_global;
            
            if (($totalBobotExisting + $newBobot) > 1) {
                $message = 'Total bobot global tidak boleh melebihi 1 (100%). Sisa bobot yang tersedia: ' . (1 - $totalBobotExisting);
                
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

            $kriteriaUtama = KriteriaUtama::create([
                'kode_kriteria' => $request->kode_kriteria,
                'nama_kriteria' => $request->nama_kriteria,
                'bobot_global' => $request->bobot_global,
                'tipe' => $request->tipe,
                'is_active' => $request->is_active ?? true
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kriteria utama berhasil ditambahkan',
                    'data' => $kriteriaUtama
                ], 201);
            }

            return redirect()
                ->route('admin.kriteria')
                ->with('success', 'Kriteria utama berhasil ditambahkan');
            
        } catch (\Exception $e) {
            Log::error('Error storing kriteria utama: ' . $e->getMessage());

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
            $kriteriaUtama = KriteriaUtama::findOrFail($id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diambil',
                    'data' => $kriteriaUtama
                ], 200);
            }

            return view('dashboard.kriteria-utama.show', compact('kriteriaUtama'));
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Kriteria utama not found: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Data tidak ditemukan');
            
        } catch (\Exception $e) {
            Log::error('Error showing kriteria utama: ' . $e->getMessage());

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
            $kriteriaUtama = KriteriaUtama::findOrFail($id);
            return view('dashboard.kriteria-utama.edit', compact('kriteriaUtama'));
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Kriteria utama not found: ' . $id);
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
            $kriteriaUtama = KriteriaUtama::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'kode_kriteria' => [
                    'required',
                    'string',
                    'max:10',
                    Rule::unique('kriteria_utamas', 'kode_kriteria')->ignore($id)
                ],
                'nama_kriteria' => 'required|string|max:255',
                'bobot_global' => 'required|numeric|min:0|max:1',
                'tipe' => 'required|in:benefit,cost',
                'is_active' => 'boolean'
            ], [
                'kode_kriteria.required' => 'Kode kriteria wajib diisi',
                'kode_kriteria.unique' => 'Kode kriteria sudah digunakan',
                'nama_kriteria.required' => 'Nama kriteria wajib diisi',
                'bobot_global.required' => 'Bobot global wajib diisi',
                'bobot_global.min' => 'Bobot global minimal 0',
                'bobot_global.max' => 'Bobot global maksimal 1',
                'tipe.required' => 'Tipe kriteria wajib dipilih',
                'tipe.in' => 'Tipe kriteria harus benefit atau cost'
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

            // Validasi total bobot tidak melebihi 1 (100%)
            $totalBobotExisting = KriteriaUtama::where('is_active', true)
                ->where('id', '!=', $id)
                ->sum('bobot_global');
            $newBobot = $request->bobot_global;
            
            if (($totalBobotExisting + $newBobot) > 1) {
                $message = 'Total bobot global tidak boleh melebihi 1 (100%). Sisa bobot yang tersedia: ' . (1 - $totalBobotExisting);
                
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

            $kriteriaUtama->update([
                'kode_kriteria' => $request->kode_kriteria,
                'nama_kriteria' => $request->nama_kriteria,
                'bobot_global' => $request->bobot_global,
                'tipe' => $request->tipe,
                'is_active' => $request->is_active ?? $kriteriaUtama->is_active
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kriteria utama berhasil diperbarui',
                    'data' => $kriteriaUtama->fresh()
                ], 200);
            }

            return redirect()
                ->route('kriteria-utama.index')
                ->with('success', 'Kriteria utama berhasil diperbarui');
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Kriteria utama not found: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Data tidak ditemukan');
            
        } catch (\Exception $e) {
            Log::error('Error updating kriteria utama: ' . $e->getMessage());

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
            $kriteriaUtama = KriteriaUtama::findOrFail($id);
            $kriteriaUtama->delete();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kriteria utama berhasil dihapus'
                ], 200);
            }

            return redirect()
                ->route('kriteria-utama.index')
                ->with('success', 'Kriteria utama berhasil dihapus');
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Kriteria utama not found: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Data tidak ditemukan');
            
        } catch (\Exception $e) {
            Log::error('Error deleting kriteria utama: ' . $e->getMessage());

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
     * Toggle status active/inactive
     */
    public function toggleStatus(Request $request, $id)
    {
        try {
            $kriteriaUtama = KriteriaUtama::findOrFail($id);
            
            // Jika akan dinonaktifkan, tidak perlu validasi bobot
            // Jika akan diaktifkan, validasi total bobot
            if (!$kriteriaUtama->is_active) {
                $totalBobotExisting = KriteriaUtama::where('is_active', true)->sum('bobot_global');
                
                if (($totalBobotExisting + $kriteriaUtama->bobot_global) > 1) {
                    $message = 'Tidak dapat mengaktifkan kriteria. Total bobot akan melebihi 1 (100%)';
                    
                    if ($request->wantsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => $message
                        ], 422);
                    }

                    return back()->with('error', $message);
                }
            }

            $kriteriaUtama->is_active = !$kriteriaUtama->is_active;
            $kriteriaUtama->save();

            $status = $kriteriaUtama->is_active ? 'diaktifkan' : 'dinonaktifkan';

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Kriteria berhasil {$status}",
                    'data' => $kriteriaUtama
                ], 200);
            }

            return back()->with('success', "Kriteria berhasil {$status}");
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Kriteria utama not found: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Data tidak ditemukan');
            
        } catch (\Exception $e) {
            Log::error('Error toggling status: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengubah status',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal mengubah status: ' . $e->getMessage());
        }
    }
}

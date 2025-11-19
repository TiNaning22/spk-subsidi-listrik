<?php

namespace App\Http\Controllers;

use App\Models\SubKriteria;
use App\Models\KriteriaUtama;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SubKriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->wantsJson()) {
                $subKriteria = SubKriteria::with('kriteriaUtama')
                    ->when($request->kriteria_utama_id, function ($query, $kriteriaId) {
                        return $query->where('kriteria_utama_id', $kriteriaId);
                    })
                    ->when($request->is_active !== null, function ($query) use ($request) {
                        return $query->where('is_active', $request->is_active);
                    })
                    ->when($request->search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('kode_sub_kriteria', 'like', "%{$search}%")
                                ->orWhere('nama_sub_kriteria', 'like', "%{$search}%")
                                ->orWhereHas('kriteriaUtama', function ($q) use ($search) {
                                    $q->where('nama_kriteria', 'like', "%{$search}%");
                                });
                        });
                    })
                    ->latest()
                    ->paginate($request->per_page ?? 10);

                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diambil',
                    'data' => $subKriteria
                ], 200);
            }

            $subKriteria = SubKriteria::with('kriteriaUtama')->latest()->get();
            $kriteriaUtamaList = KriteriaUtama::where('is_active', true)->get();
            
            // Hitung statistik
            $totalSubKriteria = SubKriteria::count();
            $totalActive = SubKriteria::where('is_active', true)->count();
            
            // Statistik per kriteria utama
            $subKriteriaPerKriteria = SubKriteria::selectRaw('kriteria_utama_id, COUNT(*) as total')
                ->groupBy('kriteria_utama_id')
                ->with('kriteriaUtama:id,nama_kriteria')
                ->get();

            return view('dashboard.admin.sub-kriteria', compact(
                'subKriteria',
                'kriteriaUtamaList',
                'totalSubKriteria',
                'totalActive',
                'subKriteriaPerKriteria'
            ));
            
        } catch (\Exception $e) {
            Log::error('Error fetching sub kriteria: ' . $e->getMessage());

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
            $kriteriaUtamaList = KriteriaUtama::where('is_active', true)->get();
            
            if ($kriteriaUtamaList->isEmpty()) {
                return back()->with('warning', 'Tidak ada kriteria utama aktif. Silakan tambahkan kriteria utama terlebih dahulu.');
            }

            return view('dashboard.admin.create.tambah-sub-kriteria', compact('kriteriaUtamaList'));
            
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
                'kriteria_utama_id' => 'required|exists:kriteria_utamas,id',
                'kode_sub_kriteria' => 'required|string|max:15|unique:sub_kriterias,kode_sub_kriteria',
                'nama_sub_kriteria' => 'required|string|max:100',
                'bobot_lokal' => 'required|numeric|min:0|max:1',
                'tipe' => 'required|in:benefit,cost',
                'is_active' => 'boolean'
            ], [
                'kriteria_utama_id.required' => 'Kriteria utama wajib dipilih',
                'kriteria_utama_id.exists' => 'Kriteria utama tidak valid',
                'kode_sub_kriteria.required' => 'Kode sub kriteria wajib diisi',
                'kode_sub_kriteria.unique' => 'Kode sub kriteria sudah digunakan',
                'kode_sub_kriteria.max' => 'Kode sub kriteria maksimal 15 karakter',
                'nama_sub_kriteria.required' => 'Nama sub kriteria wajib diisi',
                'nama_sub_kriteria.max' => 'Nama sub kriteria maksimal 100 karakter',
                'bobot_lokal.required' => 'Bobot lokal wajib diisi',
                'bobot_lokal.min' => 'Bobot lokal minimal 0',
                'bobot_lokal.max' => 'Bobot lokal maksimal 1',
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

            // Validasi kriteria utama aktif
            $kriteriaUtama = KriteriaUtama::find($request->kriteria_utama_id);
            if (!$kriteriaUtama->is_active) {
                $message = 'Kriteria utama yang dipilih sedang tidak aktif';
                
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

            // Validasi total bobot lokal tidak melebihi 1 (100%) per kriteria utama
            $totalBobotLokal = SubKriteria::where('kriteria_utama_id', $request->kriteria_utama_id)
                ->where('is_active', true)
                ->sum('bobot_lokal');
            
            $newBobot = $request->bobot_lokal;
            
            if (($totalBobotLokal + $newBobot) > 1) {
                $sisaBobot = 1 - $totalBobotLokal;
                $message = "Total bobot lokal untuk kriteria '{$kriteriaUtama->nama_kriteria}' tidak boleh melebihi 1 (100%). Sisa bobot yang tersedia: " . number_format($sisaBobot, 2);
                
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

            $subKriteria = SubKriteria::create([
                'kriteria_utama_id' => $request->kriteria_utama_id,
                'kode_sub_kriteria' => $request->kode_sub_kriteria,
                'nama_sub_kriteria' => $request->nama_sub_kriteria,
                'bobot_lokal' => $request->bobot_lokal,
                'tipe' => $request->tipe,
                'is_active' => $request->is_active ?? true
            ]);

            // Load relasi untuk response
            $subKriteria->load('kriteriaUtama');

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sub kriteria berhasil ditambahkan',
                    'data' => $subKriteria
                ], 201);
            }

            return redirect()
                ->route('admin.sub-kriteria')
                ->with('success', 'Sub kriteria berhasil ditambahkan');
            
        } catch (\Exception $e) {
            Log::error('Error storing sub kriteria: ' . $e->getMessage());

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
            $subKriteria = SubKriteria::with('kriteriaUtama')->findOrFail($id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diambil',
                    'data' => $subKriteria
                ], 200);
            }

            return view('dashboard.sub-kriteria.show', compact('subKriteria'));
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Sub kriteria not found: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Data tidak ditemukan');
            
        } catch (\Exception $e) {
            Log::error('Error showing sub kriteria: ' . $e->getMessage());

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
            $subKriteria = SubKriteria::with('kriteriaUtama')->findOrFail($id);
            $kriteriaUtamaList = KriteriaUtama::where('is_active', true)->get();
            
            return view('dashboard.sub-kriteria.edit', compact('subKriteria', 'kriteriaUtamaList'));
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Sub kriteria not found: ' . $id);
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
            $subKriteria = SubKriteria::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'kriteria_utama_id' => 'required|exists:kriteria_utamas,id',
                'kode_sub_kriteria' => [
                    'required',
                    'string',
                    'max:15',
                    Rule::unique('sub_kriterias', 'kode_sub_kriteria')->ignore($id)
                ],
                'nama_sub_kriteria' => 'required|string|max:100',
                'bobot_lokal' => 'required|numeric|min:0|max:1',
                'tipe' => 'required|in:benefit,cost',
                'is_active' => 'boolean'
            ], [
                'kriteria_utama_id.required' => 'Kriteria utama wajib dipilih',
                'kriteria_utama_id.exists' => 'Kriteria utama tidak valid',
                'kode_sub_kriteria.required' => 'Kode sub kriteria wajib diisi',
                'kode_sub_kriteria.unique' => 'Kode sub kriteria sudah digunakan',
                'kode_sub_kriteria.max' => 'Kode sub kriteria maksimal 15 karakter',
                'nama_sub_kriteria.required' => 'Nama sub kriteria wajib diisi',
                'nama_sub_kriteria.max' => 'Nama sub kriteria maksimal 100 karakter',
                'bobot_lokal.required' => 'Bobot lokal wajib diisi',
                'bobot_lokal.min' => 'Bobot lokal minimal 0',
                'bobot_lokal.max' => 'Bobot lokal maksimal 1',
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

            // Validasi kriteria utama aktif
            $kriteriaUtama = KriteriaUtama::find($request->kriteria_utama_id);
            if (!$kriteriaUtama->is_active) {
                $message = 'Kriteria utama yang dipilih sedang tidak aktif';
                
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

            // Validasi total bobot lokal tidak melebihi 1 (100%) per kriteria utama
            $totalBobotLokal = SubKriteria::where('kriteria_utama_id', $request->kriteria_utama_id)
                ->where('is_active', true)
                ->where('id', '!=', $id)
                ->sum('bobot_lokal');
            
            $newBobot = $request->bobot_lokal;
            
            if (($totalBobotLokal + $newBobot) > 1) {
                $sisaBobot = 1 - $totalBobotLokal;
                $message = "Total bobot lokal untuk kriteria '{$kriteriaUtama->nama_kriteria}' tidak boleh melebihi 1 (100%). Sisa bobot yang tersedia: " . number_format($sisaBobot, 2);
                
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

            $subKriteria->update([
                'kriteria_utama_id' => $request->kriteria_utama_id,
                'kode_sub_kriteria' => $request->kode_sub_kriteria,
                'nama_sub_kriteria' => $request->nama_sub_kriteria,
                'bobot_lokal' => $request->bobot_lokal,
                'tipe' => $request->tipe,
                'is_active' => $request->is_active ?? $subKriteria->is_active
            ]);

            // Load relasi untuk response
            $subKriteria->load('kriteriaUtama');

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sub kriteria berhasil diperbarui',
                    'data' => $subKriteria->fresh(['kriteriaUtama'])
                ], 200);
            }

            return redirect()
                ->route('admin.sub-kriteria')
                ->with('success', 'Sub kriteria berhasil diperbarui');
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Sub kriteria not found: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Data tidak ditemukan');
            
        } catch (\Exception $e) {
            Log::error('Error updating sub kriteria: ' . $e->getMessage());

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
            $subKriteria = SubKriteria::findOrFail($id);
            $subKriteria->delete();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sub kriteria berhasil dihapus'
                ], 200);
            }

            return redirect()
                ->route('admin.sub-kriteria')
                ->with('success', 'Sub kriteria berhasil dihapus');
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Sub kriteria not found: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Data tidak ditemukan');
            
        } catch (\Exception $e) {
            Log::error('Error deleting sub kriteria: ' . $e->getMessage());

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
            $subKriteria = SubKriteria::with('kriteriaUtama')->findOrFail($id);
            
            // Jika akan diaktifkan, validasi total bobot
            if (!$subKriteria->is_active) {
                $totalBobotLokal = SubKriteria::where('kriteria_utama_id', $subKriteria->kriteria_utama_id)
                    ->where('is_active', true)
                    ->sum('bobot_lokal');
                
                if (($totalBobotLokal + $subKriteria->bobot_lokal) > 1) {
                    $message = "Tidak dapat mengaktifkan sub kriteria. Total bobot lokal untuk kriteria '{$subKriteria->kriteriaUtama->nama_kriteria}' akan melebihi 1 (100%)";
                    
                    if ($request->wantsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => $message
                        ], 422);
                    }

                    return back()->with('error', $message);
                }
            }

            $subKriteria->is_active = !$subKriteria->is_active;
            $subKriteria->save();

            $status = $subKriteria->is_active ? 'diaktifkan' : 'dinonaktifkan';

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Sub kriteria berhasil {$status}",
                    'data' => $subKriteria
                ], 200);
            }

            return back()->with('success', "Sub kriteria berhasil {$status}");
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Sub kriteria not found: ' . $id);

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

    /**
     * Get sub kriteria by kriteria utama
     */
    public function getByKriteriaUtama(Request $request, $kriteriaUtamaId)
    {
        try {
            $subKriteria = SubKriteria::where('kriteria_utama_id', $kriteriaUtamaId)
                ->where('is_active', true)
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diambil',
                'data' => $subKriteria
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Error fetching sub kriteria by kriteria utama: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get bobot summary per kriteria utama
     */
    public function getBobotSummary(Request $request, $kriteriaUtamaId)
    {
        try {
            $kriteriaUtama = KriteriaUtama::findOrFail($kriteriaUtamaId);
            
            $totalBobotLokal = SubKriteria::where('kriteria_utama_id', $kriteriaUtamaId)
                ->where('is_active', true)
                ->sum('bobot_lokal');
            
            $sisaBobot = 1 - $totalBobotLokal;
            
            $subKriteriaList = SubKriteria::where('kriteria_utama_id', $kriteriaUtamaId)
                ->where('is_active', true)
                ->get(['id', 'kode_sub_kriteria', 'nama_sub_kriteria', 'bobot_lokal']);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diambil',
                'data' => [
                    'kriteria_utama' => [
                        'id' => $kriteriaUtama->id,
                        'nama' => $kriteriaUtama->nama_kriteria
                    ],
                    'total_bobot_lokal' => $totalBobotLokal,
                    'sisa_bobot' => $sisaBobot,
                    'sub_kriteria' => $subKriteriaList
                ]
            ], 200);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Kriteria utama not found: ' . $kriteriaUtamaId);

            return response()->json([
                'success' => false,
                'message' => 'Kriteria utama tidak ditemukan'
            ], 404);
            
        } catch (\Exception $e) {
            Log::error('Error fetching bobot summary: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
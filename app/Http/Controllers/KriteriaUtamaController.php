<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KriteriaUtama;
use Illuminate\Validation\Rule;
use App\Services\PeriodeService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class KriteriaUtamaController extends Controller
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
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            // Jika tidak ada periode aktif
            if (!$periodeAktif) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tidak ada periode aktif. Silakan buat periode terlebih dahulu.',
                        'data' => []
                    ], 404);
                }

                return redirect()->route('periode.create')
                    ->with('warning', 'Tidak ada periode aktif. Silakan buat periode terlebih dahulu.');
            }

            if ($request->wantsJson()) {
                $kriteria = KriteriaUtama::query()
                    ->where('periode_id', $periodeAktif->id)
                    ->when($request->is_active !== null, function ($query) use ($request) {
                        return $query->where('is_active', $request->is_active);
                    })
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
                    'data' => $kriteria,
                    'periode' => [
                        'id' => $periodeAktif->id,
                        'nama' => $periodeAktif->nama_periode,
                        'kode' => $periodeAktif->kode_periode,
                    ]
                ], 200);
            }

            $kriteria = KriteriaUtama::where('periode_id', $periodeAktif->id)
                ->latest()
                ->get();
            
            // Hitung statistik
            $totalKriteria = KriteriaUtama::where('periode_id', $periodeAktif->id)->count();
            $totalActive = KriteriaUtama::where('periode_id', $periodeAktif->id)
                ->where('is_active', true)
                ->count();
            $totalBobot = KriteriaUtama::where('periode_id', $periodeAktif->id)
                ->where('is_active', true)
                ->sum('bobot_global');

            return view('dashboard.admin.kriteria-utama', compact(
                'kriteria',
                'totalKriteria',
                'periodeAktif',
                'totalActive',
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
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return redirect()->route('periode.create')
                    ->with('warning', 'Tidak ada periode aktif. Silakan buat periode terlebih dahulu.');
            }

            return view('dashboard.admin.create.tambah-kriteria', compact('periodeAktif'));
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
                'is_active' => 'boolean'
            ], [
                'kode_kriteria.required' => 'Kode kriteria wajib diisi',
                'kode_kriteria.unique' => 'Kode kriteria sudah digunakan',
                'nama_kriteria.required' => 'Nama kriteria wajib diisi',
                'bobot_global.required' => 'Bobot global wajib diisi',
                'bobot_global.min' => 'Bobot global minimal 0',
                'bobot_global.max' => 'Bobot global maksimal 1',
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

            // Ambil data yang sudah divalidasi
            $validated = $validator->validated();

            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                $errorMessage = 'Tidak ada periode aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 422);
                }

                return back()->withErrors(['error' => $errorMessage]);
            }

            // Periksa apakah kode kriteria sudah ada di periode ini
            $exists = KriteriaUtama::where('periode_id', $periodeAktif->id)
                ->where('kode_kriteria', $validated['kode_kriteria'])
                ->exists();

            if ($exists) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Kode kriteria sudah digunakan di periode ini!'
                    ], 422);
                }

                return back()
                    ->withErrors(['kode_kriteria' => 'Kode kriteria sudah digunakan di periode ini!'])
                    ->withInput();
            }

            // Validasi total bobot tidak melebihi 1 (100%)
            $totalBobotExisting = KriteriaUtama::where('periode_id', $periodeAktif->id)
                ->where('is_active', true)
                ->sum('bobot_global');
            
            $newBobot = $validated['bobot_global'];
            
            if (($totalBobotExisting + $newBobot) > 1) {
                $message = 'Total bobot global tidak boleh melebihi 1 (100%). Sisa bobot yang tersedia: ' . number_format((1 - $totalBobotExisting), 2);
                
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
                'periode_id' => $periodeAktif->id,
                'kode_kriteria' => $validated['kode_kriteria'],
                'nama_kriteria' => $validated['nama_kriteria'],
                'bobot_global' => $newBobot,
                'is_active' => $validated['is_active'] ?? true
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
            
            $periodeAktif = $this->periodeService->getPeriodeAktif();
            
            if ($kriteriaUtama->periode_id !== $periodeAktif->id) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Kriteria ini bukan dari periode aktif saat ini'
                    ], 403);
                }
                
                return back()->with('warning', 'Kriteria ini bukan dari periode aktif saat ini');
            }

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diambil',
                    'data' => $kriteriaUtama,
                    'periode' => $periodeAktif
                ], 200);
            }

            return view('dashboard.kriteria-utama.show', compact('kriteriaUtama', 'periodeAktif'));
            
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
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                return redirect()->route('periode.create')
                    ->with('warning', 'Tidak ada periode aktif. Silakan buat periode terlebih dahulu.');
            }

            $kriteriaUtama = KriteriaUtama::findOrFail($id);
            
            // Cek apakah kriteria berasal dari periode aktif
            if ($kriteriaUtama->periode_id !== $periodeAktif->id) {
                return back()->with('warning', 'Tidak dapat mengedit kriteria dari periode yang tidak aktif.');
            }

            return view('dashboard.kriteria-utama.edit', compact('kriteriaUtama', 'periodeAktif'));
            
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

            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                $errorMessage = 'Tidak ada periode aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 422);
                }

                return back()->withErrors(['error' => $errorMessage]);
            }

            if ($kriteriaUtama->periode_id !== $periodeAktif->id) {
                $errorMessage = 'Tidak dapat mengedit kriteria dari periode yang tidak aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 403);
                }

                return back()->withErrors(['error' => $errorMessage]);
            }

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

            // Periksa apakah kode kriteria sudah ada di periode ini (kecuali untuk data ini sendiri)
            $exists = KriteriaUtama::where('periode_id', $periodeAktif->id)
                ->where('kode_kriteria', $request->kode_kriteria)
                ->where('id', '!=', $kriteriaUtama->id)
                ->exists();

            if ($exists) {
                $errorMessage = 'Kode kriteria sudah digunakan di periode ini!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 422);
                }

                return back()->withErrors(['kode_kriteria' => $errorMessage]);
            }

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
            $totalBobotExisting = KriteriaUtama::where('periode_id', $periodeAktif->id)
                ->where('is_active', true)
                ->where('id', '!=', $id)
                ->sum('bobot_global');
            
            $newBobot = $request->bobot_global;
            
            if (($totalBobotExisting + $newBobot) > 1) {
                $message = 'Total bobot global tidak boleh melebihi 1 (100%). Sisa bobot yang tersedia: ' . number_format((1 - $totalBobotExisting), 2);
                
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
                    'data' => $kriteriaUtama->fresh(),
                    'periode' => $periodeAktif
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
            
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                $errorMessage = 'Tidak ada periode aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 422);
                }

                return back()->withErrors(['error' => $errorMessage]);
            }

            if ($kriteriaUtama->periode_id !== $periodeAktif->id) {
                $errorMessage = 'Tidak dapat menghapus kriteria dari periode yang tidak aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 403);
                }

                return back()->withErrors(['error' => $errorMessage]);
            }
            
            $kriteriaUtama->delete();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kriteria utama berhasil dihapus',
                    'periode' => $periodeAktif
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
            
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            if (!$periodeAktif) {
                $errorMessage = 'Tidak ada periode aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 422);
                }

                return back()->withErrors(['error' => $errorMessage]);
            }

            if ($kriteriaUtama->periode_id !== $periodeAktif->id) {
                $errorMessage = 'Tidak dapat mengubah status kriteria dari periode yang tidak aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 403);
                }

                return back()->withErrors(['error' => $errorMessage]);
            }

            // Jika akan dinonaktifkan, tidak perlu validasi bobot
            // Jika akan diaktifkan, validasi total bobot
            if (!$kriteriaUtama->is_active) {
                $totalBobotExisting = KriteriaUtama::where('periode_id', $periodeAktif->id)
                    ->where('is_active', true)
                    ->sum('bobot_global');
                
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
                    'data' => $kriteriaUtama,
                    'periode' => $periodeAktif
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
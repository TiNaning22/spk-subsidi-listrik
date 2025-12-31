<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\CalonPenerima;
use Illuminate\Validation\Rule;
use App\Services\PeriodeService;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CalonPenerimaController extends Controller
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
                $calonPenerima = CalonPenerima::with('user')
                    ->where('periode_id', $periodeAktif->id)
                    ->when($request->status, function ($query, $status) {
                        return $query->where('status', $status);
                    })
                    ->when($request->search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('nama_kepala_keluarga', 'like', "%{$search}%")
                                ->orWhere('no_kk', 'like', "%{$search}%")
                                ->orWhere('alamat', 'like', "%{$search}%");
                        });
                    })
                    ->latest()
                    ->paginate($request->per_page ?? 10);

                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diambil',
                    'data' => $calonPenerima,
                    'periode' => [
                        'id' => $periodeAktif->id,
                        'nama' => $periodeAktif->nama_periode,
                        'kode' => $periodeAktif->kode_periode,
                    ]
                ], 200);
            }

            $calonPenerima = CalonPenerima::with('user')
                ->where('periode_id', $periodeAktif->id)
                ->when($request->status, function ($query, $status) {
                    return $query->where('status', $status);
                })
                ->when($request->search, function ($query, $search) {
                    return $query->where(function ($q) use ($search) {
                        $q->where('nama_kepala_keluarga', 'like', "%{$search}%")
                            ->orWhere('no_kk', 'like', "%{$search}%")
                            ->orWhere('alamat', 'like', "%{$search}%");
                    });
                })
                ->latest()
                ->paginate(20);
            
            $totalCalonAll = CalonPenerima::where('periode_id', $periodeAktif->id)->count();
            $totalPending = CalonPenerima::where('periode_id', $periodeAktif->id)
                ->where('status', 'pending')
                ->count();
            $totalDinilai = CalonPenerima::where('periode_id', $periodeAktif->id)
                ->where('status', 'dinilai')
                ->count();
            $totalFinal = CalonPenerima::where('periode_id', $periodeAktif->id)
                ->where('status', 'final')
                ->count();
            $totalCalon = CalonPenerima::where('periode_id', $periodeAktif->id)->count();

            return view('dashboard.surveyor.calon-penerima', compact(
                'calonPenerima',
                'periodeAktif',
                'totalPending',
                'totalDinilai',
                'totalFinal',
                'totalCalon',
                'totalCalonAll'
            ));
            
        } catch (\Exception $e) {
            Log::error('Error fetching calon penerima: ' . $e->getMessage());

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

            $surveyors = User::where('role', 'surveyor')->get();
            
            return view('dashboard.surveyor.tambah-calon-penerima', compact('surveyors', 'periodeAktif'));
        } catch (\Exception $e) {
            Log::error('Error loading create form: ' . $e->getMessage());
            return back()->with('error', 'Gagal memuat halaman: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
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

            $validator = Validator::make($request->all(), [
                'nama_kepala_keluarga' => 'required|string|max:255',
                'no_kk' => [
                    'required',
                    'string',
                    'max:255',

                    Rule::unique('calon_penerimas', 'no_kk')
                        ->where('periode_id', $periodeAktif->id)
                ],
                'id_pelanggan_pln' => 'nullable|string|max:255',
                'alamat' => 'required|string',
                'rt' => 'nullable|string|max:5',
                'rw' => 'nullable|string|max:5',
                'kelurahan' => 'nullable|string|max:255',
                'kecamatan' => 'nullable|string|max:255',
                'no_hp' => 'nullable|string|max:15',
                'keterangan' => 'nullable|string',
                'status' => 'nullable|in:pending,dinilai,final'
            ], [
                'nama_kepala_keluarga.required' => 'Nama kepala keluarga harus diisi',
                'no_kk.required' => 'Nomor KK harus diisi',
                'no_kk.unique' => 'Nomor KK sudah terdaftar di periode ini',
                'alamat.required' => 'Alamat harus diisi',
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

            DB::beginTransaction();

            $data = $validator->validated();

            $data['periode_id'] = $periodeAktif->id;
            $data['user_id'] = auth()->id();
            $data['status'] = $data['status'] ?? 'pending';

            $calonPenerima = CalonPenerima::create($data);

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil disimpan',
                    'data' => $calonPenerima
                ], 201);
            }

            return redirect()
                ->route('surveyor.calon-penerima')
                ->with('success', 'Data calon penerima berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storing calon penerima: ' . $e->getMessage());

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
            $calonPenerima = CalonPenerima::with('user')->findOrFail($id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diambil',
                    'data' => $calonPenerima
                ], 200);
            }

            return view('dashboard.surveyor.detail-calon-penerima', compact('calonPenerima'));

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Calon penerima not found: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Data tidak ditemukan');

        } catch (\Exception $e) {
            Log::error('Error showing calon penerima: ' . $e->getMessage());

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
            $calonPenerima = CalonPenerima::findOrFail($id);
            return view('dashboard.surveyor.edit-calon-penerima', compact('calonPenerima'));

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Calon penerima not found for edit: ' . $id);
            return back()->with('error', 'Data tidak ditemukan');

        } catch (\Exception $e) {
            Log::error('Error loading edit form: ' . $e->getMessage());
            return back()->with('error', 'Gagal memuat halaman: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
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

            $calonPenerima = CalonPenerima::findOrFail($id);

            // ✅ VALIDASI: Calon penerima harus dari periode aktif
            if ($calonPenerima->periode_id !== $periodeAktif->id) {
                $message = 'Tidak dapat mengedit data calon penerima dari periode yang tidak aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 403);
                }

                return back()->withErrors(['error' => $message]);
            }

            $validator = Validator::make($request->all(), [
                'nama_kepala_keluarga' => 'required|string|max:255',
                'no_kk' => [
                    'required',
                    'string',
                    'max:255',
                    // ✅ UNIQUE PER PERIODE (kecuali diri sendiri)
                    Rule::unique('calon_penerimas', 'no_kk')
                        ->where('periode_id', $periodeAktif->id)
                        ->ignore($id)
                ],
                'id_pelanggan_pln' => 'nullable|string|max:255',
                'alamat' => 'required|string',
                'rt' => 'nullable|string|max:5',
                'rw' => 'nullable|string|max:5',
                'kelurahan' => 'nullable|string|max:255',
                'kecamatan' => 'nullable|string|max:255',
                'no_hp' => 'nullable|string|max:15',
                'keterangan' => 'nullable|string',
                'status' => 'nullable|in:pending,dinilai,final'
            ], [
                'nama_kepala_keluarga.required' => 'Nama kepala keluarga harus diisi',
                'no_kk.required' => 'Nomor KK harus diisi',
                'no_kk.unique' => 'Nomor KK sudah terdaftar di periode ini',
                'alamat.required' => 'Alamat harus diisi',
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

            DB::beginTransaction();

            $calonPenerima->update($validator->validated());

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diperbarui',
                    'data' => $calonPenerima->fresh()
                ], 200);
            }

            return redirect()
                ->route('surveyor.calon-penerima')
                ->with('success', 'Data calon penerima berhasil diperbarui');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Calon penerima not found for update: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Data tidak ditemukan');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating calon penerima: ' . $e->getMessage());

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

            DB::beginTransaction();

            $calonPenerima = CalonPenerima::findOrFail($id);

            // ✅ VALIDASI: Calon penerima harus dari periode aktif
            if ($calonPenerima->periode_id !== $periodeAktif->id) {
                $message = 'Tidak dapat menghapus data calon penerima dari periode yang tidak aktif!';
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 403);
                }

                return back()->withErrors(['error' => $message]);
            }

            $calonPenerima->delete();

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil dihapus'
                ], 200);
            }

            return redirect()
                ->route('surveyor.calon-penerima')
                ->with('success', 'Data calon penerima berhasil dihapus');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Calon penerima not found for delete: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Data tidak ditemukan');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting calon penerima: ' . $e->getMessage());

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
}
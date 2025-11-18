<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\CalonPenerima;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CalonPenerimaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->wantsJson()) {
                $calonPenerima = CalonPenerima::with('user')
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
                    'data' => $calonPenerima
                ], 200);
            }

            // Ambil data untuk view dengan relasi surveyor
            $calonPenerima = CalonPenerima::with('user')
                ->latest()
                ->get();

            // Hitung statistik per status
            $totalPending = CalonPenerima::where('status', 'pending')->count();
            $totalDinilai = CalonPenerima::where('status', 'dinilai')->count();
            $totalFinal = CalonPenerima::where('status', 'final')->count();

            return view('dashboard.surveyor.calon-penerima', compact(
                'calonPenerima',
                'totalPending',
                'totalDinilai',
                'totalFinal'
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
           
            $surveyors = User::where('role', 'surveyor')->get();
            
            return view('dashboard.surveyor.tambah-calon-penerima', compact('surveyors'));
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
            $validator = Validator::make($request->all(), [
                'nama_kepala_keluarga' => 'required|string|max:255',
                'no_kk' => 'required|string|unique:calon_penerimas,no_kk|max:255',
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
                'no_kk.unique' => 'Nomor KK sudah terdaftar',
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
            $data['user_id'] = auth()->id();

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
            $calonPenerima = CalonPenerima::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'nama_kepala_keluarga' => 'required|string|max:255',
                'no_kk' => 'required|string|max:255|unique:calon_penerimas,no_kk,' . $id,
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
                'no_kk.unique' => 'Nomor KK sudah terdaftar',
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
            DB::beginTransaction();

            $calonPenerima = CalonPenerima::findOrFail($id);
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
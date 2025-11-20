<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\SubKriteria;
use Illuminate\Http\Request;
use App\Models\CalonPenerima;
use App\Models\ParameterNilai;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PenilaianController extends Controller
{
    /**
     * Display a listing of candidates in queue
     */
    public function indexOld()
    {
        try {
            $kandidatData = CalonPenerima::with([
                'penilaian.subKriteria.kriteria',
                'penilaian.parameterNilai'
            ])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($kandidat) {
                return $this->formatKandidatData($kandidat);
            });

            // Calculate stats
            $totalKandidat = $kandidatData->count();
            $belumDinilai = $kandidatData->where('status', 'belum_dinilai')->count();
            $sudahDinilai = $kandidatData->where('status', 'sudah_dinilai')->count();
            
            $dinilaiKandidat = $kandidatData->where('status', 'sudah_dinilai')->where('skor', '>', 0);
            $rataSkor = $dinilaiKandidat->count() > 0 
                ? round($dinilaiKandidat->avg('skor'))
                : 0;

            $stats = [
                'belum_dinilai' => $belumDinilai,
                'sudah_dinilai' => $sudahDinilai,
                'rata_skor' => $rataSkor
            ];

            return view('dashboard.admin.penilaian.index', compact('kandidatData', 'stats', 'totalKandidat'));
        } catch (\Exception $e) {
            Log::error('Error loading kandidat list: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memuat data kandidat');
        }
    }

    public function index()
    {
        try {
            $kandidatData = CalonPenerima::with([
                'penilaian.subKriteria.kriteriaUtama',
                'penilaian.parameterNilai'
            ])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($kandidat) {
                return $this->formatKandidatData($kandidat);
            });

            // Calculate stats
            $totalKandidat = $kandidatData->count();
            $belumDinilai = $kandidatData->where('status', 'belum_dinilai')->count();
            $sudahDinilai = $kandidatData->where('status', 'sudah_dinilai')->count();
            
            $dinilaiKandidat = $kandidatData->where('status', 'sudah_dinilai')->where('skor', '>', 0);
            $rataSkor = $dinilaiKandidat->count() > 0 
                ? round($dinilaiKandidat->avg('skor'))
                : 0;

            $stats = [
                'belum_dinilai' => $belumDinilai,
                'sudah_dinilai' => $sudahDinilai,
                'rata_skor' => $rataSkor
            ];

            return view('dashboard.admin.penilaian.index', compact('kandidatData', 'stats', 'totalKandidat'));
        } catch (\Exception $e) {
            Log::error('Error loading kandidat list: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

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
            $kandidat = CalonPenerima::findOrFail($id);
            
            // Check if already assessed
            if ($kandidat->penilaian()->exists()) {
                return redirect()
                    ->route('penilaian.show', $id)
                    ->with('info', 'Kandidat ini sudah dinilai. Anda dapat melihat hasilnya.');
            }

            $subKriterias = SubKriteria::with(['kriteriaUtama', 'parameterNilais' => function($query) { // Diubah dari 'kriteria' ke 'kriteriaUtama'
                $query->orderBy('nilai', 'asc');
            }])->get()->groupBy('kriteriaUtama.nama'); // Diubah dari 'kriteria.nama' ke 'kriteriaUtama.nama'

            return view('penilaian.create', compact('kandidat', 'subKriterias'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('Kandidat not found: ' . $id);
            
            return redirect()
                ->route('penilaian.index')
                ->with('error', 'Kandidat tidak ditemukan');
        } catch (\Exception $e) {
            Log::error('Error loading penilaian form: ' . $e->getMessage(), [
                'kandidat_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()
                ->route('penilaian.index')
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

            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Mohon periksa kembali data yang Anda masukkan');
        }

        DB::beginTransaction();

        try {
            $kandidat = CalonPenerima::findOrFail($request->calon_penerima_id);

            // Check if already assessed
            if ($kandidat->penilaian()->exists()) {
                DB::rollBack();
                
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Kandidat sudah pernah dinilai'
                    ], 409);
                }

                return redirect()
                    ->route('penilaian.show', $kandidat->id)
                    ->with('warning', 'Kandidat ini sudah dinilai sebelumnya');
            }

            $totalNilai = 0;
            $jumlahKriteria = count($request->penilaian);

            // Save each assessment
            foreach ($request->penilaian as $item) {
                $parameterNilai = ParameterNilai::findOrFail($item['parameter_nilai_id']);
                
                $penilaian = new Penilaian([
                    'calon_penerima_id' => $kandidat->id,
                    'sub_kriteria_id' => $item['sub_kriteria_id'],
                    'parameter_nilai_id' => $parameterNilai->id,
                    'user_id' => auth()->id(),
                    'keterangan' => $item['keterangan'] ?? null,
                ]);

                // Calculate normalization (example: using min-max normalization)
                $penilaian->nilai_normalisasi = $this->calculateNormalization(
                    $parameterNilai->nilai,
                    $item['sub_kriteria_id']
                );

                $penilaian->save();
                
                $totalNilai += $parameterNilai->nilai;
            }

            // Calculate final score (example: simple average)
            $skorAkhir = $jumlahKriteria > 0 ? round(($totalNilai / $jumlahKriteria) * 25) : 0;
            
            // Update kandidat status
            $kandidat->update([
                'status' => 'sudah_dinilai',
                'skor_akhir' => $skorAkhir,
                'kategori' => $this->getKategori($skorAkhir)
            ]);

            DB::commit();

            Log::info('Penilaian berhasil disimpan', [
                'kandidat_id' => $kandidat->id,
                'user_id' => auth()->id(),
                'skor_akhir' => $skorAkhir
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Penilaian berhasil disimpan',
                    'data' => [
                        'kandidat_id' => $kandidat->id,
                        'skor_akhir' => $skorAkhir,
                        'kategori' => $kandidat->kategori,
                        'redirect_url' => route('penilaian.show', $kandidat->id)
                    ]
                ], 201);
            }

            return redirect()
                ->route('penilaian.show', $kandidat->id)
                ->with('success', 'Penilaian berhasil disimpan dengan skor ' . $skorAkhir);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            Log::error('Model not found during penilaian store: ' . $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return redirect()
                ->back()
                ->with('error', 'Data tidak ditemukan')
                ->withInput();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving penilaian: ' . $e->getMessage(), [
                'kandidat_id' => $request->calon_penerima_id,
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menyimpan penilaian',
                    'error' => config('app.debug') ? $e->getMessage() : null
                ], 500);
            }

            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan penilaian')
                ->withInput();
        }
    }

    /**
     * Display the specified assessment
     */
    public function show($id)
    {
        try {
            $kandidat = CalonPenerima::with([
                'penilaian.subKriteria.kriteriaUtama', // Diubah dari 'kriteria' ke 'kriteriaUtama'
                'penilaian.parameterNilai',
                'penilaian.user'
            ])->findOrFail($id);

            if (!$kandidat->penilaian()->exists()) {
                return redirect()
                    ->route('penilaian.create', $id)
                    ->with('info', 'Kandidat ini belum dinilai. Silakan lakukan penilaian terlebih dahulu.');
            }

            $penilaianByKriteria = $kandidat->penilaian->groupBy(function($item) {
                return $item->subKriteria->kriteriaUtama->nama; // Diubah dari 'kriteria' ke 'kriteriaUtama'
            });

            return view('penilaian.show', compact('kandidat', 'penilaianByKriteria'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('Kandidat not found for show: ' . $id);
            
            return redirect()
                ->route('penilaian.index')
                ->with('error', 'Kandidat tidak ditemukan');
        } catch (\Exception $e) {
            Log::error('Error showing penilaian: ' . $e->getMessage(), [
                'kandidat_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()
                ->route('penilaian.index')
                ->with('error', 'Terjadi kesalahan saat memuat detail penilaian');
        }
    }

    /**
     * Update the specified assessment
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'penilaian' => 'required|array',
            'penilaian.*.id' => 'required|exists:penilaians,id',
            'penilaian.*.parameter_nilai_id' => 'required|exists:parameter_nilais,id',
            'penilaian.*.keterangan' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Mohon periksa kembali data yang Anda masukkan');
        }

        DB::beginTransaction();

        try {
            $kandidat = CalonPenerima::findOrFail($id);
            $totalNilai = 0;
            $jumlahKriteria = count($request->penilaian);

            foreach ($request->penilaian as $item) {
                $penilaian = Penilaian::where('id', $item['id'])
                    ->where('calon_penerima_id', $kandidat->id)
                    ->firstOrFail();

                $parameterNilai = ParameterNilai::findOrFail($item['parameter_nilai_id']);

                $penilaian->update([
                    'parameter_nilai_id' => $parameterNilai->id,
                    'keterangan' => $item['keterangan'] ?? null,
                    'nilai_normalisasi' => $this->calculateNormalization(
                        $parameterNilai->nilai,
                        $penilaian->sub_kriteria_id
                    ),
                ]);

                $totalNilai += $parameterNilai->nilai;
            }

            // Recalculate final score
            $skorAkhir = $jumlahKriteria > 0 ? round(($totalNilai / $jumlahKriteria) * 25) : 0;
            
            $kandidat->update([
                'skor_akhir' => $skorAkhir,
                'kategori' => $this->getKategori($skorAkhir)
            ]);

            DB::commit();

            Log::info('Penilaian berhasil diupdate', [
                'kandidat_id' => $kandidat->id,
                'user_id' => auth()->id(),
                'skor_akhir' => $skorAkhir
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Penilaian berhasil diperbarui',
                    'data' => [
                        'skor_akhir' => $skorAkhir,
                        'kategori' => $kandidat->kategori
                    ]
                ]);
            }

            return redirect()
                ->route('penilaian.show', $kandidat->id)
                ->with('success', 'Penilaian berhasil diperbarui dengan skor ' . $skorAkhir);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            Log::error('Model not found during penilaian update: ' . $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return redirect()
                ->back()
                ->with('error', 'Data tidak ditemukan');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating penilaian: ' . $e->getMessage(), [
                'kandidat_id' => $id,
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat memperbarui penilaian',
                    'error' => config('app.debug') ? $e->getMessage() : null
                ], 500);
            }

            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui penilaian');
        }
    }

    /**
     * Remove the specified assessment
     */
    public function destroy(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $kandidat = CalonPenerima::findOrFail($id);
            
            // Delete all related assessments
            $kandidat->penilaian()->delete();
            
            // Reset kandidat status
            $kandidat->update([
                'status' => 'belum_dinilai',
                'skor_akhir' => null,
                'kategori' => null
            ]);

            DB::commit();

            Log::info('Penilaian berhasil dihapus', [
                'kandidat_id' => $kandidat->id,
                'user_id' => auth()->id()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Penilaian berhasil dihapus'
                ]);
            }

            return redirect()
                ->route('penilaian.index')
                ->with('success', 'Penilaian berhasil dihapus');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            Log::warning('Kandidat not found for delete: ' . $id);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kandidat tidak ditemukan'
                ], 404);
            }

            return redirect()
                ->route('penilaian.index')
                ->with('error', 'Kandidat tidak ditemukan');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting penilaian: ' . $e->getMessage(), [
                'kandidat_id' => $id,
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menghapus penilaian',
                    'error' => config('app.debug') ? $e->getMessage() : null
                ], 500);
            }

            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat menghapus penilaian');
        }
    }

    /**
     * Calculate normalized value
     */
    private function calculateNormalization($nilai, $subKriteriaId)
    {
        try {
            // Get min and max values for this sub kriteria
            $minNilai = ParameterNilai::where('sub_kriteria_id', $subKriteriaId)
                ->min('nilai');
            $maxNilai = ParameterNilai::where('sub_kriteria_id', $subKriteriaId)
                ->max('nilai');

            if ($maxNilai == $minNilai) {
                return 1.0000;
            }

            // Min-max normalization
            return ($nilai - $minNilai) / ($maxNilai - $minNilai);
        } catch (\Exception $e) {
            Log::error('Error calculating normalization: ' . $e->getMessage());
            return 0.0000;
        }
    }

    /**
     * Get category based on score
     */
    private function getKategori($skor)
    {
        if ($skor >= 80) return 'Prioritas Tinggi';
        if ($skor >= 60) return 'Prioritas Menengah';
        if ($skor >= 40) return 'Prioritas Rendah';
        return 'Tidak Prioritas';
    }

    private function getSubKriteriaStructure()
    {
        return SubKriteria::with(['kriteriaUtama', 'parameterNilais' => function($query) { // Diubah dari 'kriteria' ke 'kriteriaUtama'
            $query->orderBy('nilai_mentah', 'asc');
        }])
        ->get()
        ->groupBy('kriteriaUtama.nama') // Diubah dari 'kriteria.nama' ke 'kriteriaUtama.nama'
        ->map(function ($subKriterias, $kriteriaName) {
            return $subKriterias->map(function ($subKriteria) {
                return [
                    'id' => $subKriteria->id,
                    'nama' => $subKriteria->nama,
                    'parameter_nilais' => $subKriteria->parameterNilais->map(function ($param) {
                        return [
                            'id' => $param->id,
                            'nilai' => $param->nilai_mentah,
                            'deskripsi' => $param->deskripsi
                        ];
                    })
                ];
            });
        });
    }

    /**
     * Format kandidat data for view
     */
    private function formatKandidatData($kandidat)
    {
        // Get all available subkriteria structure
        $allSubKriterias = $this->getSubKriteriaStructure();
        
        $kriteriaData = [
            'kondisi_fisik' => [],
            'ekonomi' => [],
            'konsumsi' => []
        ];

        // Map existing penilaian by sub_kriteria_id for quick lookup
        $existingPenilaian = $kandidat->penilaian->keyBy('sub_kriteria_id');

        // Build complete structure with all subkriteria
        foreach ($allSubKriterias as $kriteriaName => $subKriterias) {
            $kriteriaKey = $this->getKriteriaKey($kriteriaName);
            
            foreach ($subKriterias as $subKriteria) {
                $penilaian = $existingPenilaian->get($subKriteria['id']);
                
                $kriteriaData[$kriteriaKey][] = [
                    'id' => $subKriteria['id'],
                    'nama' => $subKriteria['nama'],
                    'nilai' => $penilaian ? ($penilaian->parameterNilai->nilai ?? null) : null,
                    'label' => $penilaian ? ($penilaian->parameterNilai->deskripsi ?? 'Belum dinilai') : 'Belum dinilai',
                    'parameter_nilais' => $subKriteria['parameter_nilais']
                ];
            }
        }

        return [
            'id' => $kandidat->id,
            'nama' => $kandidat->nama,
            'id_pln' => $kandidat->id_pln,
            'lokasi' => $kandidat->alamat,
            'tanggal_daftar' => $kandidat->created_at->format('d M Y'),
            'status' => $kandidat->status,
            'skor' => $kandidat->skor_akhir,
            'kategori' => $kandidat->kategori,
            'kriteria' => $kriteriaData
        ];
    }

    /**
     * Get kriteria key mapping
     */
    private function getKriteriaKey($kriteriaName)
    {
        $mapping = [
            'Kondisi Fisik Rumah' => 'kondisi_fisik',
            'Profil Ekonomi' => 'ekonomi',
            'Konsumsi & Demografi' => 'konsumsi'
        ];

        return $mapping[$kriteriaName] ?? 'konsumsi';
    }
}
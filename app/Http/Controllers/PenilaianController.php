<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\SubKriteria;
use App\Models\KriteriaUtama;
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
    public function index()
    {
        try {
            $kandidatData = CalonPenerima::with([
                'penilaian.subKriteria.kriteriaUtama',
                'penilaian.parameterNilai',
                'hasilPerhitungan'
            ])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($kandidat) {
                return $this->formatKandidatData($kandidat);
            });

            // Calculate stats - SESUAIKAN DENGAN STATUS BARU
            $totalKandidat = $kandidatData->count();
            $belumDinilai = $kandidatData->where('status', 'pending')->count();
            $sudahDinilai = $kandidatData->whereIn('status', ['dinilai', 'final'])->count();
            
            $dinilaiKandidat = $kandidatData->whereIn('status', ['dinilai', 'final'])->where('skor', '>', 0);
            $rataSkor = $dinilaiKandidat->count() > 0 
                ? round($dinilaiKandidat->avg('skor'))
                : 0;

            $stats = [
                'belum_dinilai' => $belumDinilai,
                'sudah_dinilai' => $sudahDinilai,
                'rata_skor' => $rataSkor
            ];

            // Get kriteria structure for display
            $kriteriaStructure = $this->getKriteriaStructure();

            return view('dashboard.surveyor.penilaian.index', compact(
                'kandidatData', 
                'stats', 
                'totalKandidat',
                'kriteriaStructure'
            ));
        } catch (\Exception $e) {
            Log::error('Error loading kandidat list: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memuat data kandidat');
        }
    }

    /**
     * Get kriteria structure with sub kriteria for display
     */
    private function getKriteriaStructure()
    {
        return KriteriaUtama::with(['subKriterias' => function($query) {
            $query->orderBy('id', 'asc');
        }])
        ->orderBy('id', 'asc')
        ->get()
        ->map(function ($kriteria) {
            return [
                'id' => $kriteria->id,
                'nama' => $kriteria->nama_kriteria,
                'key' => $this->getKriteriaKey($kriteria->nama_kriteria),
                'icon' => $this->getKriteriaIcon($kriteria->nama_kriteria),
                'sub_kriterias' => $kriteria->subKriterias->map(function ($sub) {
                    return [
                        'id' => $sub->id,
                        'nama' => $sub->nama_sub_kriteria,
                    ];
                })
            ];
        });
    }

    /**
     * Get sub kriteria structure with parameter nilai
     */
    private function getSubKriteriaStructure()
    {
        return SubKriteria::with(['kriteriaUtama', 'parameterNilais' => function($query) {
            $query->orderBy('nilai_mentah', 'asc');
        }])
        ->orderBy('id', 'asc')
        ->get()
        ->groupBy(function($subKriteria) {
            return $subKriteria->kriteriaUtama->nama_kriteria ?? 'Unknown';
        })
        ->map(function ($subKriterias, $kriteriaName) {
            return $subKriterias->map(function ($subKriteria) {
                return [
                    'id' => $subKriteria->id,
                    'nama_sub_kriteria' => $subKriteria->nama_sub_kriteria,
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
        $allSubKriterias = $this->getSubKriteriaStructure();
        
        // Initialize kriteria data dynamically
        $kriteriaData = [];
        foreach ($allSubKriterias as $kriteriaName => $subKriterias) {
            $key = $this->getKriteriaKey($kriteriaName);
            $kriteriaData[$key] = [];
        }

        // Map existing penilaian by sub_kriteria_id
        $existingPenilaian = $kandidat->penilaian->keyBy('sub_kriteria_id');

        // Build complete structure
        foreach ($allSubKriterias as $kriteriaName => $subKriterias) {
            $kriteriaKey = $this->getKriteriaKey($kriteriaName);
            
            foreach ($subKriterias as $subKriteria) {
                $penilaian = $existingPenilaian->get($subKriteria['id']);
                
                $kriteriaData[$kriteriaKey][] = [
                    'id' => $subKriteria['id'],
                    'nama' => $subKriteria['nama_sub_kriteria'],
                    'nilai' => $penilaian ? ($penilaian->parameterNilai->nilai_mentah ?? null) : null,
                    'label' => $penilaian ? ($penilaian->parameterNilai->deskripsi ?? 'Belum dinilai') : 'Belum dinilai',
                    'parameter_nilais' => $subKriteria['parameter_nilais']
                ];
            }
        }

        // TENTUKAN STATUS DAN SKOR BERDASARKAN STRUKTUR BARU
        $status = 'pending';
        $skor = null;
        $kategori = null;

        // Ambil dari hasil_perhitungan jika ada
        if ($kandidat->hasilPerhitungan) {
            $skor = $kandidat->hasilPerhitungan->skor_akhir_smart;
            $kategori = $kandidat->hasilPerhitungan->status_rekomendasi;
        }

        // Mapping status lama ke status untuk frontend
        if ($kandidat->status === 'dinilai' || $kandidat->status === 'final') {
            $status = 'sudah_dinilai';
        }

        return [
            'id' => $kandidat->id,
            'nama' => $kandidat->nama_kepala_keluarga,
            'id_pln' => $kandidat->id_pelanggan_pln,
            'lokasi' => $kandidat->alamat,
            'tanggal_daftar' => $kandidat->created_at->format('d M Y'),
            'status' => $status,
            'skor' => $skor,
            'kategori' => $kategori,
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
            'Konsumsi & Demografi' => 'konsumsi',
            
        ];

        if (!isset($mapping[$kriteriaName])) {
            // Bersihkan string dan buat key
            $key = strtolower(trim($kriteriaName));
            $key = preg_replace('/[^a-z0-9]+/', '_', $key);
            $key = trim($key, '_');
            return $key ?: 'umum'; // fallback ke 'umum' jika masih kosong
        }

        return $mapping[$kriteriaName];
    }

    /**
     * Get kriteria icon SVG path
     */
    private function getKriteriaIcon($kriteriaName)
    {
        $icons = [
            'Kondisi Fisik Rumah' => 'M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z',
            'Profil Ekonomi' => 'M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6',
            'Konsumsi & Demografi' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2',
        ];

        return $icons[$kriteriaName] ?? 'M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5';
    }

    // ... rest of controller methods (create, store, show, update, destroy) remain the same
    
    /**
     * Show the form for assessing a candidate
     */
    public function createOld($id)
    {
        try {
            $kandidat = CalonPenerima::findOrFail($id);
            
            if ($kandidat->penilaian()->exists()) {
                return redirect()
                    ->route('penilaian.show', $id)
                    ->with('info', 'Kandidat ini sudah dinilai. Anda dapat melihat hasilnya.');
            }

            $subKriterias = SubKriteria::with(['kriteriaUtama', 'parameterNilais' => function($query) {
                $query->orderBy('nilai_mentah', 'asc');
            }])->get()->groupBy('kriteriaUtama.nama');

            return view('dashboard.admin.penilaian.penilaian', compact('kandidat', 'subKriterias'));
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

    public function create($id)
    {
        try {
            $kandidat = CalonPenerima::findOrFail($id);
            
            // Cek apakah sudah dinilai
            if ($kandidat->penilaian()->exists() || $kandidat->status !== 'pending') {
                return redirect()
                    ->route('penilaian.show', $id)
                    ->with('info', 'Kandidat ini sudah dinilai. Anda dapat melihat hasilnya.');
            }

            // Ambil struktur kriteria dengan sub-kriteria dan parameter nilai
            $kriteriaData = KriteriaUtama::with(['subKriterias' => function($query) {
                $query->where('is_active', true)
                    ->orderBy('id', 'asc')
                    ->with(['parameterNilais' => function($q) {
                        $q->orderBy('nilai_mentah', 'asc');
                    }]);
            }])
            ->where('is_active', true)
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($kriteria) {
                return [
                    'id' => $kriteria->id,
                    'nama' => $kriteria->nama_kriteria,
                    'kode' => $kriteria->kode_kriteria,
                    'key' => $this->getKriteriaKey($kriteria->nama_kriteria),
                    'sub_kriterias' => $kriteria->subKriterias->map(function ($sub) {
                        return [
                            'id' => $sub->id,
                            'nama' => $sub->nama_sub_kriteria,
                            'kode' => $sub->kode_sub_kriteria,
                            'parameters' => $sub->parameterNilais->map(function ($param) {
                                return [
                                    'id' => $param->id,
                                    'deskripsi' => $param->deskripsi,
                                    'nilai' => $param->nilai_mentah,
                                    'urutan' => $param->urutan
                                ];
                            })
                        ];
                    })
                ];
            });

            return view('dashboard.surveyor.penilaian.penilaian', compact('kandidat', 'kriteriaData'));
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('Kandidat not found: ' . $id);
            
            return redirect()
                ->route('admin.master.penilaian')
                ->with('error', 'Kandidat tidak ditemukan');
                
        } catch (\Exception $e) {
            Log::error('Error loading penilaian form: ' . $e->getMessage(), [
                'kandidat_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()
                ->route('admin.master.penilaian')
                ->with('error', 'Terjadi kesalahan saat memuat form penilaian');
        }
    }

    /**
     * Store a newly created assessment
     */
    public function storeOld(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'calon_penerima_id' => 'required|exists:calon_penerimas,id',
            'penilaian' => 'required|array',
            'penilaian.*.sub_kriteria_id' => 'required|exists:sub_kriterias,id',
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

            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $kandidat = CalonPenerima::findOrFail($request->calon_penerima_id);

            if ($kandidat->penilaian()->exists()) {
                DB::rollBack();
                return redirect()->route('penilaian.show', $kandidat->id)
                    ->with('warning', 'Kandidat ini sudah dinilai sebelumnya');
            }

            $totalNilai = 0;
            $jumlahKriteria = count($request->penilaian);

            foreach ($request->penilaian as $item) {
                $parameterNilai = ParameterNilai::findOrFail($item['parameter_nilai_id']);
                
                $penilaian = new Penilaian([
                    'calon_penerima_id' => $kandidat->id,
                    'sub_kriteria_id' => $item['sub_kriteria_id'],
                    'parameter_nilai_id' => $parameterNilai->id,
                    'user_id' => auth()->id(),
                    'keterangan' => $item['keterangan'] ?? null,
                ]);

                $penilaian->nilai_normalisasi = $this->calculateNormalization(
                    $parameterNilai->nilai,
                    $item['sub_kriteria_id']
                );

                $penilaian->save();
                $totalNilai += $parameterNilai->nilai;
            }

            $skorAkhir = $jumlahKriteria > 0 ? round(($totalNilai / $jumlahKriteria) * 25) : 0;
            
            $kandidat->update([
                'status' => 'sudah_dinilai',
                'skor_akhir' => $skorAkhir,
                'kategori' => $this->getKategori($skorAkhir)
            ]);

            DB::commit();

            return redirect()->route('penilaian.show', $kandidat->id)
                ->with('success', 'Penilaian berhasil disimpan dengan skor ' . $skorAkhir);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving penilaian: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan penilaian');
        }
    }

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

            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Terjadi kesalahan validasi data');
        }

        DB::beginTransaction();

        try {
            $kandidat = CalonPenerima::findOrFail($request->calon_penerima_id);

            // Cek apakah sudah dinilai
            if ($kandidat->penilaian()->exists()) {
                DB::rollBack();
                
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Kandidat ini sudah dinilai sebelumnya',
                        'redirect' => route('penilaian.show', $kandidat->id)
                    ], 400);
                }

                return redirect()->route('penilaian.show', $kandidat->id)
                    ->with('warning', 'Kandidat ini sudah dinilai sebelumnya');
            }

            // Simpan setiap penilaian
            $savedPenilaian = [];
            foreach ($request->penilaian as $item) {
                $parameterNilai = ParameterNilai::findOrFail($item['parameter_nilai_id']);
                
                $penilaian = new Penilaian([
                    'calon_penerima_id' => $kandidat->id,
                    'sub_kriteria_id' => $item['sub_kriteria_id'],
                    'parameter_nilai_id' => $parameterNilai->id,
                    'user_id' => auth()->id(),
                    'keterangan' => $item['keterangan'] ?? null,
                ]);

                // Hitung nilai normalisasi
                $penilaian->nilai_normalisasi = $this->calculateNormalization(
                    $parameterNilai->nilai_mentah,
                    $item['sub_kriteria_id']
                );

                $penilaian->save();
                $savedPenilaian[] = $penilaian;
            }

            // Update status kandidat menjadi 'dinilai'
            $kandidat->update([
                'status' => 'dinilai'
            ]);

            DB::commit();

            Log::info('Penilaian berhasil disimpan', [
                'kandidat_id' => $kandidat->id,
                'user_id' => auth()->id(),
                'total_penilaian' => count($savedPenilaian)
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Penilaian berhasil disimpan. Silakan lakukan perhitungan SMART untuk mendapatkan skor akhir.',
                    'redirect' => route('admin.master.penilaian'),
                    'data' => [
                        'kandidat_id' => $kandidat->id,
                        'total_penilaian' => count($savedPenilaian)
                    ]
                ], 200);
            }

            return redirect()->route('admin.master.penilaian')
                ->with('success', 'Penilaian berhasil disimpan. Silakan lakukan perhitungan SMART untuk mendapatkan skor akhir.');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            Log::error('Model not found saat menyimpan penilaian: ' . $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return redirect()->back()
                ->with('error', 'Data tidak ditemukan')
                ->withInput();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving penilaian: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'kandidat_id' => $request->calon_penerima_id ?? null
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menyimpan penilaian'
                ], 500);
            }

            return redirect()->back()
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
                'penilaian.subKriteria.kriteriaUtama',
                'penilaian.parameterNilai',
                'penilaian.user'
            ])->findOrFail($id);

            if (!$kandidat->penilaian()->exists()) {
                return redirect()->route('penilaian.create', $id)
                    ->with('info', 'Kandidat ini belum dinilai.');
            }

            $penilaianByKriteria = $kandidat->penilaian->groupBy(function($item) {
                return $item->subKriteria->kriteriaUtama->nama;
            });

            return view('penilaian.show', compact('kandidat', 'penilaianByKriteria'));
        } catch (\Exception $e) {
            Log::error('Error showing penilaian: ' . $e->getMessage());

            return redirect()->route('penilaian.index')
                ->with('error', 'Terjadi kesalahan saat memuat detail penilaian');
        }
    }

    private function calculateNormalization($nilai, $subKriteriaId)
    {
        try {
            $minNilai = ParameterNilai::where('sub_kriteria_id', $subKriteriaId)
                ->min('nilai_mentah');
            $maxNilai = ParameterNilai::where('sub_kriteria_id', $subKriteriaId)
                ->max('nilai_mentah');

            // Jika min dan max sama, return 1 (perfect score)
            if ($maxNilai == $minNilai) {
                return 1.0000;
            }

            // Formula normalisasi: (nilai - min) / (max - min)
            $normalized = ($nilai - $minNilai) / ($maxNilai - $minNilai);
            
            return round($normalized, 4);
        } catch (\Exception $e) {
            Log::error('Error calculating normalization: ' . $e->getMessage());
            return 0.0000;
        }
    }

    private function getKategori($skor)
    {
        if ($skor >= 80) return 'Prioritas Tinggi';
        if ($skor >= 60) return 'Prioritas Menengah';
        if ($skor >= 40) return 'Prioritas Rendah';
        return 'Tidak Prioritas';
    }
}
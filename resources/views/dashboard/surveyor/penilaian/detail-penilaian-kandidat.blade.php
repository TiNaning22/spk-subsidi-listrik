@extends('layouts.app')
@section('page_title', 'Detail Penilaian Kandidat')
@section('content')

<div class="space-y-6">
    {{-- Header with Back Button --}}
    <div class="bg-pln-darkblue rounded-lg shadow-md p-6 text-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.master.penilaian') }}" 
                   class="p-2 hover:bg-white/10 rounded-lg transition-colors">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold mb-2">Detail Penilaian</h1>
                    <p class="text-pln-softblue">Hasil penilaian lengkap kandidat</p>
                </div>
            </div>
            @if($periodeAktif)
            <div class="text-right">
                <span class="px-4 py-2 bg-white/20 rounded-lg text-sm inline-block">
                    Periode: {{ $periodeAktif->nama_periode }}
                </span>
            </div>
            @endif
        </div>
    </div>

    {{-- Kandidat Info Card --}}
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
        <div class="flex items-start justify-between">
            <div class="flex items-start space-x-4">
                {{-- Avatar --}}
                {{-- <div class="w-16 h-16 bg-gradient-to-br from-pln-darkblue to-pln-lightblue rounded-full flex items-center justify-center text-white font-bold text-2xl">
                    {{ substr($kandidat->nama_kepala_keluarga, 0, 1) }}
                </div> --}}

                {{-- Info --}}
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $kandidat->nama_kepala_keluarga }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex items-center space-x-2 text-sm text-gray-600">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span>{{ $kandidat->id_pelanggan_pln }}</span>
                        </div>
                        <div class="flex items-center space-x-2 text-sm text-gray-600">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <span>{{ $kandidat->alamat ?? 'N/A' }}</span>
                        </div>
                        <div class="flex items-center space-x-2 text-sm text-gray-600">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <span>{{ \Carbon\Carbon::parse($kandidat->created_at)->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Score Card --}}
            @if($kandidat->hasilPerhitungan)
            <div class="text-center bg-pln-darkblue text-white rounded-lg p-6 min-w-[150px]">
                <div class="text-sm font-medium mb-1">Skor Akhir</div>
                <div class="text-4xl font-bold mb-2">{{ number_format($kandidat->hasilPerhitungan->skor_akhir_smart, 2 ) }}</div>
                <div class="inline-block px-3 py-1 rounded-full text-xs font-semibold"
                     style="background-color: {{ $kandidat->hasilPerhitungan->status_rekomendasi === 'Layak' ? '#10b981' : '#ef4444' }}">
                    {{ $kandidat->hasilPerhitungan->status_rekomendasi }}
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Assessment Info --}}
    @if($kandidat->penilaian->first())
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-start space-x-3">
            <svg class="w-5 h-5 text-blue-600 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="16" x2="12" y2="12"></line>
                <line x1="12" y1="8" x2="12.01" y2="8"></line>
            </svg>
            <div class="flex-1">
                <div class="text-sm text-blue-800">
                    <span class="font-semibold">Dinilai oleh:</span> 
                    {{ $kandidat->penilaian->first()->user->name ?? 'Unknown' }}
                </div>
                <div class="text-xs text-blue-600 mt-1">
                    {{ \Carbon\Carbon::parse($kandidat->penilaian->first()->created_at)->format('d M Y, H:i') }}
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Penilaian Detail by Kriteria --}}
    <div class="space-y-6">
        @forelse($penilaianByKriteria as $namaKriteria => $penilaianItems)
        <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
            {{-- Kriteria Header --}}
            <div class="bg-pln-darkblue text-white px-6 py-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold flex items-center space-x-2">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 11l3 3L22 4"></path>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                        <span>{{ $namaKriteria }}</span>
                    </h3>
                    <span class="bg-white/20 px-3 py-1 rounded-full text-sm">
                        {{ $penilaianItems->count() }} Sub-kriteria
                    </span>
                </div>
            </div>

            {{-- Sub Kriteria List --}}
            <div class="divide-y divide-gray-200">
                @foreach($penilaianItems as $penilaian)
                <div class="p-6 hover:bg-gray-50 transition-colors">
                    <div class="flex items-start justify-between">
                        {{-- Sub Kriteria Info --}}
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900 mb-2 flex items-center space-x-2">
                                <svg class="w-4 h-4 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="9 11 12 14 22 4"></polyline>
                                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                </svg>
                                <span>{{ $penilaian->subKriteria->nama_sub_kriteria }}</span>
                            </h4>
                            
                            {{-- Parameter Info --}}
                            @if($penilaian->parameterNilai)
                            <div class="mt-3 bg-gray-50 rounded-lg p-4 border border-gray-200">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <div class="text-xs text-gray-500 mb-1">Parameter Terpilih</div>
                                        <div class="font-medium text-gray-900">
                                            {{ $penilaian->parameterNilai->deskripsi }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500 mb-1">Nilai</div>
                                        <div class="flex items-center space-x-2">
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-bold text-white"
                                                  style="background-color: {{ $penilaian->parameterNilai->nilai_mentah == 4 ? '#10b981' : ($penilaian->parameterNilai->nilai_mentah == 3 ? '#3b82f6' : ($penilaian->parameterNilai->nilai_mentah == 2 ? '#f59e0b' : '#ef4444')) }}">
                                                {{ $penilaian->parameterNilai->nilai_mentah }}
                                            </span>
                                            {{-- <span class="text-sm text-gray-600">dari 4</span> --}}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500 mb-1">Bobot Sub-kriteria</div>
                                        <div class="font-medium text-gray-900">
                                            {{ number_format($penilaian->subKriteria->bobot_lokal, 2) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            {{-- Catatan Penilaian --}}
                            @if($penilaian->catatan)
                            <div class="mt-3 flex items-start space-x-2 text-sm text-gray-600">
                                <svg class="w-4 h-4 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                                <span class="italic">{{ $penilaian->keterangan }}</span>
                            </div>
                            @endif
                        </div>

                        {{-- Score Badge --}}
                        {{-- <div class="ml-4">
                            <div class="flex items-center justify-center w-16 h-16 rounded-full font-bold text-white text-lg"
                                 style="background: linear-gradient(135deg, {{ $penilaian->parameterNilai->nilai_parameter == 4 ? '#10b981, #059669' : ($penilaian->parameterNilai->nilai_parameter == 3 ? '#3b82f6, #2563eb' : ($penilaian->parameterNilai->nilai_parameter == 2 ? '#f59e0b, #d97706' : '#ef4444, #dc2626')) }})">
                                {{ $penilaian->parameterNilai->nilai_mentah ?? 'N/A' }}
                            </div>
                        </div> --}}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
            <svg class="w-12 h-12 text-yellow-500 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
            <h3 class="text-lg font-semibold text-yellow-800 mb-2">Belum Ada Penilaian</h3>
            <p class="text-yellow-700">Kandidat ini belum memiliki data penilaian.</p>
        </div>
        @endforelse
    </div>

    {{-- Action Buttons --}}
    <div class="flex items-center justify-between bg-white rounded-lg shadow-md border border-gray-200 p-6">
        <a href="{{ route('admin.master.penilaian') }}" 
           class="flex items-center space-x-2 px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors font-medium">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
            <span>Kembali ke Daftar</span>
        </a>

        <div class="flex items-center space-x-3">
            @if($kandidat->hasilPerhitungan)
            <a href="{{ route('hasil.show', $kandidat->id) }}" 
               class="flex items-center space-x-2 px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors font-medium shadow-md">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M2 20h20"></path>
                    <path d="M9 8h6"></path>
                    <path d="M9 12h6"></path>
                    <path d="M4 4h16v4H4z"></path>
                    <path d="M4 8v12"></path>
                    <path d="M20 8v12"></path>
                </svg>
                <span>Lihat Hasil SMART</span>
            </a>
            @endif
            
            <button onclick="window.print()" 
                    class="flex items-center space-x-2 px-6 py-3 bg-pln-lightblue hover:bg-pln-darkblue text-white rounded-lg transition-colors font-medium shadow-md">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect x="6" y="14" width="12" height="8"></rect>
                </svg>
                <span>Cetak Detail</span>
            </button>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print { display: none !important; }
    body { background: white; }
    .shadow-md, .shadow-lg { box-shadow: none !important; }
}
</style>

@endsection
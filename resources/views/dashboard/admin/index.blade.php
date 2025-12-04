@extends('layouts.app')
@section('Dashboard', 'Dashboard Admin')
@section('content')

<div class="space-y-6">
    {{-- Welcome Section --}}
    <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue rounded-lg shadow-md p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p class="text-pln-softblue opacity-90">Kelola sistem verifikasi subsidi listrik dengan mudah</p>
            </div>
            <svg class="w-20 h-20 opacity-20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"></path>
            </svg>
        </div>
    </div>

    {{-- Period Selector --}}
    @if($periodeList && count($periodeList) > 0)
    <div class="bg-white rounded-lg shadow-md p-4">
        <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-4">
            <label for="periode" class="text-sm font-medium text-gray-700">Pilih Periode:</label>
            <select name="periode" id="periode" onchange="this.form.submit()" 
                    class="border-gray-300 rounded-lg shadow-sm focus:border-pln-lightblue focus:ring focus:ring-pln-lightblue focus:ring-opacity-50">
                @foreach($periodeList as $periode)
                    <option value="{{ $periode->id }}" {{ $periodeAktif && $periodeAktif->id == $periode->id ? 'selected' : '' }}>
                        {{ $periode->nama }} ({{ \Carbon\Carbon::parse($periode->tanggal_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($periode->tanggal_selesai)->format('d M Y') }})
                    </option>
                @endforeach
            </select>
        </form>
    </div>
    @endif

    {{-- Error Message --}}
    @if(isset($error))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
        <span class="block sm:inline">{{ $error }}</span>
    </div>
    @endif

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Total Surveyor Card --}}
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 p-6 border-l-4 border-pln-lightblue">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Surveyor</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($stats['total_surveyor'] ?? 0) }}</p>
                    @if(isset($monthlyComparison['surveyor']))
                        <p class="text-xs {{ $monthlyComparison['surveyor']['is_increase'] ? 'text-green-600' : 'text-red-600' }} mt-1">
                            {{ $monthlyComparison['surveyor']['label'] }} {{ number_format($monthlyComparison['surveyor']['persentase_perubahan'], 1) }}% dari bulan lalu
                        </p>
                    @endif
                </div>
                <div class="bg-pln-softblue p-3 rounded-lg">
                    <svg class="w-8 h-8 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Data Penilaian Masuk Card --}}
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Data Penilaian Masuk</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($stats['total_input'] ?? 0) }}</p>
                    @if(isset($stats['persentase_menunggu']) && $stats['persentase_menunggu'] > 0)
                        <p class="text-xs text-orange-600 mt-1">{{ $stats['menunggu_verifikasi'] ?? 0 }} menunggu verifikasi</p>
                    @endif
                </div>
                <div class="bg-orange-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-orange-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Rekomendasi Layak Card --}}
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Rekomendasi Layak</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($stats['layak_subsidi'] ?? 0) }}</p>
                    @if(isset($stats['persentase_layak']) && $stats['persentase_layak'] > 0)
                        <p class="text-xs text-green-600 mt-1">{{ number_format($stats['persentase_layak'], 1) }}% dari total</p>
                    @endif
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Rekomendasi Tidak Layak Card --}}
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Rekomendasi Tidak Layak</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($stats['tidak_layak'] ?? 0) }}</p>
                    @if(isset($stats['persentase_tidak_layak']) && $stats['persentase_tidak_layak'] > 0)
                        <p class="text-xs text-red-600 mt-1">{{ number_format($stats['persentase_tidak_layak'], 1) }}% dari total</p>
                    @endif
                </div>
                <div class="bg-red-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 p-4 rounded mb-4">
        <h4 class="font-bold">Debug Chart Data:</h4>
        <pre class="text-xs">@json($chartData, JSON_PRETTY_PRINT)</pre>
        <p>Total Data: {{ $chartData['total'] ?? 0 }}</p>
        <p>Chart Data Exists: {{ isset($chartData) ? 'Yes' : 'No' }}</p>
        <p>Chart Data Array: {{ is_array($chartData ?? []) ? 'Yes' : 'No' }}</p>
    </div> --}}

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Grafik Rekomendasi --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Status Rekomendasi</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        @if($periodeAktif)
                            Periode: {{ $periodeAktif->nama }}
                        @else
                            Belum ada periode aktif
                        @endif
                    </p>
                </div>

                {{-- Bar Chart --}}
                @if(isset($chartData['total']) && $chartData['total'] > 0)
                    <div x-data="{
                        data: [
                            { 
                                label: 'Layak', 
                                value: {{ $chartData['data'][0] ?? 0 }},
                                percentage: {{ $chartData['percentages'][0] ?? 0 }}, 
                                hovered: false, 
                                class: 'bg-gradient-to-t from-pln-lightblue to-pln-lightblue' 
                            },
                            { 
                                label: 'Menunggu', 
                                value: {{ $chartData['data'][1] ?? 0 }},
                                percentage: {{ $chartData['percentages'][1] ?? 0 }}, 
                                hovered: false, 
                                class: 'bg-gradient-to-t from-orange-400 to-orange-500' 
                            },
                            { 
                                label: 'Tidak Layak', 
                                value: {{ $chartData['data'][2] ?? 0 }},
                                percentage: {{ $chartData['percentages'][2] ?? 0 }}, 
                                hovered: false, 
                                class: 'bg-gradient-to-t from-red-400 to-red-500' 
                            }
                        ]
                    }" class="space-y-4">
                        <div class="flex items-end justify-around h-64 bg-gray-50 rounded-lg p-4">
                            <template x-for="(item, index) in data" :key="index">
                                <div class="flex flex-col items-center gap-2 flex-1 max-w-[120px]">
                                    <div 
                                        :style="'height: ' + (item.percentage > 0 ? item.percentage : 5) + '%'"
                                        class="w-full rounded-t-lg shadow-md transition-all duration-300 hover:shadow-lg relative"
                                        :class="item.class"
                                        @mouseenter="item.hovered = true"
                                        @mouseleave="item.hovered = false">
                                        <div x-show="item.hovered" 
                                            x-transition
                                            class="absolute inset-0 flex flex-col items-center justify-center text-white text-xs font-bold bg-black bg-opacity-20 rounded-t-lg">
                                            <span x-text="item.value"></span>
                                            <span x-text="'(' + item.percentage + '%)'"></span>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <span class="text-xs font-medium text-gray-600 block" x-text="item.label"></span>
                                        <span class="text-xs text-gray-500 block mt-1" x-text="item.value"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Legend --}}
                        <div class="grid grid-cols-3 gap-4 pt-4 border-t">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 bg-gradient-to-r from-pln-lightblue to-pln-lightblue rounded-full"></div>
                                <span class="text-sm text-gray-600">Layak ({{ $chartData['data'][0] ?? 0 }})</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 bg-gradient-to-r from-orange-400 to-orange-500 rounded-full"></div>
                                <span class="text-sm text-gray-600">Menunggu ({{ $chartData['data'][1] ?? 0 }})</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 bg-gradient-to-r from-red-400 to-red-500 rounded-full"></div>
                                <span class="text-sm text-gray-600">Tidak Layak ({{ $chartData['data'][2] ?? 0 }})</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-16 bg-gray-50 rounded-lg">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                        <p class="text-gray-500 font-medium">Belum ada data perhitungan</p>
                        <p class="text-sm text-gray-400 mt-1">
                            @if(!$periodeAktif)
                                Silakan pilih periode terlebih dahulu
                            @else
                                Belum ada hasil perhitungan untuk periode ini
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Quick Tasks --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Tugas Cepat</h3>
            
            <div class="space-y-3">
                {{-- Task Item 1 --}}
                <a href="{{ route('admin.kriteria') }}" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-pln-lightblue group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="1"></circle>
                            <path d="M12 1v6m0 6v6"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 group-hover:text-pln-darkblue">Setup Kriteria</p>
                        <p class="text-xs text-gray-500 truncate">Konfigurasi kriteria penilaian</p>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-pln-lightblue transition-colors flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>

                {{-- Task Item 2 --}}
                <a href="{{ route('hasil.perhitungan') }}" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-purple-500 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 group-hover:text-pln-darkblue">Lihat Laporan</p>
                        <p class="text-xs text-gray-500 truncate">Hasil perhitungan akhir</p>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-pln-lightblue transition-colors flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>

                {{-- Task Item 3 --}}
                <a href="{{ route('admin.user') }}" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue">
                    <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-pink-500 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 group-hover:text-pln-darkblue">Kelola Pengguna</p>
                        <p class="text-xs text-gray-500 truncate">Atur akun surveyor</p>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-pln-lightblue transition-colors flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
            </div>

            {{-- <a href="{{ route('admin.calon-penerima.index') }}" class="mt-4 flex items-center justify-center gap-2 w-full py-2.5 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg font-medium hover:shadow-lg transition-all duration-200">
                <span>Lihat Data Kandidat</span>
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </a> --}}
        </div>
    </div>

    {{-- Recent Activities --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Aktivitas Terbaru</h3>
            <p class="text-sm text-gray-500 mt-1">Data terbaru dari sistem</p>
        </div>

        @if(isset($recentData) && count($recentData) > 0)
            <div class="space-y-4">
                @foreach($recentData as $data)
                <div class="flex items-start gap-4 pb-4 border-b last:border-b-0">
                    <div class="w-10 h-10 {{ $data['status_class'] }} rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        @if($data['status'] === 'Layak')
                            <svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        @elseif($data['status'] === 'Tidak Layak')
                            <svg class="w-5 h-5 text-red-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        @else
                            <svg class="w-5 h-5 text-orange-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">{{ $data['nama'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $data['no_id'] }} - {{ $data['alamat'] }} • 
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $data['status_class'] }}">
                                {{ $data['status_label'] }}
                            </span>
                            • {{ $data['tanggal_input'] }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <p class="text-gray-500">Belum ada aktivitas terbaru</p>
            </div>
        @endif
    </div>
</div>

{{-- <script>
    function chartData() {
        return {
            data: [
                { 
                    label: 'Layak', 
                    value: {{ $chartData['data'][0] ?? 0 }},
                    percentage: {{ $chartData['percentages'][0] ?? 0 }}, 
                    hovered: false, 
                    class: 'bg-gradient-to-t from-pln-lightblue to-pln-lightblue' 
                },
                { 
                    label: 'Menunggu', 
                    value: {{ $chartData['data'][1] ?? 0 }},
                    percentage: {{ $chartData['percentages'][1] ?? 0 }}, 
                    hovered: false, 
                    class: 'bg-gradient-to-t from-orange-400 to-orange-500' 
                },
                { 
                    label: 'Tidak Layak', 
                    value: {{ $chartData['data'][2] ?? 0 }},
                    percentage: {{ $chartData['percentages'][2] ?? 0 }}, 
                    hovered: false, 
                    class: 'bg-gradient-to-t from-red-400 to-red-500' 
                }
            ]
        }
    }
</script> --}}

@endsection
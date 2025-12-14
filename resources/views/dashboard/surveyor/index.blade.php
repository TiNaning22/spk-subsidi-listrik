@extends('layouts.app')
@section('page_title', 'Dashboard Surveyor')
@section('content')

<div class="space-y-6">
    {{-- Welcome Section --}}
    <div class="bg-pln-darkblue rounded-lg shadow-md p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
                <p class="text-pln-softblue opacity-90">Kelola data calon penerima subsidi listrik dengan efisien</p>
            </div>
            <svg class="w-20 h-20 opacity-20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"></path>
            </svg>
        </div>
    </div>

    {{-- Periode Selection --}}
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <select id="periodeSelect" class="block appearance-none w-full bg-white border border-gray-300 text-gray-700 py-2 px-4 pr-8 rounded-lg leading-tight focus:outline-none focus:bg-white focus:border-blue-500">
                        <option value="">Pilih Periode</option>
                        @foreach($periodeList as $periode)
                            <option value="{{ $periode->id }}" {{ $periodeAktif && $periodeAktif->id == $periode->id ? 'selected' : '' }}>
                                {{ $periode->nama_periode }} - {{ $periode->tahun }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                        </svg>
                    </div>
                </div>
                
                @if($periodeAktif)
                    <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                        Periode Aktif: {{ $periodeAktif->nama_periode }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Grafik Hasil Perhitungan --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Hasil Perhitungan</h3>
                            <p class="text-sm text-gray-500 mt-1">Distribusi calon penerima</p>
                        </div>
                    </div>
                </div>

                @php
                    // Hitung stroke lengths untuk chart dari chartData
                    $total = max($chartData['total'] ?? 1, 1); // Prevent division by zero
                    $layak = $chartData['data'][0] ?? 0;
                    $dinilai = $chartData['data'][1] ?? 0;
                    $menunggu = $chartData['data'][2] ?? 0;
                    $tidakLayak = $chartData['data'][3] ?? 0;
                    
                    $circumference = 440;
                    $layakStroke = ($layak / $total) * $circumference;
                    $dinilaiStroke = ($dinilai / $total) * $circumference;
                    $menungguStroke = ($menunggu / $total) * $circumference;
                    $tidakLayakStroke = ($tidakLayak / $total) * $circumference;
                    
                    // Calculate offsets
                    $layakOffset = 0;
                    $dinilaiOffset = -$layakStroke;
                    $menungguOffset = $dinilaiOffset - $dinilaiStroke;
                    $tidakLayakOffset = $menungguOffset - $menungguStroke;
                @endphp

                {{-- Modern Pie Chart --}}
                <div class="space-y-6">
                    <div class="flex justify-center items-center h-80 relative">
                        {{-- SVG Donut Chart with Animation --}}
                        <svg class="w-80 h-80 transform -rotate-90" viewBox="0 0 200 200">
                            {{-- Background Track --}}
                            <circle cx="100" cy="100" r="70" 
                                    fill="none" 
                                    stroke="#f3f4f6" 
                                    stroke-width="28"
                                    class="drop-shadow-sm">
                            </circle>
                            
                            {{-- Layak Segment --}}
                            <circle cx="100" cy="100" r="70" 
                                    fill="none" 
                                    stroke="#14a2ba" 
                                    stroke-width="28"
                                    stroke-dasharray="{{ $layakStroke }} {{ $circumference }}"
                                    stroke-dashoffset="{{ $layakOffset }}"
                                    class="transition-all duration-500 hover:stroke-width-32 cursor-pointer drop-shadow-lg chart-segment"
                                    data-label="Layak"
                                    data-value="{{ $stats['layak_subsidi'] }}"
                                    data-percentage="{{ $stats['persentase_layak'] ?? 0 }}%"
                                    stroke-linecap="round">
                            </circle>
                            
                            {{-- Dinilai Segment --}}
                            <circle cx="100" cy="100" r="70" 
                                    fill="none" 
                                    stroke="#3b82f6" 
                                    stroke-width="28"
                                    stroke-dasharray="{{ $dinilaiStroke }} {{ $circumference }}"
                                    stroke-dashoffset="{{ $dinilaiOffset }}"
                                    class="transition-all duration-500 hover:stroke-width-32 cursor-pointer drop-shadow-lg chart-segment"
                                    data-label="Dinilai"
                                    data-value="{{ $stats['dinilai'] ?? 0 }}"
                                    data-percentage="{{ $stats['persentase_dinilai'] ?? 0 }}%"
                                    stroke-linecap="round">
                            </circle>
                            
                            {{-- Menunggu Segment --}}
                            <circle cx="100" cy="100" r="70" 
                                    fill="none" 
                                    stroke="#f59e0b" 
                                    stroke-width="28"
                                    stroke-dasharray="{{ $menungguStroke }} {{ $circumference }}"
                                    stroke-dashoffset="{{ $menungguOffset }}"
                                    class="transition-all duration-500 hover:stroke-width-32 cursor-pointer drop-shadow-lg chart-segment"
                                    data-label="Menunggu"
                                    data-value="{{ $stats['menunggu_verifikasi'] ?? 0 }}"
                                    data-percentage="{{ $stats['persentase_menunggu'] ?? 0 }}%"
                                    stroke-linecap="round">
                            </circle>
                            
                            {{-- Tidak Layak Segment --}}
                            <circle cx="100" cy="100" r="70" 
                                    fill="none" 
                                    stroke="#ef4444" 
                                    stroke-width="28"
                                    stroke-dasharray="{{ $tidakLayakStroke }} {{ $circumference }}"
                                    stroke-dashoffset="{{ $tidakLayakOffset }}"
                                    class="transition-all duration-500 hover:stroke-width-32 cursor-pointer drop-shadow-lg chart-segment"
                                    data-label="Tidak Layak"
                                    data-value="{{ $stats['tidak_layak'] ?? 0 }}"
                                    data-percentage="{{ $stats['persentase_tidak_layak'] ?? 0 }}%"
                                    stroke-linecap="round">
                            </circle>
                        </svg>

                        {{-- Center Content with Glassmorphism --}}
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <div class="text-center bg-white/80 backdrop-blur-sm rounded-full p-8 shadow-inner">
                                <p class="text-5xl font-bold text-gray-800 mb-1" id="chartCenterValue">{{ $stats['total_input'] ?? 0 }}</p>
                                <p class="text-sm text-gray-500 font-medium" id="chartCenterLabel">Total Data</p>
                            </div>
                        </div>
                    </div>

                    {{-- Modern Legend with Stats Cards --}}
                    <div class="grid grid-cols-4 gap-4">
                        <div class="bg-gradient-to-br from-cyan-50 to-cyan-100/50 rounded-xl p-4 border border-cyan-200 hover:shadow-md transition-all duration-300 cursor-pointer legend-card" data-segment="0">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-4 h-4 bg-gradient-to-br from-pln-lightblue to-cyan-600 rounded-full shadow-sm"></div>
                                <p class="text-xs font-bold text-gray-700 uppercase tracking-wide">Layak</p>
                            </div>
                            <p class="text-2xl font-bold text-gray-900 mb-1">{{ $stats['layak_subsidi'] }}</p>
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-gradient-to-r from-pln-lightblue to-cyan-600 h-full rounded-full" style="width: {{ $stats['persentase_layak'] ?? 0 }}%"></div>
                                </div>
                                <span class="text-xs font-semibold text-gray-600">{{ $stats['persentase_layak'] ?? 0 }}%</span>
                            </div>
                        </div>
                        
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100/50 rounded-xl p-4 border border-blue-200 hover:shadow-md transition-all duration-300 cursor-pointer legend-card" data-segment="1">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-4 h-4 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full shadow-sm"></div>
                                <p class="text-xs font-bold text-gray-700 uppercase tracking-wide">Dinilai</p>
                            </div>
                            <p class="text-2xl font-bold text-gray-900 mb-1">{{ $stats['dinilai'] ?? 0 }}</p>
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-gradient-to-r from-blue-400 to-blue-600 h-full rounded-full" style="width: {{ $stats['persentase_dinilai'] ?? 0 }}%"></div>
                                </div>
                                <span class="text-xs font-semibold text-gray-600">{{ $stats['persentase_dinilai'] ?? 0 }}%</span>
                            </div>
                        </div>
                        
                        <div class="bg-gradient-to-br from-amber-50 to-amber-100/50 rounded-xl p-4 border border-amber-200 hover:shadow-md transition-all duration-300 cursor-pointer legend-card" data-segment="2">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-4 h-4 bg-gradient-to-r from-amber-400 to-amber-600 rounded-full shadow-sm"></div>
                                <p class="text-xs font-bold text-gray-700 uppercase tracking-wide">Menunggu</p>
                            </div>
                            <p class="text-2xl font-bold text-gray-900 mb-1">{{ $stats['menunggu_verifikasi'] ?? 0 }}</p>
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-gradient-to-r from-amber-400 to-amber-600 h-full rounded-full" style="width: {{ $stats['persentase_menunggu'] ?? 0 }}%"></div>
                                </div>
                                <span class="text-xs font-semibold text-gray-600">{{ $stats['persentase_menunggu'] ?? 0 }}%</span>
                            </div>
                        </div>
                        
                        <div class="bg-gradient-to-br from-red-50 to-red-100/50 rounded-xl p-4 border border-red-200 hover:shadow-md transition-all duration-300 cursor-pointer legend-card" data-segment="3">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-4 h-4 bg-gradient-to-br from-red-500 to-red-600 rounded-full shadow-sm"></div>
                                <p class="text-xs font-bold text-gray-700 uppercase tracking-wide">Tidak Layak</p>
                            </div>
                            <p class="text-2xl font-bold text-gray-900 mb-1">{{ $stats['tidak_layak'] ?? 0 }}</p>
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-gradient-to-r from-red-500 to-red-600 h-full rounded-full" style="width: {{ $stats['persentase_tidak_layak'] ?? 0 }}%"></div>
                                </div>
                                <span class="text-xs font-semibold text-gray-600">{{ $stats['persentase_tidak_layak'] ?? 0 }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions untuk Surveyor --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
            
            <div class="space-y-3">
                {{-- Input Data Baru --}}
                <a href="/tambah-calon-penerima" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-pln-lightblue group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 group-hover:text-pln-darkblue">Input Data Baru</p>
                        <p class="text-xs text-gray-500 truncate">Tambah calon penerima</p>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-pln-lightblue transition-colors flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>

                {{-- Verifikasi Data --}}
                <a href="/master/penilaian" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue relative">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-green-500 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 group-hover:text-pln-darkblue">Verifikasi Data</p>
                        <p class="text-xs text-gray-500 truncate">Tinjau {{ $stats['menunggu_verifikasi'] ?? 0 }} data pending</p>
                    </div>
                    <span class="inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1 bg-red-600 rounded-full group-hover:translate-x-0 transition-transform">{{ $stats['menunggu_verifikasi'] ?? 0 }}</span>
                </a>

                {{-- Lihat Laporan --}}
                <a href="/hasil/perhitungan" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-purple-500 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2v20m0-20a10 10 0 1 1 0 20 10 10 0 0 1 0-20z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 group-hover:text-pln-darkblue">Laporan Hasil</p>
                        <p class="text-xs text-gray-500 truncate">Lihat hasil perhitungan</p>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-pln-lightblue transition-colors flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>

                {{-- Download Template --}}
                {{-- <a href="#" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue">
                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-orange-500 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 group-hover:text-pln-darkblue">Download Template</p>
                        <p class="text-xs text-gray-500 truncate">Format input data</p>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-pln-lightblue transition-colors flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a> --}}
            </div>

            <a href="#" class="mt-4 flex items-center justify-center gap-2 w-full py-2.5 bg-pln-lightblue text-white rounded-lg font-medium hover:bg-pln-darkblue hover:shadow-lg transition-all duration-200">
                <span>Lihat Semua Aksi</span>
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </a>
        </div>
    </div>

    {{-- Data Terbaru --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Data Terbaru</h3>
                <p class="text-sm text-gray-500 mt-1">Calon penerima yang baru diinput</p>
            </div>
            <a href="#" class="text-pln-lightblue hover:text-pln-darkblue text-sm font-medium transition-colors">Lihat Semua →</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">No. ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Alamat</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Tanggal Input</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($recentData as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm font-medium text-gray-800">{{ $item['no_id'] ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $item['nama'] ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ Str::limit($item['alamat'] ?? '-', 50) }}</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold 
                                @if(($item['status'] ?? '') == 'Layak') bg-green-100 text-green-800
                                @elseif(($item['status'] ?? '') == 'Sedang Dinilai') bg-blue-100 text-blue-800
                                @elseif(($item['status'] ?? '') == 'Menunggu') bg-amber-100 text-amber-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ $item['status'] ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $item['tanggal_input'] ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="mt-2">Tidak ada data terbaru</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @keyframes chartGrow {
        from {
            stroke-dashoffset: 440;
        }
    }
    
    .chart-segment {
        animation: chartGrow 1s ease-out;
    }
    
    .legend-card:hover {
        transform: translateY(-2px);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const segments = document.querySelectorAll('.chart-segment');
        const centerValue = document.getElementById('chartCenterValue');
        const centerLabel = document.getElementById('chartCenterLabel');
        const legendCards = document.querySelectorAll('.legend-card');
        const periodeSelect = document.getElementById('periodeSelect');
        
        // Chart segment hover effect
        segments.forEach((segment, index) => {
            segment.addEventListener('mouseenter', function() {
                const label = this.getAttribute('data-label');
                const value = this.getAttribute('data-value');
                const percentage = this.getAttribute('data-percentage');
                
                centerValue.textContent = value;
                centerLabel.textContent = label + ' - ' + percentage;
                
                // Highlight corresponding legend
                legendCards[index].style.transform = 'translateY(-4px) scale(1.02)';
                legendCards[index].style.boxShadow = '0 10px 25px rgba(0,0,0,0.15)';
            });
            
            segment.addEventListener('mouseleave', function() {
                centerValue.textContent = '{{ $stats['total_input'] ?? 0 }}';
                centerLabel.textContent = 'Total Data';
                
                // Reset legend
                legendCards[index].style.transform = '';
                legendCards[index].style.boxShadow = '';
            });
        });
        
        // Legend card hover effect
        legendCards.forEach((card, index) => {
            card.addEventListener('mouseenter', function() {
                const segment = segments[index];
                const label = segment.getAttribute('data-label');
                const value = segment.getAttribute('data-value');
                const percentage = segment.getAttribute('data-percentage');
                
                centerValue.textContent = value;
                centerLabel.textContent = label + ' - ' + percentage;
                
                // Highlight segment
                segment.style.filter = 'brightness(1.1) drop-shadow(0 0 8px currentColor)';
            });
            
            card.addEventListener('mouseleave', function() {
                centerValue.textContent = '{{ $stats['total_input'] ?? 0 }}';
                centerLabel.textContent = 'Total Data';
                
                // Reset segment
                segments[index].style.filter = '';
            });
        });

        // Periode selection change handler
        if (periodeSelect) {
            periodeSelect.addEventListener('change', function() {
                const periodeId = this.value;
                if (periodeId) {
                    // Reload page dengan parameter periode
                    window.location.href = window.location.pathname + '?periode=' + periodeId;
                }
            });
        }
    });
</script>

@endsection
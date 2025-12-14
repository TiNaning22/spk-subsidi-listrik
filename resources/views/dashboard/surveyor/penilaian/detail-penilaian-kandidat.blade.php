@extends('layouts.app')
@section('page_title', 'Antrian Penilaian - Daftar Kandidat')
@section('content')

<div class="space-y-6" x-data="antrianManager()">
    {{-- Header dengan Periode Info --}}
    <div class="bg-pln-darkblue rounded-lg shadow-md p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Antrian Penilaian</h1>
                <p class="text-pln-softblue">Kelola daftar kandidat yang akan dinilai</p>
                @if($periodeAktif)
                <div class="mt-2 flex items-center space-x-2">
                    <span class="px-3 py-1 bg-white/20 rounded-full text-sm">
                        Periode: {{ $periodeAktif->nama_periode }}
                    </span>
                    <span class="text-sm text-pln-softblue">
                        {{ \Carbon\Carbon::parse($periodeAktif->tanggal_mulai)->format('d M Y') }} - 
                        {{ \Carbon\Carbon::parse($periodeAktif->tanggal_selesai)->format('d M Y') }}
                    </span>
                </div>
                @endif
            </div>
            <div class="text-right">
                {{-- <div class="text-2xl font-bold">{{ $totalKandidat }}</div> --}}
                <p class="text-sm opacity-90">Total Kandidat</p>
            </div>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <x-stats-card 
            title="Belum Dinilai"
            :value="$stats['belum_dinilai']"
            subtitle="Kandidat menunggu penilaian"
            borderColor="border-red-500"
            bgColor="bg-red-100"
        >
            <x-slot:icon>
                <svg class="w-6 h-6 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </x-slot:icon>
        </x-stats-card>

        <x-stats-card 
            title="Sudah Dinilai"
            :value="$stats['sudah_dinilai']"
            subtitle="Kandidat telah selesai dinilai"
            borderColor="border-green-500"
            bgColor="bg-green-100"
        >
            <x-slot:icon>
                <svg class="w-6 h-6 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </x-slot:icon>
        </x-stats-card>

        <x-stats-card 
            title="Rata-rata Skor"
            :value="$stats['rata_skor']"
            subtitle="Skor keseluruhan kandidat"
            borderColor="border-purple-500"
            bgColor="bg-purple-100"
        >
            <x-slot:icon>
                <svg class="w-6 h-6 text-purple-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="20" x2="12" y2="10"></line>
                    <line x1="18" y1="20" x2="18" y2="4"></line>
                    <line x1="6" y1="20" x2="6" y2="16"></line>
                </svg>
            </x-slot:icon>
        </x-stats-card>
    </div>

    {{-- Search & Filter Section --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            {{-- Search Input --}}
            <div class="flex-1">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        x-model="searchQuery"
                        class="block w-full pl-10 pr-3 py-4 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent text-lg"
                        placeholder="Cari nama kandidat atau nomor pelanggan...">
                </div>
            </div>

            {{-- Action Button (Hitung SMART) --}}
            @if($stats['sudah_dinilai'] > 0)
            <div class="md:w-auto">
                <form method="POST" action="{{ route('hasil.calculate') }}">
                    @csrf
                    <button type="submit"
                            class="w-full md:w-auto flex items-center justify-center gap-2 px-4 py-2.5 bg-pln-lightblue hover:bg-pln-darkblue text-white font-medium rounded-lg transition-all duration-200 shadow-md hover:shadow-lg active:scale-[0.98]">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M2 20h20"></path>
                            <path d="M9 8h6"></path>
                            <path d="M9 12h6"></path>
                            <path d="M4 4h16v4H4z"></path>
                            <path d="M4 8v12"></path>
                            <path d="M20 8v12"></path>
                        </svg>
                        <span>Hitung SMART</span>
                    </button>
                </form>
            </div>
            @endif
        </div>

        {{-- Filter Tabs --}}
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px space-x-8">
                <button 
                    @click="activeFilter = 'all'"
                    :class="activeFilter === 'all' ? 'border-pln-lightblue text-pln-darkblue font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-all duration-200">
                    Semua Kandidat
                    <span class="ml-2 bg-gray-100 text-gray-900 py-0.5 px-2 rounded-full text-xs">{{ $totalKandidat }}</span>
                </button>
                <button 
                    @click="activeFilter = 'pending'"
                    :class="activeFilter === 'pending' ? 'border-red-500 text-red-600 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-all duration-200">
                    Belum Dinilai
                    <span class="ml-2 bg-red-100 text-red-800 py-0.5 px-2 rounded-full text-xs">{{ $stats['belum_dinilai'] }}</span>
                </button>
                <button 
                    @click="activeFilter = 'completed'"
                    :class="activeFilter === 'completed' ? 'border-green-500 text-green-600 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-all duration-200">
                    Sudah Dinilai
                    <span class="ml-2 bg-green-100 text-green-800 py-0.5 px-2 rounded-full text-xs">{{ $stats['sudah_dinilai'] }}</span>
                </button>
            </nav>
        </div>
    </div>

    {{-- Kandidat List --}}
    <div class="space-y-4">
        <template x-for="kandidat in filteredKandidat" :key="kandidat.id">
            <div class="bg-white rounded-lg shadow-md border border-gray-200 hover:shadow-lg transition-all duration-200">
                <div class="p-6">
                    {{-- Header Row --}}
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-start space-x-4">
                            {{-- Avatar & Status --}}
                            <div class="relative">
                                <div class="w-12 h-12 bg-gradient-to-br from-pln-darkblue to-pln-lightblue rounded-full flex items-center justify-center text-white font-semibold text-lg"
                                     x-text="kandidat.nama.charAt(0)"></div>
                                <div class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full border-2 border-white flex items-center justify-center"
                                     :class="kandidat.status === 'pending' ? 'bg-red-500' : 'bg-green-500'">
                                    <svg x-show="kandidat.status === 'sudah_dinilai'" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <svg x-show="kandidat.status === 'pending'" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>

                            {{-- Kandidat Info --}}
                            <div>
                                <h3 class="text-xl font-bold text-gray-900" x-text="kandidat.nama"></h3>
                                <div class="flex items-center space-x-4 mt-1">
                                    <div class="flex items-center space-x-1 text-sm text-gray-600">
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                        <span x-text="kandidat.id_pln"></span>
                                    </div>
                                    <div class="flex items-center space-x-1 text-sm text-gray-600">
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                            <circle cx="12" cy="10" r="3"></circle>
                                        </svg>
                                        <span x-text="kandidat.lokasi"></span>
                                    </div>
                                    <div class="flex items-center space-x-1 text-sm text-gray-600">
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        <span x-text="kandidat.tanggal_daftar"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons & Score --}}
                        <div class="flex items-center space-x-4">
                            {{-- Button Proses Penilaian (untuk kandidat pending) --}}
                            <template x-if="kandidat.status === 'pending'">
                                <a :href="'{{ route('penilaian.create', '') }}/' + kandidat.id" 
                                   class="bg-pln-lightblue text-white px-6 py-3 rounded-lg font-semibold hover:bg-pln-darkblue transition-all duration-200 flex items-center space-x-2 shadow-md hover:shadow-lg">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                    <span>Proses Penilaian</span>
                                </a>
                            </template>

                            {{-- Tampilan Skor (untuk kandidat sudah dinilai) --}}
                            <template x-if="kandidat.status === 'sudah_dinilai'">
                                <div class="flex items-center space-x-4">
                                    <div class="text-right">
                                        <div class="text-2xl font-bold text-gray-900" x-text="kandidat.skor"></div>
                                        <div class="text-sm font-medium px-3 py-1 rounded-full"
                                             :class="{
                                                 'bg-green-100 text-green-800': kandidat.kategori === 'Layak',
                                                 'bg-red-100 text-red-800': kandidat.kategori === 'Tidak Layak',
                                                 'bg-gray-100 text-gray-800': !kandidat.kategori
                                             }"
                                             x-text="kandidat.kategori || 'Belum dikategorikan'">
                                        </div>
                                    </div>
                                    <a :href="'{{ route('penilaian.show', '') }}/' + kandidat.id" 
                                       class="text-pln-darkblue hover:text-pln-lightblue font-medium flex items-center space-x-1 border border-pln-darkblue hover:border-pln-lightblue px-4 py-2 rounded-lg transition-all duration-200">
                                        <span>Lihat Detail</span>
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="9 18 15 12 9 6"></polyline>
                                        </svg>
                                    </a>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Kriteria Cards - Dynamic from Database --}}
                    @if($kriteriaStructure && $kriteriaStructure->count() > 0)
                    <div class="grid grid-cols-1 lg:grid-cols-{{ min($kriteriaStructure->count(), 3) }} gap-4 mt-6">
                        @foreach($kriteriaStructure as $kriteria)
                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                            <h4 class="font-semibold text-gray-800 mb-3 flex items-center space-x-2">
                                <svg class="w-4 h-4 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="{{ $kriteria['icon'] }}"></path>
                                </svg>
                                <span>{{ $kriteria['nama'] }}</span>
                            </h4>
                            <div class="space-y-2">
                                {{-- Loop melalui sub-kriteria --}}
                                @foreach($kriteria['sub_kriterias'] as $subKriteria)
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-600">{{ $subKriteria['nama'] }}</span>
                                    <template x-if="kandidat.kriteria && kandidat.kriteria['{{ $kriteria['key'] }}']">
                                        <template x-for="item in kandidat.kriteria['{{ $kriteria['key'] }}']" :key="item.id">
                                            <div x-show="item.id == {{ $subKriteria['id'] }}">
                                                <span class="font-medium px-2 py-1 rounded text-xs"
                                                      :class="{
                                                          'bg-red-100 text-red-800': item.nilai === 1,
                                                          'bg-orange-100 text-orange-800': item.nilai === 2,
                                                          'bg-blue-100 text-blue-800': item.nilai === 3,
                                                          'bg-green-100 text-green-800': item.nilai === 4,
                                                          'bg-gray-100 text-gray-800': !item.nilai || item.nilai === null
                                                      }"
                                                      x-text="item.label || 'Belum dinilai'">
                                                </span>
                                            </div>
                                        </template>
                                    </template>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-center space-x-2 text-yellow-800">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <span>Belum ada kriteria yang ditetapkan untuk periode ini.</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </template>

        {{-- Empty State --}}
        <div x-show="filteredKandidat.length === 0" class="text-center py-12">
            <div class="w-24 h-24 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                <svg class="w-12 h-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="18" y1="8" x2="23" y2="13"></line>
                    <line x1="23" y1="8" x2="18" y2="13"></line>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada kandidat ditemukan</h3>
            <p class="text-gray-500 mb-4" x-text="getEmptyMessage()"></p>
            <button @click="resetFilters()" class="text-pln-lightblue hover:text-pln-darkblue font-medium">
                Reset filter dan pencarian
            </button>
        </div>
    </div>
</div>

<script>
function antrianManager() {
    return {
        searchQuery: '',
        activeFilter: 'all',
        kandidat: @json($kandidatData),

        get filteredKandidat() {
            let filtered = this.kandidat;

            if (this.searchQuery) {
                const q = this.searchQuery.toLowerCase();
                filtered = filtered.filter(k => 
                    k.nama.toLowerCase().includes(q) ||
                    (k.id_pln && k.id_pln.toString().includes(q)) ||
                    (k.lokasi && k.lokasi.toLowerCase().includes(q))
                );
            }

            if (this.activeFilter === 'pending') {
                filtered = filtered.filter(k => k.status === 'pending');
            } else if (this.activeFilter === 'completed') {
                filtered = filtered.filter(k => k.status === 'sudah_dinilai');
            }

            return filtered;
        },

        resetFilters() {
            this.searchQuery = '';
            this.activeFilter = 'all';
        },

        getEmptyMessage() {
            if (this.searchQuery) return `Tidak ditemukan kandidat dengan pencarian "${this.searchQuery}"`;
            if (this.activeFilter === 'pending') return 'Semua kandidat telah dinilai';
            if (this.activeFilter === 'completed') return 'Belum ada kandidat yang selesai dinilai';
            return 'Belum ada kandidat yang terdaftar untuk periode ini';
        }
    }
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>

@endsection
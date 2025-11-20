@extends('layouts.app')
@section('page_title', 'Antrian Penilaian - Daftar Kandidat')
@section('content')

@php
$kandidatData = [
    [
        'id' => 1,
        'nama' => 'Udin',
        'id_pln' => '512345678',
        'lokasi' => 'Depok, Yogyakarta',
        'tanggal_daftar' => '15 Nov 2024',
        'status' => 'belum_dinilai',
        'skor' => null,
        'kategori' => null,
        'kriteria' => [
            'kondisi_fisik' => [
                ['id' => 1, 'nama' => 'Luas Lantai', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 2, 'nama' => 'Kualitas Dinding', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 3, 'nama' => 'Fasilitas BAB', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 4, 'nama' => 'Sumber Air', 'nilai' => null, 'label' => 'Belum dinilai']
            ],
            'ekonomi' => [
                ['id' => 5, 'nama' => 'Pendapatan', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 6, 'nama' => 'Pekerjaan', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 7, 'nama' => 'Aset Produktif', 'nilai' => null, 'label' => 'Belum dinilai']
            ],
            'konsumsi' => [
                ['id' => 8, 'nama' => 'Konsumsi Listrik', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 9, 'nama' => 'Jumlah Tanggungan', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 10, 'nama' => 'Kelompok Rentan', 'nilai' => null, 'label' => 'Belum dinilai']
            ]
        ]
    ],
    [
        'id' => 2,
        'nama' => 'Siti Rahayu',
        'id_pln' => '512345679',
        'lokasi' => 'Bantul, Yogyakarta',
        'tanggal_daftar' => '14 Nov 2024',
        'status' => 'sudah_dinilai',
        'skor' => 85,
        'kategori' => 'Prioritas Menengah',
        'kriteria' => [
            'kondisi_fisik' => [
                ['id' => 1, 'nama' => 'Luas Lantai', 'nilai' => 2, 'label' => '8-10 m²'],
                ['id' => 2, 'nama' => 'Kualitas Dinding', 'nilai' => 2, 'label' => 'Papan/Kayu'],
                ['id' => 3, 'nama' => 'Fasilitas BAB', 'nilai' => 3, 'label' => 'WC Sendiri'],
                ['id' => 4, 'nama' => 'Sumber Air', 'nilai' => 2, 'label' => 'Sumur Terbuka']
            ],
            'ekonomi' => [
                ['id' => 5, 'nama' => 'Pendapatan', 'nilai' => 2, 'label' => 'Rp 500rb-1jt'],
                ['id' => 6, 'nama' => 'Pekerjaan', 'nilai' => 2, 'label' => 'Buruh Harian'],
                ['id' => 7, 'nama' => 'Aset Produktif', 'nilai' => 2, 'label' => 'Sepeda']
            ],
            'konsumsi' => [
                ['id' => 8, 'nama' => 'Konsumsi Listrik', 'nilai' => 2, 'label' => '50-100 kWh'],
                ['id' => 9, 'nama' => 'Jumlah Tanggungan', 'nilai' => 3, 'label' => '5-6 Orang'],
                ['id' => 10, 'nama' => 'Kelompok Rentan', 'nilai' => 2, 'label' => 'Lansia']
            ]
        ]
    ],
    [
        'id' => 3,
        'nama' => 'Budi Santoso',
        'id_pln' => '512345680',
        'lokasi' => 'Sleman, Yogyakarta',
        'tanggal_daftar' => '13 Nov 2024',
        'status' => 'belum_dinilai',
        'skor' => null,
        'kategori' => null,
        'kriteria' => [
            'kondisi_fisik' => [
                ['id' => 1, 'nama' => 'Luas Lantai', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 2, 'nama' => 'Kualitas Dinding', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 3, 'nama' => 'Fasilitas BAB', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 4, 'nama' => 'Sumber Air', 'nilai' => null, 'label' => 'Belum dinilai']
            ],
            'ekonomi' => [
                ['id' => 5, 'nama' => 'Pendapatan', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 6, 'nama' => 'Pekerjaan', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 7, 'nama' => 'Aset Produktif', 'nilai' => null, 'label' => 'Belum dinilai']
            ],
            'konsumsi' => [
                ['id' => 8, 'nama' => 'Konsumsi Listrik', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 9, 'nama' => 'Jumlah Tanggungan', 'nilai' => null, 'label' => 'Belum dinilai'],
                ['id' => 10, 'nama' => 'Kelompok Rentan', 'nilai' => null, 'label' => 'Belum dinilai']
            ]
        ]
    ]
];
@endphp

<div class="space-y-6" x-data="antrianManager()">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue rounded-lg shadow-md p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Antrian Penilaian</h1>
                <p class="text-pln-softblue">Kelola daftar kandidat yang akan dinilai</p>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold" x-text="totalKandidat"></div>
                <p class="text-sm opacity-90">Total Kandidat</p>
            </div>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        {{-- Belum Dinilai --}}
        <x-stats-card 
            title="Belum Dinilai"
            :value="'<span x-text=\'stats.belum_dinilai\'></span>'"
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

        {{-- Sudah Dinilai --}}
        <x-stats-card 
            title="Sudah Dinilai"
            :value="'<span x-text=\'stats.sudah_dinilai\'></span>'"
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

        {{-- Rata rata skor --}}
        <x-stats-card 
            title="Rata-rata Skor"
            :value="'<span x-text=\'stats.rata_skor\'></span>'"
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
        {{-- Big Search Bar --}}
        <div class="mb-6">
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
                    @input="filterKandidat()"
                    class="block w-full pl-10 pr-3 py-4 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent text-lg"
                    placeholder="Cari nama kandidat atau nomor pelanggan...">
            </div>
        </div>

        {{-- Filter Tabs --}}
         <div class="border-b border-gray-200">
            <nav class="flex -mb-px space-x-8">
                <button 
                    @click="setFilter('all')"
                    :class="activeFilter === 'all' ? 
                        'border-pln-lightblue text-pln-darkblue font-semibold' : 
                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-all duration-200">
                    Semua Kandidat
                    <span class="ml-2 bg-gray-100 text-gray-900 py-0.5 px-2 rounded-full text-xs" 
                          x-text="totalKandidat"></span>
                </button>
                <button 
                    @click="setFilter('pending')"
                    :class="activeFilter === 'pending' ? 
                        'border-red-500 text-red-600 font-semibold' : 
                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-all duration-200">
                    Belum Dinilai
                    <span class="ml-2 bg-red-100 text-red-800 py-0.5 px-2 rounded-full text-xs" 
                          x-text="stats.belum_dinilai"></span>
                </button>
                <button 
                    @click="setFilter('completed')"
                    :class="activeFilter === 'completed' ? 
                        'border-green-500 text-green-600 font-semibold' : 
                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-all duration-200">
                    Sudah Dinilai
                    <span class="ml-2 bg-green-100 text-green-800 py-0.5 px-2 rounded-full text-xs" 
                          x-text="stats.sudah_dinilai"></span>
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
                                     :class="{
                                         'bg-red-500': kandidat.status === 'belum_dinilai',
                                         'bg-green-500': kandidat.status === 'sudah_dinilai'
                                     }">
                                    <svg x-show="kandidat.status === 'sudah_dinilai'" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <svg x-show="kandidat.status === 'belum_dinilai'" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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

                        {{-- Action Buttons --}}
                        <div class="flex items-center space-x-3">
                            <template x-if="kandidat.status === 'belum_dinilai'">
                                <a :href="'/penilaian/form/' + kandidat.id" 
                                   class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue hover:shadow-lg text-white px-6 py-2 rounded-lg font-medium transition-all duration-200 flex items-center space-x-2">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                    <span>Mulai Penilaian</span>
                                </a>
                            </template>
                            <template x-if="kandidat.status === 'sudah_dinilai'">
                                <div class="flex items-center space-x-4">
                                    <div class="bg-green-50 border border-green-200 rounded-lg px-4 py-2">
                                        <div class="text-green-800 font-bold text-lg" x-text="'Skor: ' + kandidat.skor"></div>
                                        <div class="text-green-600 text-xs" x-text="kandidat.kategori"></div>
                                    </div>
                                    <a :href="'/penilaian/detail/' + kandidat.id" 
                                       class="text-pln-darkblue hover:text-pln-lightblue font-medium flex items-center space-x-1">
                                        <span>Lihat Detail</span>
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="9 18 15 12 9 6"></polyline>
                                        </svg>
                                    </a>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Kriteria & Parameter Cards --}}
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mt-6">
                        {{-- Kondisi Fisik --}}
                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                            <h4 class="font-semibold text-gray-800 mb-3 flex items-center space-x-2">
                                <svg class="w-4 h-4 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                </svg>
                                <span>Kondisi Fisik Rumah</span>
                            </h4>
                            <div class="space-y-2">
                                <template x-for="parameter in kandidat.kriteria.kondisi_fisik" :key="parameter.id">
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="text-gray-600" x-text="parameter.nama"></span>
                                        <span class="font-medium px-2 py-1 rounded text-xs"
                                              :class="{
                                                  'bg-red-100 text-red-800': parameter.nilai === 1,
                                                  'bg-orange-100 text-orange-800': parameter.nilai === 2,
                                                  'bg-blue-100 text-blue-800': parameter.nilai === 3,
                                                  'bg-green-100 text-green-800': parameter.nilai === 4,
                                                  'bg-gray-100 text-gray-800': parameter.nilai === null
                                              }"
                                              x-text="parameter.label"></span>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Ekonomi --}}
                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                            <h4 class="font-semibold text-gray-800 mb-3 flex items-center space-x-2">
                                <svg class="w-4 h-4 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="12" y1="1" x2="12" y2="23"></line>
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                </svg>
                                <span>Profil Ekonomi</span>
                            </h4>
                            <div class="space-y-2">
                                <template x-for="parameter in kandidat.kriteria.ekonomi" :key="parameter.id">
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="text-gray-600" x-text="parameter.nama"></span>
                                        <span class="font-medium px-2 py-1 rounded text-xs"
                                              :class="{
                                                  'bg-red-100 text-red-800': parameter.nilai === 1,
                                                  'bg-orange-100 text-orange-800': parameter.nilai === 2,
                                                  'bg-blue-100 text-blue-800': parameter.nilai === 3,
                                                  'bg-green-100 text-green-800': parameter.nilai === 4,
                                                  'bg-gray-100 text-gray-800': parameter.nilai === null
                                              }"
                                              x-text="parameter.label"></span>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Konsumsi & Lainnya --}}
                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                            <h4 class="font-semibold text-gray-800 mb-3 flex items-center space-x-2">
                                <svg class="w-4 h-4 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                                <span>Konsumsi & Demografi</span>
                            </h4>
                            <div class="space-y-2">
                                <template x-for="parameter in kandidat.kriteria.konsumsi" :key="parameter.id">
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="text-gray-600" x-text="parameter.nama"></span>
                                        <span class="font-medium px-2 py-1 rounded text-xs"
                                              :class="{
                                                  'bg-red-100 text-red-800': parameter.nilai === 1,
                                                  'bg-orange-100 text-orange-800': parameter.nilai === 2,
                                                  'bg-blue-100 text-blue-800': parameter.nilai === 3,
                                                  'bg-green-100 text-green-800': parameter.nilai === 4,
                                                  'bg-gray-100 text-gray-800': parameter.nilai === null
                                              }"
                                              x-text="parameter.label"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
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
            <p class="text-gray-500 mb-4" x-text="getEmptyStateMessage()"></p>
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

            // Apply search filter
            if (this.searchQuery) {
                const query = this.searchQuery.toLowerCase();
                filtered = filtered.filter(k => 
                    k.nama.toLowerCase().includes(query) ||
                    k.id_pln.includes(query) ||
                    k.lokasi.toLowerCase().includes(query)
                );
            }

            // Apply status filter
            switch (this.activeFilter) {
                case 'pending':
                    filtered = filtered.filter(k => k.status === 'belum_dinilai');
                    break;
                case 'completed':
                    filtered = filtered.filter(k => k.status === 'sudah_dinilai');
                    break;
            }

            return filtered;
        },

        get totalKandidat() {
            return this.kandidat.length;
        },

        get stats() {
            const belumDinilai = this.kandidat.filter(k => k.status === 'belum_dinilai').length;
            const sudahDinilai = this.kandidat.filter(k => k.status === 'sudah_dinilai').length;
            
            const dinilaiKandidat = this.kandidat.filter(k => k.status === 'sudah_dinilai');
            const rataSkor = dinilaiKandidat.length > 0 
                ? Math.round(dinilaiKandidat.reduce((sum, k) => sum + k.skor, 0) / dinilaiKandidat.length)
                : 0;

            return {
                belum_dinilai: belumDinilai,
                sudah_dinilai: sudahDinilai,
                rata_skor: rataSkor
            };
        },

        setFilter(filter) {
            this.activeFilter = filter;
        },

        filterKandidat() {
            // Real-time filtering handled by computed property
        },

        resetFilters() {
            this.searchQuery = '';
            this.activeFilter = 'all';
        },

        getEmptyStateMessage() {
            if (this.searchQuery) {
                return `Tidak ditemukan kandidat dengan pencarian "${this.searchQuery}"`;
            }
            switch (this.activeFilter) {
                case 'pending':
                    return 'Semua kandidat telah dinilai';
                case 'completed':
                    return 'Belum ada kandidat yang selesai dinilai';
                default:
                    return 'Belum ada kandidat yang terdaftar';
            }
        }
    }
}
</script>

<style>
[x-cloak] { 
    display: none !important; 
}

/* Smooth transitions */
.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 300ms;
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 6px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>

@endsection
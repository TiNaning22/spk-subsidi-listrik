@extends('layouts.app')
@section('page_title', 'Dashboard Admin')
@section('content')

<div class="space-y-6">
    {{-- Welcome Section --}}
    <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue rounded-lg shadow-md p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
                <p class="text-pln-softblue opacity-90">Kelola sistem verifikasi subsidi listrik dengan mudah</p>
            </div>
            <svg class="w-20 h-20 opacity-20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"></path>
            </svg>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Total Surveyor Card --}}
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 p-6 border-l-4 border-pln-lightblue">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Surveyor</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">150</p>
                    <p class="text-xs text-green-600 mt-1">↑ 5% dari bulan lalu</p>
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
                    <p class="text-3xl font-bold text-gray-800 mt-2">5,480</p>
                    <p class="text-xs text-green-600 mt-1">↑ 12% dari minggu lalu</p>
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
                    <p class="text-3xl font-bold text-gray-800 mt-2">3,120</p>
                    <p class="text-xs text-green-600 mt-1">↑ 8% dari bulan lalu</p>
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
                    <p class="text-3xl font-bold text-gray-800 mt-2">2,360</p>
                    <p class="text-xs text-red-600 mt-1">↓ 3% dari bulan lalu</p>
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

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Grafik Rekomendasi --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Status Rekomendasi</h3>
                    <p class="text-sm text-gray-500 mt-1">Data bulan ini</p>
                </div>

                {{-- Simple Chart dengan Alpine.js --}}
                <div x-data="chartData()" class="space-y-4">
                    <div class="flex items-end justify-around h-64 bg-gray-50 rounded-lg p-4">
                        <template x-for="(item, index) in data" :key="index">
                            <div class="flex flex-col items-center gap-2">
                                <div 
                                    :style="`height: ${item.percentage}%`"
                                    class="w-12 bg-gradient-to-t from-pln-lightblue to-pln-lightblue rounded-t-lg shadow-md transition-all duration-300 hover:shadow-lg"
                                    :class="item.class"
                                    @mouseenter="item.hovered = true"
                                    @mouseleave="item.hovered = false">
                                    <div x-show="item.hovered" class="text-center text-white text-xs font-bold mt-1">
                                        <span x-text="item.percentage + '%'"></span>
                                    </div>
                                </div>
                                <span class="text-xs font-medium text-gray-600 text-center" x-text="item.label"></span>
                            </div>
                        </template>
                    </div>

                    {{-- Legend --}}
                    <div class="grid grid-cols-3 gap-4 pt-4 border-t">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-gradient-to-r from-pln-lightblue to-pln-lightblue rounded-full"></div>
                            <span class="text-sm text-gray-600">Layak</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-gradient-to-r from-orange-400 to-orange-500 rounded-full"></div>
                            <span class="text-sm text-gray-600">Pending</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-gradient-to-r from-red-400 to-red-500 rounded-full"></div>
                            <span class="text-sm text-gray-600">Tidak Layak</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Tasks --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Tugas Cepat</h3>
            
            <div class="space-y-3">
                {{-- Task Item 1 --}}
                <a href="#" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue">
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
                <a href="#" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-green-500 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 group-hover:text-pln-darkblue">Jalankan Perhitungan</p>
                        <p class="text-xs text-gray-500 truncate">Proses data penilaian</p>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-pln-lightblue transition-colors flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>

                {{-- Task Item 3 --}}
                <a href="#" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue">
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

                {{-- Task Item 4 --}}
                <a href="#" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue">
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

            <a href="#" class="mt-4 flex items-center justify-center gap-2 w-full py-2.5 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg font-medium hover:shadow-lg transition-all duration-200">
                <span>Lihat Semua Tugas</span>
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </a>
        </div>
    </div>

    {{-- Recent Activities --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Aktivitas Terbaru</h3>
            <p class="text-sm text-gray-500 mt-1">Update dari sistem</p>
        </div>

        <div class="space-y-4">
            <div class="flex items-start gap-4 pb-4 border-b last:border-b-0">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-800">Data penilaian baru ditambahkan</p>
                    <p class="text-xs text-gray-500 mt-1">Surveyor: Budi Santoso - 5 data baru • 2 jam yang lalu</p>
                </div>
            </div>

            <div class="flex items-start gap-4 pb-4 border-b last:border-b-0">
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-800">Perhitungan selesai</p>
                    <p class="text-xs text-gray-500 mt-1">Sistem: Proses perhitungan ronde 3 selesai dengan 3,120 hasil layak • 4 jam yang lalu</p>
                </div>
            </div>

            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-5 h-5 text-orange-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3.05h16.94a2 2 0 0 0 1.71-3.05L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-800">Verifikasi data tertunda</p>
                    <p class="text-xs text-gray-500 mt-1">150 data menunggu verifikasi manual • 1 hari yang lalu</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function chartData() {
        return {
            data: [
                { label: 'Layak', percentage: 65, hovered: false, class: '' },
                { label: 'Pending', percentage: 20, hovered: false, class: 'bg-gradient-to-t from-orange-400 to-orange-500' },
                { label: 'Tidak Layak', percentage: 15, hovered: false, class: 'bg-gradient-to-t from-red-400 to-red-500' }
            ]
        }
    }
</script>

@endsection

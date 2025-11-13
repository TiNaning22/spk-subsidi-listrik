@extends('layouts.app')
@section('page_title', 'Dashboard Surveyor')
@section('content')

<div class="space-y-6">
    {{-- Welcome Section --}}
    <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue rounded-lg shadow-md p-6 text-white">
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

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Total Data Input Card --}}
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 p-6 border-l-4 border-pln-lightblue">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Data Input Bulan Ini</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">487</p>
                    <p class="text-xs text-green-600 mt-1">↑ 23% dari bulan lalu</p>
                </div>
                <div class="bg-pln-softblue p-3 rounded-lg">
                    <svg class="w-8 h-8 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v20m0-20a10 10 0 1 1 0 20 10 10 0 0 1 0-20z"></path>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Calon Penerima Sesuai Kriteria Card --}}
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Layak Subsidi</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">342</p>
                    <p class="text-xs text-green-600 mt-1">↑ 15% dari total</p>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Data Menunggu Verifikasi Card --}}
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 p-6 border-l-4 border-amber-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Menunggu Verifikasi</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">98</p>
                    <p class="text-xs text-amber-600 mt-1">Perlu perhatian segera</p>
                </div>
                <div class="bg-amber-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-amber-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Tidak Sesuai Kriteria Card --}}
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Tidak Layak Subsidi</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">47</p>
                    <p class="text-xs text-red-600 mt-1">↓ 2% dari total</p>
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
        {{-- Grafik Hasil Perhitungan --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Hasil Perhitungan</h3>
                            <p class="text-sm text-gray-500 mt-1">Distribusi calon penerima</p>
                        </div>
                        <select class="text-sm px-3 py-1.5 border border-gray-300 rounded-lg text-gray-700 focus:outline-none focus:border-pln-lightblue transition-colors">
                            <option>Bulan Ini</option>
                            <option>Bulan Lalu</option>
                            <option>Tahun Ini</option>
                        </select>
                    </div>
                </div>

                {{-- Pie Chart with Alpine.js --}}
                <div x-data="pieChartData()" class="space-y-4">
                    <div class="flex justify-center items-center h-64 relative">
                        {{-- SVG Pie Chart --}}
                        <svg class="w-full h-full" viewBox="0 0 100 100">
                            <circle cx="50" cy="50" r="40" fill="none" stroke="#e0f2fe" stroke-width="2"></circle>
                            
                            {{-- Layak Segment --}}
                            <path d="M 50,50 L 50,10 A 40,40 0 0,1 83.64,20.36" fill="#14a2ba" opacity="0.9"></path>
                            
                            {{-- Menunggu Segment --}}
                            <path d="M 83.64,20.36 A 40,40 0 0,1 50,90" fill="#f59e0b" opacity="0.9"></path>
                            
                            {{-- Tidak Layak Segment --}}
                            <path d="M 50,90 A 40,40 0 0,1 50,10" fill="#ef4444" opacity="0.9"></path>
                        </svg>

                        {{-- Center Text --}}
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <p class="text-3xl font-bold text-gray-800">487</p>
                            <p class="text-sm text-gray-500">Total Data</p>
                        </div>
                    </div>

                    {{-- Legend --}}
                    <div class="grid grid-cols-3 gap-4 pt-4 border-t">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-pln-lightblue rounded-full"></div>
                            <div>
                                <p class="text-xs font-semibold text-gray-800">Layak</p>
                                <p class="text-xs text-gray-500">70.2%</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-amber-400 rounded-full"></div>
                            <div>
                                <p class="text-xs font-semibold text-gray-800">Menunggu</p>
                                <p class="text-xs text-gray-500">20.1%</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                            <div>
                                <p class="text-xs font-semibold text-gray-800">Tidak Layak</p>
                                <p class="text-xs text-gray-500">9.7%</p>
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
                <a href="#" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue">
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
                <a href="#" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue relative">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-green-500 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 group-hover:text-pln-darkblue">Verifikasi Data</p>
                        <p class="text-xs text-gray-500 truncate">Tinjau 98 data pending</p>
                    </div>
                    <span class="inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1 bg-red-600 rounded-full group-hover:translate-x-0 transition-transform">98</span>
                </a>

                {{-- Lihat Laporan --}}
                <a href="#" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue">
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
                <a href="#" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue">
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
                </a>
            </div>

            <a href="#" class="mt-4 flex items-center justify-center gap-2 w-full py-2.5 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg font-medium hover:shadow-lg transition-all duration-200">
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
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm font-medium text-gray-800">CP-2025-001</td>
                        <td class="px-4 py-3 text-sm text-gray-700">Siti Rahayu</td>
                        <td class="px-4 py-3 text-sm text-gray-600">Jl. Merdeka No. 45</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                Layak
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">13 Nov 2025</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm font-medium text-gray-800">CP-2025-002</td>
                        <td class="px-4 py-3 text-sm text-gray-700">Hendra Wijaya</td>
                        <td class="px-4 py-3 text-sm text-gray-600">Jl. Ahmad Yani No. 12</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                Menunggu
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">13 Nov 2025</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm font-medium text-gray-800">CP-2025-003</td>
                        <td class="px-4 py-3 text-sm text-gray-700">Nur Hasanah</td>
                        <td class="px-4 py-3 text-sm text-gray-600">Jl. Sudirman No. 78</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                Tidak Layak
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">12 Nov 2025</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm font-medium text-gray-800">CP-2025-004</td>
                        <td class="px-4 py-3 text-sm text-gray-700">Bambang Suryanto</td>
                        <td class="px-4 py-3 text-sm text-gray-600">Jl. Gatot Subroto No. 56</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                Layak
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">12 Nov 2025</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm font-medium text-gray-800">CP-2025-005</td>
                        <td class="px-4 py-3 text-sm text-gray-700">Dewi Lestari</td>
                        <td class="px-4 py-3 text-sm text-gray-600">Jl. Imam Bonjol No. 23</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                Menunggu
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">11 Nov 2025</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function pieChartData() {
        return {
            segments: [
                { label: 'Layak', percentage: 70.2, value: 342, color: '#14a2ba' },
                { label: 'Menunggu', percentage: 20.1, value: 98, color: '#f59e0b' },
                { label: 'Tidak Layak', percentage: 9.7, value: 47, color: '#ef4444' }
            ]
        }
    }
</script>

@endsection

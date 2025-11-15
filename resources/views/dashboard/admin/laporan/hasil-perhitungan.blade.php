@extends('layouts.app')
@section('page_title', 'Laporan Hasil Perhitungan')
@section('content')

@php
    // Data Dummy Hasil Perhitungan
    $hasilPerhitungan = collect([
        (object)[
            'id' => 1,
            'calon_penerima_id' => 1,
            'calon_penerima' => (object)[
                'nama' => 'Ahmad Santoso',
                'nik' => '3578010101010001',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta'
            ],
            'skor_akhir_smart' => 0.85,
            'peringkat' => 1,
            'status_rekomendasi' => 'Layak',
            'detail_skor' => [
                'penghasilan' => 0.25,
                'tanggungan' => 0.20,
                'kondisi_rumah' => 0.18,
                'kepemilikan_aset' => 0.15,
                'jarak_lokasi' => 0.07
            ],
            'catatan' => 'Calon memenuhi semua kriteria dengan skor tinggi',
            'created_at' => '2024-01-15 10:30:00'
        ],
        (object)[
            'id' => 2,
            'calon_penerima_id' => 2,
            'calon_penerima' => (object)[
                'nama' => 'Siti Rahayu',
                'nik' => '3578010101010002',
                'alamat' => 'Jl. Jenderal Sudirman No. 45, Jakarta'
            ],
            'skor_akhir_smart' => 0.72,
            'peringkat' => 2,
            'status_rekomendasi' => 'Layak',
            'detail_skor' => [
                'penghasilan' => 0.20,
                'tanggungan' => 0.18,
                'kondisi_rumah' => 0.16,
                'kepemilikan_aset' => 0.12,
                'jarak_lokasi' => 0.06
            ],
            'catatan' => 'Kondisi rumah perlu perbaikan',
            'created_at' => '2024-01-15 10:35:00'
        ],
        (object)[
            'id' => 3,
            'calon_penerima_id' => 3,
            'calon_penerima' => (object)[
                'nama' => 'Budi Prasetyo',
                'nik' => '3578010101010003',
                'alamat' => 'Jl. Thamrin No. 78, Jakarta'
            ],
            'skor_akhir_smart' => 0.45,
            'peringkat' => 3,
            'status_rekomendasi' => 'Tidak Layak',
            'detail_skor' => [
                'penghasilan' => 0.15,
                'tanggungan' => 0.10,
                'kondisi_rumah' => 0.08,
                'kepemilikan_aset' => 0.08,
                'jarak_lokasi' => 0.04
            ],
            'catatan' => 'Skor di bawah ambang batas minimum',
            'created_at' => '2024-01-15 10:40:00'
        ],
        (object)[
            'id' => 4,
            'calon_penerima_id' => 4,
            'calon_penerima' => (object)[
                'nama' => 'Maya Sari',
                'nik' => '3578010101010004',
                'alamat' => 'Jl. Gatot Subroto No. 56, Jakarta'
            ],
            'skor_akhir_smart' => 0.68,
            'peringkat' => 4,
            'status_rekomendasi' => 'Layak',
            'detail_skor' => [
                'penghasilan' => 0.18,
                'tanggungan' => 0.16,
                'kondisi_rumah' => 0.15,
                'kepemilikan_aset' => 0.13,
                'jarak_lokasi' => 0.06
            ],
            'catatan' => 'Memiliki tanggungan keluarga banyak',
            'created_at' => '2024-01-15 10:45:00'
        ],
        (object)[
            'id' => 5,
            'calon_penerima_id' => 5,
            'calon_penerima' => (object)[
                'nama' => 'Rizki Pratama',
                'nik' => '3578010101010005',
                'alamat' => 'Jl. Hayam Wuruk No. 89, Jakarta'
            ],
            'skor_akhir_smart' => 0.38,
            'peringkat' => 5,
            'status_rekomendasi' => 'Tidak Layak',
            'detail_skor' => [
                'penghasilan' => 0.12,
                'tanggungan' => 0.08,
                'kondisi_rumah' => 0.07,
                'kepemilikan_aset' => 0.07,
                'jarak_lokasi' => 0.04
            ],
            'catatan' => 'Penghasilan di atas rata-rata',
            'created_at' => '2024-01-15 10:50:00'
        ],
    ]);

    $totalLayak = $hasilPerhitungan->where('status_rekomendasi', 'Layak')->count();
    $totalTidakLayak = $hasilPerhitungan->where('status_rekomendasi', 'Tidak Layak')->count();
    $skorRataRata = $hasilPerhitungan->avg('skor_akhir_smart');
@endphp

<div class="space-y-6" x-data="laporanManager()">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Laporan Hasil Perhitungan</h1>
            <p class="text-gray-500 mt-2">Hasil perhitungan SMART Method untuk seleksi calon penerima</p>
        </div>
        <div class="flex items-center gap-3">
            <button 
                @click="exportPDF()"
                class="flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-all duration-200">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
                Export PDF
            </button>
            <button 
                @click="exportExcel()"
                class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-all duration-200">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <path d="M16 18H8"></path>
                    <path d="M16 14H8"></path>
                    <path d="M10 6H8v4h2V6z"></path>
                </svg>
                Export Excel
            </button>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-stats-card 
            title="Total Calon" 
            :value="$hasilPerhitungan->count()"
            subtitle="Seluruh peserta seleksi"
            bgColor="bg-pln-softblue"
            borderColor="border-pln-lightblue">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card 
            title="Dinyatakan Layak" 
            :value="$totalLayak"
            subtitle="Rekomendasi diterima"
            trendType="success"
            bgColor="bg-green-100"
            borderColor="border-green-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card 
            title="Tidak Layak" 
            :value="$totalTidakLayak"
            subtitle="Rekomendasi ditolak"
            trendType="warning"
            bgColor="bg-amber-100"
            borderColor="border-amber-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-amber-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card 
            title="Skor Rata-rata" 
            :value="number_format($skorRataRata, 2)"
            subtitle="Nilai tengah seluruh calon"
            :trendType="$skorRataRata > 0.5 ? 'success' : 'warning'"
            bgColor="bg-purple-100"
            borderColor="border-purple-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-purple-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
            </x-slot>
        </x-stats-card>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Daftar Hasil Perhitungan</h2>
                <div class="flex items-center gap-4">
                    <input 
                        type="text" 
                        placeholder="Cari nama calon..." 
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                        x-model="searchQuery"
                    />
                    <select 
                        x-model="statusFilter"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                    >
                        <option value="">Semua Status</option>
                        <option value="Layak">Layak</option>
                        <option value="Tidak Layak">Tidak Layak</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Peringkat</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Calon Penerima</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">NIK</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Skor Akhir</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Hitung</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($hasilPerhitungan->sortBy('peringkat') as $item)
                    <tr class="hover:bg-gray-50 transition-colors" 
                        x-show="searchFilter('{{ $item->calon_penerima->nama }}', '{{ $item->calon_penerima->nik }}', '{{ $item->status_rekomendasi }}')"
                        x-transition>
                        <td class="px-6 py-4">
                            @if($item->peringkat <= 3)
                            <span class="flex items-center justify-center w-8 h-8 bg-gradient-to-r from-yellow-400 to-yellow-500 text-white font-bold rounded-full text-sm">
                                {{ $item->peringkat }}
                            </span>
                            @else
                            <span class="flex items-center justify-center w-8 h-8 bg-gray-200 text-gray-700 font-semibold rounded-full text-sm">
                                {{ $item->peringkat }}
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $item->calon_penerima->nama }}</div>
                                <div class="text-sm text-gray-500">{{ $item->calon_penerima->alamat }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800 font-mono">{{ $item->calon_penerima->nik }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex-1 bg-gray-200 rounded-full h-2 max-w-[120px]">
                                    <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue h-2 rounded-full" 
                                         style="width: {{ $item->skor_akhir_smart * 100 }}%"></div>
                                </div>
                                <span class="font-bold text-gray-800">{{ number_format($item->skor_akhir_smart, 3) }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($item->status_rekomendasi === 'Layak')
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full flex items-center gap-1 w-fit">
                                <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                Layak
                            </span>
                            @else
                            <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full flex items-center gap-1 w-fit">
                                <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                                Tidak Layak
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button 
                                    @click="openDetailModal({{ json_encode($item) }})"
                                    class="flex items-center gap-1 px-3 py-2 bg-pln-softblue text-pln-lightblue rounded-lg hover:bg-blue-100 transition-colors text-sm"
                                    title="Detail Perhitungan">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="16" x2="12" y2="12"></line>
                                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                    </svg>
                                    Detail
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-16 h-16 text-gray-300 mb-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 17c0 .5.5 1 1 1h4c.5 0 1-.5 1-1v-4c0-.5-.5-1-1-1h-4c-.5 0-1 .5-1 1v4z"></path>
                                    <path d="M12 3v1"></path>
                                    <path d="M18.364 5.636l-.707.707"></path>
                                    <path d="M21 12h-1"></path>
                                    <path d="M18.364 18.364l-.707-.707"></path>
                                    <path d="M12 21v-1"></path>
                                    <path d="M5.636 18.364l.707-.707"></path>
                                    <path d="M3 12h1"></path>
                                    <path d="M5.636 5.636l.707.707"></path>
                                </svg>
                                <p class="text-gray-500 text-lg font-medium">Belum ada hasil perhitungan</p>
                                <p class="text-gray-400 text-sm mt-1">Proses perhitungan belum dilakukan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Detail Modal --}}
    <div x-show="showDetailModal" 
         x-cloak
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden"
             x-show="showDetailModal"
             @click.away="closeDetailModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform scale-95"
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform scale-100"
             x-transition:leave-end="opacity-0 transform scale-95">
            
            {{-- Modal Header --}}
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Detail Perhitungan</h3>
                    <button @click="closeDetailModal" class="text-white hover:text-gray-200 transition-colors">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Modal Content --}}
            <div class="p-6 space-y-6 overflow-y-auto max-h-[calc(90vh-120px)]">
                {{-- Info Calon --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">Nama Calon</h4>
                        <p class="text-lg font-medium text-gray-900" x-text="detailData.calon_penerima?.nama"></p>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">NIK</h4>
                        <p class="text-lg font-mono text-gray-900" x-text="detailData.calon_penerima?.nik"></p>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">Peringkat</h4>
                        <p class="text-lg font-bold text-gray-900" x-text="detailData.peringkat"></p>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">Status</h4>
                        <span x-show="detailData.status_rekomendasi === 'Layak'" 
                              class="px-3 py-1 bg-green-100 text-green-700 text-sm font-semibold rounded-full">
                            Layak
                        </span>
                        <span x-show="detailData.status_rekomendasi === 'Tidak Layak'" 
                              class="px-3 py-1 bg-red-100 text-red-700 text-sm font-semibold rounded-full">
                            Tidak Layak
                        </span>
                    </div>
                </div>

                {{-- Skor Detail --}}
                <div>
                    <h4 class="text-sm font-semibold text-gray-500 mb-3">Detail Skor Kriteria</h4>
                    <div class="space-y-3">
                        <template x-for="(score, criterion) in detailData.detail_skor" :key="criterion">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <span class="text-sm font-medium text-gray-700 capitalize" x-text="criterion.replace('_', ' ')"></span>
                                <div class="flex items-center gap-3">
                                    <div class="w-24 bg-gray-200 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue h-2 rounded-full" 
                                             :style="`width: ${score * 100}%`"></div>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900 w-12 text-right" 
                                          x-text="score.toFixed(3)"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Skor Akhir --}}
                <div class="p-4 bg-pln-softblue rounded-lg">
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-semibold text-pln-darkblue">Skor Akhir SMART</span>
                        <span class="text-2xl font-bold text-pln-darkblue" 
                              x-text="detailData.skor_akhir_smart?.toFixed(3)"></span>
                    </div>
                </div>

                {{-- Catatan --}}
                <div x-show="detailData.catatan">
                    <h4 class="text-sm font-semibold text-gray-500 mb-2">Catatan</h4>
                    <p class="text-gray-700 bg-yellow-50 p-3 rounded-lg" x-text="detailData.catatan"></p>
                </div>

                {{-- Timestamp --}}
                <div class="text-xs text-gray-400 text-center">
                    Diperbarui: <span x-text="new Date(detailData.created_at).toLocaleString('id-ID')"></span>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end">
                <button @click="closeDetailModal" 
                        class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function laporanManager() {
    return {
        searchQuery: '',
        statusFilter: '',
        showDetailModal: false,
        detailData: {},

        searchFilter(nama, nik, status) {
            if (this.searchQuery === '' && this.statusFilter === '') return true;
            
            const query = this.searchQuery.toLowerCase();
            const statusMatch = this.statusFilter === '' || status === this.statusFilter;
            const searchMatch = nama.toLowerCase().includes(query) || nik.includes(query);
            
            return statusMatch && searchMatch;
        },

        openDetailModal(item) {
            this.detailData = { ...item };
            this.showDetailModal = true;
            document.body.style.overflow = 'hidden';
        },

        closeDetailModal() {
            this.showDetailModal = false;
            document.body.style.overflow = 'auto';
        },

        exportPDF() {
            // Implementasi export PDF
            alert('Fitur Export PDF akan diimplementasikan!');
            console.log('Export PDF untuk data:', this.filteredData);
        },

        exportExcel() {
            // Implementasi export Excel
            alert('Fitur Export Excel akan diimplementasikan!');
            console.log('Export Excel untuk data:', this.filteredData);
        }
    }
}
</script>

<style>
[x-cloak] { 
    display: none !important; 
}

/* Custom scrollbar for modal */
.modal-content::-webkit-scrollbar {
    width: 6px;
}

.modal-content::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.modal-content::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.modal-content::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>

@endsection
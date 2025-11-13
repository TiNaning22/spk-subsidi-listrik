@extends('layouts.app')
@section('page_title', 'Daftar Sub Kriteria')
@section('content')

@php
    // Data Dummy Sub Kriteria
    $subKriteria = collect([
        (object)[
            'id' => 1,
            'kode_sub_kriteria' => 'SK001',
            'nama_sub_kriteria' => 'Penghasilan Sangat Rendah',
            'kriteria_utama' => 'K001 - Penghasilan Keluarga',
            'kriteria_id' => 1,
            'bobot_lokal' => 0.40,
            'is_active' => 1
        ],
        (object)[
            'id' => 2,
            'kode_sub_kriteria' => 'SK002',
            'nama_sub_kriteria' => 'Penghasilan Rendah',
            'kriteria_utama' => 'K001 - Penghasilan Keluarga',
            'kriteria_id' => 1,
            'bobot_lokal' => 0.30,
            'is_active' => 1
        ],
        (object)[
            'id' => 3,
            'kode_sub_kriteria' => 'SK003',
            'nama_sub_kriteria' => 'Penghasilan Cukup',
            'kriteria_utama' => 'K001 - Penghasilan Keluarga',
            'kriteria_id' => 1,
            'bobot_lokal' => 0.30,
            'is_active' => 0
        ],
        (object)[
            'id' => 4,
            'kode_sub_kriteria' => 'SK004',
            'nama_sub_kriteria' => 'Tanggungan 1-2 Orang',
            'kriteria_utama' => 'K002 - Tanggungan Keluarga',
            'kriteria_id' => 2,
            'bobot_lokal' => 0.20,
            'is_active' => 1
        ],
        (object)[
            'id' => 5,
            'kode_sub_kriteria' => 'SK005',
            'nama_sub_kriteria' => 'Tanggungan 3-4 Orang',
            'kriteria_utama' => 'K002 - Tanggungan Keluarga',
            'kriteria_id' => 2,
            'bobot_lokal' => 0.35,
            'is_active' => 1
        ],
    ]);
@endphp

<div class="space-y-6" x-data="subKriteriaManager()">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Daftar Sub Kriteria</h1>
            <p class="text-gray-500 mt-2">Kelola parameter dari kriteria penilaian utama</p>
        </div>
        <a href="{{ route('admin.tambah.sub-kriteria') }}" class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg hover:shadow-lg transition-all duration-200">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Sub Kriteria
        </a>
    </div>

    {{-- Alert Section (Example) --}}
    <div x-data="{ show: false }">
        <div x-show="show" x-transition>
            <x-alert 
                type="success" 
                title="Berhasil!" 
                dismissible="true"
                @close="show = false">
                Data sub kriteria berhasil disimpan!
            </x-alert>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-stats-card 
            title="Total Sub Kriteria" 
            :value="$subKriteria->count()"
            subtitle="Dari 5 kriteria utama"
            bgColor="bg-pln-softblue"
            borderColor="border-pln-lightblue">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7"></rect>
                    <rect x="14" y="3" width="7" height="7"></rect>
                    <rect x="14" y="14" width="7" height="7"></rect>
                    <rect x="3" y="14" width="7" height="7"></rect>
                </svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card 
            title="Sub Kriteria Aktif" 
            :value="$subKriteria->where('is_active', 1)->count()"
            subtitle="{{ round(($subKriteria->where('is_active', 1)->count() / $subKriteria->count()) * 100) }}% dari total"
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
            title="Sub Kriteria Nonaktif" 
            :value="$subKriteria->where('is_active', 0)->count()"
            subtitle="{{ round(($subKriteria->where('is_active', 0)->count() / $subKriteria->count()) * 100) }}% dari total"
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
            title="Rata-rata Bobot" 
            :value="number_format($subKriteria->avg('bobot_lokal'), 2)"
            subtitle="Per sub kriteria"
            bgColor="bg-purple-100"
            borderColor="border-purple-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-purple-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="1" x2="12" y2="23"></line>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
            </x-slot>
        </x-stats-card>
    </div>

    {{-- Filters & Search Card --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Search --}}
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">Cari Sub Kriteria</label>
                <div class="relative">
                    <input 
                        type="text" 
                        id="search" 
                        placeholder="Cari berdasarkan kode atau nama..." 
                        class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                        x-model="searchQuery"
                    />
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>

            {{-- Filter by Kriteria --}}
            <div>
                <label for="filter_kriteria" class="block text-sm font-semibold text-gray-700 mb-2">Filter Kriteria Utama</label>
                <select 
                    id="filter_kriteria" 
                    x-model="filterKriteria"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                >
                    <option value="">Semua Kriteria</option>
                    <option value="1">K001 - Penghasilan Keluarga</option>
                    <option value="2">K002 - Tanggungan Keluarga</option>
                    <option value="3">K003 - Kondisi Rumah</option>
                    <option value="4">K004 - Status Pekerjaan</option>
                    <option value="5">K005 - Kepemilikan Aset</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Daftar Sub Kriteria</h2>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Sub Kriteria</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kriteria Utama</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Bobot Lokal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($subKriteria as $index => $item)
                    <tr class="hover:bg-gray-50 transition-colors" 
                        x-show="filterData('{{ $item->kode_sub_kriteria }}', '{{ $item->nama_sub_kriteria }}', {{ $item->kriteria_id }})"
                        x-transition>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-pln-softblue text-pln-darkblue text-sm font-semibold rounded-full">
                                {{ $item->kode_sub_kriteria }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ $item->nama_sub_kriteria }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $item->kriteria_utama }}</td>
                        <td class="px-6 py-4 text-sm text-gray-800">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-2 max-w-[100px]">
                                    <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue h-2 rounded-full" 
                                         style="width: {{ $item->bobot_lokal * 100 }}%"></div>
                                </div>
                                <span class="font-semibold">{{ number_format($item->bobot_lokal, 2) }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($item->is_active)
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full flex items-center gap-1 w-fit">
                                <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                Aktif
                            </span>
                            @else
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-full">
                                Tidak Aktif
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button 
                                    @click="openEditModal({{ json_encode($item) }})"
                                    class="p-2 bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-100 transition-colors"
                                    title="Edit">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <button 
                                    @click="deleteSubKriteria({{ $item->id }})"
                                    class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors"
                                    title="Hapus">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-16 h-16 text-gray-300 mb-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                <p class="text-gray-500 text-lg font-medium">Belum ada sub kriteria</p>
                                <p class="text-gray-400 text-sm mt-1">Klik tombol "Tambah Sub Kriteria" untuk memulai</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-600">
                    Menampilkan <span class="font-semibold">1</span> sampai <span class="font-semibold">{{ $subKriteria->count() }}</span> dari <span class="font-semibold">{{ $subKriteria->count() }}</span> data
                </p>
                <div class="flex gap-2">
                    <button class="px-3 py-1 border border-gray-300 rounded-lg text-sm hover:bg-gray-100 disabled:opacity-50" disabled>
                        Sebelumnya
                    </button>
                    <button class="px-3 py-1 bg-pln-lightblue text-white rounded-lg text-sm">1</button>
                    <button class="px-3 py-1 border border-gray-300 rounded-lg text-sm hover:bg-gray-100">
                        Selanjutnya
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Modal --}}
    @include('partials.admin.subkriteria.edit-modal-sub-kriteria')

    {{-- Delete Confirmation Modal --}}
    @include('partials.admin.subkriteria.confirm-delete-modal')
</div>

<script>
function subKriteriaManager() {
    return {
        searchQuery: '',
        filterKriteria: '',
        showDetailModal: false,
        showEditModal: false,
        showDeleteModal: false,
        detailData: {},
        editData: {
            id: null,
            kode_sub_kriteria: '',
            nama_sub_kriteria: '',
            kriteria_id: '',
            kriteria_utama: '',
            bobot_lokal: '',
            is_active: false
        },
        deleteId: null,

        filterData(kode, nama, kriteriaId) {
            // Filter berdasarkan search query
            let searchMatch = true;
            if (this.searchQuery !== '') {
                const query = this.searchQuery.toLowerCase();
                searchMatch = kode.toLowerCase().includes(query) || 
                             nama.toLowerCase().includes(query);
            }

            // Filter berdasarkan kriteria utama
            let kriteriaMatch = true;
            if (this.filterKriteria !== '') {
                kriteriaMatch = kriteriaId == this.filterKriteria;
            }

            return searchMatch && kriteriaMatch;
        },

        openDetailModal(item) {
            this.detailData = {
                kode_sub_kriteria: item.kode_sub_kriteria,
                nama_sub_kriteria: item.nama_sub_kriteria,
                kriteria_utama: item.kriteria_utama,
                bobot_lokal: item.bobot_lokal,
                is_active: item.is_active
            };
            this.showDetailModal = true;
            document.body.style.overflow = 'hidden';
        },

        closeDetailModal() {
            this.showDetailModal = false;
            document.body.style.overflow = 'auto';
        },

        openEditModal(item) {
            this.editData = {
                id: item.id,
                kode_sub_kriteria: item.kode_sub_kriteria,
                nama_sub_kriteria: item.nama_sub_kriteria,
                kriteria_id: item.kriteria_id,
                kriteria_utama: item.kriteria_utama,
                bobot_lokal: item.bobot_lokal,
                is_active: item.is_active == 1
            };
            this.showEditModal = true;
            document.body.style.overflow = 'hidden';
            
            setTimeout(() => {
                console.log('Edit Modal State:', this.showEditModal);
                console.log('Edit Data:', this.editData);
            }, 100);
        },

        closeEditModal() {
            this.showEditModal = false;
            document.body.style.overflow = 'auto';
        },

        updateSubKriteria() {
            console.log('Update Data:', this.editData);
            alert('Data berhasil diupdate!\n\nID: ' + this.editData.id + '\nKode: ' + this.editData.kode_sub_kriteria + '\nNama: ' + this.editData.nama_sub_kriteria);
            this.closeEditModal();
            window.location.reload();
        },

        deleteSubKriteria(id) {
            this.deleteId = id;
            this.showDeleteModal = true;
            document.body.style.overflow = 'hidden';
        },

        closeDeleteModal() {
            this.showDeleteModal = false;
            this.deleteId = null;
            document.body.style.overflow = 'auto';
        },

        confirmDelete() {
            console.log('Delete ID:', this.deleteId);
            alert('Data dengan ID ' + this.deleteId + ' berhasil dihapus!');
            this.closeDeleteModal();
            window.location.reload();
        }
    }
}
</script>

<style>
[x-cloak] { 
    display: none !important; 
}
</style>

@endsection
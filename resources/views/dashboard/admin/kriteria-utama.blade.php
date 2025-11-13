@extends('layouts.app')
@section('page_title', 'Kelola Kriteria Utama')
@section('content')

@php
    // Data Dummy Kriteria
    $kriteria = collect([
        (object)[
            'id' => 1,
            'kode_kriteria' => 'K001',
            'nama_kriteria' => 'Penghasilan',
            'bobot_global' => 0.35,
            'tipe' => 'benefit',
            'is_active' => 1
        ],
        (object)[
            'id' => 2,
            'kode_kriteria' => 'K002',
            'nama_kriteria' => 'Tanggungan Keluarga',
            'bobot_global' => 0.25,
            'tipe' => 'cost',
            'is_active' => 1
        ],
        (object)[
            'id' => 3,
            'kode_kriteria' => 'K003',
            'nama_kriteria' => 'Kondisi Rumah',
            'bobot_global' => 0.20,
            'tipe' => 'cost',
            'is_active' => 1
        ],
        (object)[
            'id' => 4,
            'kode_kriteria' => 'K004',
            'nama_kriteria' => 'Kepemilikan Aset',
            'bobot_global' => 0.15,
            'tipe' => 'cost',
            'is_active' => 1
        ],
        (object)[
            'id' => 5,
            'kode_kriteria' => 'K005',
            'nama_kriteria' => 'Jarak Lokasi',
            'bobot_global' => 0.05,
            'tipe' => 'cost',
            'is_active' => 0
        ],
    ]);
@endphp

<div class="space-y-6" x-data="kriteriaManager()">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Kelola Kriteria Utama</h1>
            <p class="text-gray-500 mt-2">Kelola kriteria penilaian untuk sistem evaluasi kandidat</p>
        </div>
        <a href="{{ route('admin.tambah-kriteria') }}" class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg hover:shadow-lg transition-all duration-200">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Kriteria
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
                Data kriteria berhasil disimpan!
            </x-alert>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stats-card 
            title="Total Kriteria" 
            :value="$kriteria->count()"
            subtitle="Total keseluruhan kriteria"
            bgColor="bg-pln-softblue"
            borderColor="border-pln-lightblue">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 11l3 3L22 4"></path>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                </svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card 
            title="Kriteria Aktif" 
            :value="$kriteria->where('is_active', 1)->count()"
            subtitle="Siap digunakan untuk penilaian"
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
            title="Total Bobot" 
            :value="number_format($kriteria->sum('bobot_global'), 2)"
            :subtitle="$kriteria->sum('bobot_global') == 1 ? 'Bobot sudah seimbang ✓' : 'Perlu penyesuaian bobot'"
            :trendType="$kriteria->sum('bobot_global') == 1 ? 'success' : 'warning'"
            bgColor="bg-amber-100"
            borderColor="border-amber-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-amber-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 6v6l4 2"></path>
                </svg>
            </x-slot>
        </x-stats-card>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Daftar Kriteria</h2>
                <div class="flex items-center gap-4">
                    <input 
                        type="text" 
                        placeholder="Cari kriteria..." 
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                        x-model="searchQuery"
                    />
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Kriteria</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Bobot Global</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tipe</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($kriteria as $index => $item)
                    <tr class="hover:bg-gray-50 transition-colors" 
                        x-show="searchFilter('{{ $item->kode_kriteria }}', '{{ $item->nama_kriteria }}')"
                        x-transition>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-pln-softblue text-pln-darkblue text-sm font-semibold rounded-full">
                                {{ $item->kode_kriteria }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ $item->nama_kriteria }}</td>
                        <td class="px-6 py-4 text-sm text-gray-800">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-2 max-w-[100px]">
                                    <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue h-2 rounded-full" 
                                         style="width: {{ $item->bobot_global * 100 }}%"></div>
                                </div>
                                <span class="font-semibold">{{ number_format($item->bobot_global, 2) }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($item->tipe === 'benefit')
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                Benefit
                            </span>
                            @else
                            <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">
                                Cost
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($item->is_active)
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full flex items-center gap-1 w-fit">
                                <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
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
                                <a 
                                    href="{{ url('/admin/kriteria/'.$item->id.'/sub-kriteria') }}"
                                    class="p-2 bg-pln-softblue text-pln-lightblue rounded-lg hover:bg-blue-100 transition-colors"
                                    title="Sub Kriteria">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="9 11 12 14 22 4"></polyline>
                                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                    </svg>
                                </a>
                                 <button 
                                    @click="deleteKriteria({{ $item->id }})"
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
                                <p class="text-gray-500 text-lg font-medium">Belum ada kriteria</p>
                                <p class="text-gray-400 text-sm mt-1">Klik tombol "Tambah Kriteria" untuk memulai</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Edit Modal --}}
    @include('partials.admin.kriteria.edit-modal-kriteria-utama')

    {{-- confirm delete modal --}}
    @include('partials.admin.kriteria.confirm-delete-modal')
</div>

<script>
function kriteriaManager() {
    return {
        searchQuery: '',
        showEditModal: false, // ✅ Sudah ada
        editData: {
            id: null,
            kode_kriteria: '',
            nama_kriteria: '',
            bobot_global: '',
            tipe: '',
            is_active: false
        },

        searchFilter(kode, nama) {
            if (this.searchQuery === '') return true;
            
            const query = this.searchQuery.toLowerCase();
            return kode.toLowerCase().includes(query) || 
                   nama.toLowerCase().includes(query);
        },

        openEditModal(item) {
            this.editData = {
                id: item.id,
                kode_kriteria: item.kode_kriteria,
                nama_kriteria: item.nama_kriteria,
                bobot_global: item.bobot_global,
                tipe: item.tipe,
                is_active: item.is_active == 1
            };
            this.showEditModal = true;
            document.body.style.overflow = 'hidden';
            
            // ✅ Tambahkan delay untuk memastikan Alpine sudah siap
            setTimeout(() => {
                console.log('Modal State:', this.showEditModal);
                console.log('Edit Data:', this.editData);
            }, 100);
        },

        closeEditModal() {
            this.showEditModal = false;
            document.body.style.overflow = 'auto';
        },

        updateKriteria() {
            console.log('Update Data:', this.editData);
            alert('Data berhasil diupdate!\n\nID: ' + this.editData.id + '\nKode: ' + this.editData.kode_kriteria + '\nNama: ' + this.editData.nama_kriteria);
            this.closeEditModal();
            window.location.reload();
        },

        deleteKriteria(id) {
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
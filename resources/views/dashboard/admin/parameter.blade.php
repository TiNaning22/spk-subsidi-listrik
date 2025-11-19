@extends('layouts.app')
@section('page_title', 'Kelola Parameter Nilai')
@section('content')

{{-- @php
    // Data Dummy Parameter Nilai
    $parameterNilai = collect([
        (object)[
            'id' => 1,
            'sub_kriteria_id' => 1,
            'sub_kriteria_kode' => 'SK001',
            'sub_kriteria_nama' => 'Penghasilan Sangat Rendah',
            'kriteria_nama' => 'Penghasilan',
            'deskripsi' => 'Penghasilan kurang dari 1 juta rupiah per bulan',
            'nilai_mentah' => 5,
            'urutan' => 0,
            'created_at' => '2024-01-15 10:30:00'
        ],
        (object)[
            'id' => 2,
            'sub_kriteria_id' => 1,
            'sub_kriteria_kode' => 'SK001',
            'sub_kriteria_nama' => 'Penghasilan Sangat Rendah',
            'kriteria_nama' => 'Penghasilan',
            'deskripsi' => 'Penghasilan antara 1-2 juta rupiah per bulan',
            'nilai_mentah' => 4,
            'urutan' => 1,
            'created_at' => '2024-01-15 10:35:00'
        ],
        (object)[
            'id' => 3,
            'sub_kriteria_id' => 2,
            'sub_kriteria_kode' => 'SK002',
            'sub_kriteria_nama' => 'Tanggungan Sangat Besar',
            'kriteria_nama' => 'Tanggungan Keluarga',
            'deskripsi' => 'Memiliki lebih dari 5 anggota keluarga yang ditanggung',
            'nilai_mentah' => 5,
            'urutan' => 0,
            'created_at' => '2024-01-16 14:20:00'
        ],
        (object)[
            'id' => 4,
            'sub_kriteria_id' => 3,
            'sub_kriteria_kode' => 'SK003',
            'sub_kriteria_nama' => 'Kondisi Rumah Tidak Layak',
            'kriteria_nama' => 'Kondisi Rumah',
            'deskripsi' => 'Rumah dengan dinding bambu dan atap bocor',
            'nilai_mentah' => 5,
            'urutan' => 0,
            'created_at' => '2024-01-17 09:15:00'
        ],
        (object)[
            'id' => 5,
            'sub_kriteria_id' => 4,
            'sub_kriteria_kode' => 'SK004',
            'sub_kriteria_nama' => 'Tidak Memiliki Aset',
            'kriteria_nama' => 'Kepemilikan Aset',
            'deskripsi' => 'Tidak memiliki kendaraan atau properti berharga',
            'nilai_mentah' => 5,
            'urutan' => 0,
            'created_at' => '2024-01-18 11:45:00'
        ],
    ]);
@endphp --}}

<div class="space-y-6" x-data="parameterManager()">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Kelola Parameter Nilai</h1>
            <p class="text-gray-500 mt-2">Kelola nilai/deskripsi detail untuk setiap sub kriteria</p>
        </div>
        <a href="{{ route('admin.tambah-parameter') }}" class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg hover:shadow-lg transition-all duration-200">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Parameter
        </a>
    </div>

    {{-- Alert Section --}}
    <div x-data="{ show: true }">
        <x-alert 
            type="info" 
            title="Informasi Parameter Nilai" 
            dismissible="true"
            @close="show = false"
            x-show="show">
            Parameter nilai adalah deskripsi detail dan nilai mentah untuk setiap sub kriteria. Nilai ini digunakan dalam proses perhitungan scoring kandidat.
        </x-alert>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-stats-card 
            title="Total Parameter" 
            :value="$parameterNilai->count()"
            subtitle="Total keseluruhan parameter"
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
            title="Sub Kriteria" 
            :value="$parameterNilai->pluck('sub_kriteria_id')->unique()->count()"
            subtitle="Jumlah sub kriteria aktif"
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
            title="Rata-rata Nilai" 
            :value="number_format($parameterNilai->avg('nilai_mentah'), 1)"
            subtitle="Nilai mentah rata-rata"
            trendType="info"
            bgColor="bg-blue-100"
            borderColor="border-blue-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 6v6l4 2"></path>
                </svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card 
            title="Parameter Tertinggi" 
            :value="$parameterNilai->max('nilai_mentah')"
            subtitle="Nilai mentah maksimum"
            trendType="warning"
            bgColor="bg-amber-100"
            borderColor="border-amber-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-amber-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                </svg>
            </x-slot>
        </x-stats-card>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Daftar Parameter Nilai</h2>
                <div class="flex items-center gap-4">
                    <select 
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                        x-model="filterSubKriteria"
                    >
                        <option value="">Semua Sub Kriteria</option>
                        @foreach($subKriteriaList as $sub)
                            <option value="{{ $sub->id }}">
                                {{ $sub->kode_sub_kriteria }} - {{ $sub->nama_sub_kriteria }}
                            </option>
                        @endforeach
                    </select>
                    <input 
                        type="text" 
                        placeholder="Cari parameter..." 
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Sub Kriteria</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Deskripsi Parameter</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nilai</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Urutan</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($parameterNilai as $index => $item)
                    <tr class="hover:bg-gray-50 transition-colors" 
                        x-show="searchFilter('{{ $item->sub_kriteria_kode }}', '{{ $item->deskripsi }}', {{ $item->sub_kriteria_id }})"
                        x-transition>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <div class="space-y-1">
                                <span class="px-3 py-1 bg-pln-softblue text-pln-darkblue text-xs font-semibold rounded-full">
                                    {{ $item->subKriteria->kode_sub_kriteria }}
                                </span>
                                <p class="text-sm font-medium text-gray-800">{{ $item->subKriteria->nama_sub_kriteria }}</p>
                                <p class="text-xs text-gray-500">{{ $item->subKriteria->kriteriaUtama->nama_kriteria }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800">
                            <div class="max-w-md">
                                <p class="font-medium">{{ Str::limit($item->deskripsi, 60) }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Dibuat: {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y H:i') }}
                                </p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-2 max-w-[80px]">
                                    <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue h-2 rounded-full" 
                                         style="width: {{ ($item->nilai_mentah / 5) * 100 }}%"></div>
                                </div>
                                <span class="font-semibold text-pln-darkblue">{{ $item->nilai_mentah }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-full">
                                {{ $item->urutan }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Detail Button --}}
                                <button 
                                    @click="openDetailModal({{ json_encode($item) }})"
                                    class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors"
                                    title="Detail">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="16" x2="12" y2="12"></line>
                                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                    </svg>
                                </button>

                                {{-- Edit Button --}}
                                <button 
                                    @click="openEditModal({{ json_encode($item) }})"
                                    class="p-2 bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-100 transition-colors"
                                    title="Edit">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>

                                {{-- Delete Button --}}
                                <button 
                                    @click="deleteParameter({{ $item->id }})"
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
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-16 h-16 text-gray-300 mb-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                <p class="text-gray-500 text-lg font-medium">Belum ada parameter nilai</p>
                                <p class="text-gray-400 text-sm mt-1">Klik tombol "Tambah Parameter" untuk memulai</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Detail Modal --}}
    @include('partials.admin.parameter.detail-modal-paramete')

    {{-- Edit Modal --}}
    @include('partials.admin.parameter.edit-modal-parameter')

    {{-- Delete Confirmation Modal --}}
    @include('partials.admin.parameter.confirm-delete-modal')
</div>

<script>
function parameterManager() {
    return {
        searchQuery: '',
        filterSubKriteria: '',
        showDetailModal: false,
        showEditModal: false,
        showDeleteModal: false,
        detailData: {},
        editData: {
            id: null,
            sub_kriteria_id: '',
            deskripsi: '',
            nilai_mentah: '',
            urutan: ''
        },
        deleteId: null,

        searchFilter(kode, deskripsi, subKriteriaId) {
            if (this.searchQuery === '' && this.filterSubKriteria === '') return true;
            
            const query = this.searchQuery.toLowerCase();
            const filterMatch = this.filterSubKriteria === '' || this.filterSubKriteria == subKriteriaId;
            const searchMatch = query === '' || 
                               kode.toLowerCase().includes(query) || 
                               deskripsi.toLowerCase().includes(query);
            
            return filterMatch && searchMatch;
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

        openEditModal(item) {
            this.editData = {
                id: item.id,
                sub_kriteria_id: item.sub_kriteria_id,
                deskripsi: item.deskripsi,
                nilai_mentah: item.nilai_mentah,
                urutan: item.urutan
            };
            this.showEditModal = true;
            document.body.style.overflow = 'hidden';
        },

        closeEditModal() {
            this.showEditModal = false;
            document.body.style.overflow = 'auto';
        },

        updateParameter() {
            console.log('Update Parameter:', this.editData);
            alert('Parameter berhasil diupdate!\n\nID: ' + this.editData.id);
            this.closeEditModal();
            window.location.reload();
        },

        deleteParameter(id) {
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
            console.log('Delete Parameter ID:', this.deleteId);
            alert('Parameter dengan ID ' + this.deleteId + ' berhasil dihapus!');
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
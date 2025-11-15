@extends('layouts.app')
@section('page_title', 'Kelola Calon Penerima')
@section('content')

@php
    // Data Dummy Calon Penerima
    $calonPenerima = collect([
        (object)[
            'id' => 1,
            'user_id' => 2,
            'nama_kepala_keluarga' => 'Ahmad Santoso',
            'no_kk' => '3578010101010001',
            'id_pelanggan_pln' => '12345678901',
            'alamat' => 'Jl. Merdeka No. 123',
            'rt' => '001',
            'rw' => '002',
            'kelurahan' => 'Menteng',
            'kecamatan' => 'Jakarta Pusat',
            'no_hp' => '081234567890',
            'keterangan' => 'Keluarga dengan 3 tanggungan',
            'status' => 'dinilai',
            'created_at' => '2024-01-15 10:30:00',
            'surveyor' => (object)[
                'name' => 'surveyor_ahmad',
                'email' => 'surveyor.ahmad@pln.co.id'
            ]
        ],
        (object)[
            'id' => 2,
            'user_id' => 3,
            'nama_kepala_keluarga' => 'Siti Rahayu',
            'no_kk' => '3578010101010002',
            'id_pelanggan_pln' => '12345678902',
            'alamat' => 'Jl. Jenderal Sudirman No. 45',
            'rt' => '003',
            'rw' => '004',
            'kelurahan' => 'Kebayoran Baru',
            'kecamatan' => 'Jakarta Selatan',
            'no_hp' => '081234567891',
            'keterangan' => 'Single parent dengan 2 anak',
            'status' => 'final',
            'created_at' => '2024-01-15 10:35:00',
            'surveyor' => (object)[
                'name' => 'surveyor_siti',
                'email' => 'surveyor.siti@pln.co.id'
            ]
        ],
        (object)[
            'id' => 3,
            'user_id' => 2,
            'nama_kepala_keluarga' => 'Budi Prasetyo',
            'no_kk' => '3578010101010003',
            'id_pelanggan_pln' => '12345678903',
            'alamat' => 'Jl. Thamrin No. 78',
            'rt' => '005',
            'rw' => '006',
            'kelurahan' => 'Gambir',
            'kecamatan' => 'Jakarta Pusat',
            'no_hp' => '081234567892',
            'keterangan' => 'Lansia tinggal sendiri',
            'status' => 'pending',
            'created_at' => '2024-01-15 10:40:00',
            'surveyor' => (object)[
                'name' => 'surveyor_ahmad',
                'email' => 'surveyor.ahmad@pln.co.id'
            ]
        ],
        (object)[
            'id' => 4,
            'user_id' => 4,
            'nama_kepala_keluarga' => 'Maya Sari',
            'no_kk' => '3578010101010004',
            'id_pelanggan_pln' => '12345678904',
            'alamat' => 'Jl. Gatot Subroto No. 56',
            'rt' => '007',
            'rw' => '008',
            'kelurahan' => 'Kuningan',
            'kecamatan' => 'Jakarta Selatan',
            'no_hp' => '081234567893',
            'keterangan' => 'Keluarga dengan disabilitas',
            'status' => 'dinilai',
            'created_at' => '2024-01-15 10:45:00',
            'surveyor' => (object)[
                'name' => 'surveyor_maya',
                'email' => 'surveyor.maya@pln.co.id'
            ]
        ],
        (object)[
            'id' => 5,
            'user_id' => 3,
            'nama_kepala_keluarga' => 'Rizki Pratama',
            'no_kk' => '3578010101010005',
            'id_pelanggan_pln' => '12345678905',
            'alamat' => 'Jl. Hayam Wuruk No. 89',
            'rt' => '009',
            'rw' => '010',
            'kelurahan' => 'Taman Sari',
            'kecamatan' => 'Jakarta Barat',
            'no_hp' => '081234567894',
            'keterangan' => 'Keluarga dengan penghasilan rendah',
            'status' => 'pending',
            'created_at' => '2024-01-15 10:50:00',
            'surveyor' => (object)[
                'name' => 'surveyor_siti',
                'email' => 'surveyor.siti@pln.co.id'
            ]
        ],
    ]);

    $totalPending = $calonPenerima->where('status', 'pending')->count();
    $totalDinilai = $calonPenerima->where('status', 'dinilai')->count();
    $totalFinal = $calonPenerima->where('status', 'final')->count();
@endphp

<div class="space-y-6" x-data="calonPenerimaManager()">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Kelola Calon Penerima</h1>
            <p class="text-gray-500 mt-2">Data calon penerima bantuan beserta informasi surveyor</p>
        </div>
        <a href="{{ route('surveyor.tambah-calon-penerima') }}" class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg hover:shadow-lg transition-all duration-200">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Calon Penerima
        </a>
    </div>

    {{-- Alert Section --}}
    <div x-data="alertManager()" x-ref="alertContainer">
        <template x-if="showAlert">
            <div x-html="alertHTML"></div>
        </template>
    </div>

    {{-- Info Alert --}}
    @if($calonPenerima->count() > 0)
        <x-alert 
            type="info" 
            title="Informasi Data Calon Penerima"
            dismissible="true">
            Total <strong>{{ $calonPenerima->count() }} calon penerima</strong> terdaftar. 
            <strong>{{ $totalPending }} pending</strong>, 
            <strong>{{ $totalDinilai }} dinilai</strong>, 
            <strong>{{ $totalFinal }} final</strong>.
        </x-alert>
    @else
        <x-alert 
            type="warning" 
            title="Data Belum Tersedia"
            dismissible="true">
            Belum ada data calon penerima yang terdaftar.
        </x-alert>
    @endif

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-stats-card 
            title="Total Calon" 
            :value="$calonPenerima->count()"
            subtitle="Seluruh calon penerima"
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
            title="Pending" 
            :value="$totalPending"
            subtitle="Menunggu penilaian"
            trendType="warning"
            bgColor="bg-amber-100"
            borderColor="border-amber-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-amber-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 6v6l4 2"></path>
                </svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card 
            title="Sedang Dinilai" 
            :value="$totalDinilai"
            subtitle="Proses penilaian"
            trendType="info"
            bgColor="bg-blue-100"
            borderColor="border-blue-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card 
            title="Final" 
            :value="$totalFinal"
            subtitle="Sudah dinilai"
            trendType="success"
            bgColor="bg-green-100"
            borderColor="border-green-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </x-slot>
        </x-stats-card>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Daftar Calon Penerima</h2>
                <div class="flex items-center gap-4">
                    <input 
                        type="text" 
                        placeholder="Cari nama atau no KK..." 
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                        x-model="searchQuery"
                    />
                    <select 
                        x-model="statusFilter"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                    >
                        <option value="">Semua Status</option>
                        <option value="pending">Pending</option>
                        <option value="dinilai">Sedang Dinilai</option>
                        <option value="final">Final</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kepala Keluarga</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No KK</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Alamat</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Surveyor</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Daftar</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($calonPenerima as $index => $item)
                    <tr class="hover:bg-gray-50 transition-colors" 
                        x-show="searchFilter('{{ $item->nama_kepala_keluarga }}', '{{ $item->no_kk }}', '{{ $item->status }}')"
                        x-transition>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $item->nama_kepala_keluarga }}</div>
                                <div class="text-sm text-gray-500">{{ $item->no_hp }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800 font-mono">{{ $item->no_kk }}</td>
                        <td class="px-6 py-4">
                            <div class="max-w-xs">
                                <div class="text-sm text-gray-900">{{ $item->alamat }}</div>
                                <div class="text-xs text-gray-500">RT {{ $item->rt }}/RW {{ $item->rw }}, {{ $item->kelurahan }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $item->surveyor->name ?? '-' }}</div>
                            <div class="text-xs text-gray-500">{{ $item->surveyor->email ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($item->status === 'pending')
                            <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full flex items-center gap-1 w-fit">
                                <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 6v6l4 2"></path>
                                </svg>
                                Pending
                            </span>
                            @elseif($item->status === 'dinilai')
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full flex items-center gap-1 w-fit">
                                <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                </svg>
                                Sedang Dinilai
                            </span>
                            @else
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full flex items-center gap-1 w-fit">
                                <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                Final
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button 
                                    @click="openDetailModal({{ json_encode($item) }})"
                                    class="p-2 bg-pln-softblue text-pln-lightblue rounded-lg hover:bg-blue-100 transition-colors"
                                    title="Detail">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="16" x2="12" y2="12"></line>
                                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                    </svg>
                                </button>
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
                                    @click="deleteCalonPenerima({{ $item->id }})"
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
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-16 h-16 text-gray-300 mb-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                                <p class="text-gray-500 text-lg font-medium">Belum ada calon penerima</p>
                                <p class="text-gray-400 text-sm mt-1">Klik tombol "Tambah Calon Penerima" untuk memulai</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Detail Modal --}}
    @include('partials.surveyor.detail-modal-calon-penerima')

    {{-- Edit Modal --}}
    @include('partials.surveyor.edit-modal-calon-penerima')

    {{-- Delete Confirmation Modal --}}
    @include('partials.surveyor.confirm-delete-modal')
</div>

<script>
function calonPenerimaManager() {
    return {
        searchQuery: '',
        statusFilter: '',
        showDetailModal: false,
        showEditModal: false,
        showDeleteModal: false,
        detailData: {},
        editData: {
            id: null,
            nama_kepala_keluarga: '',
            no_kk: '',
            id_pelanggan_pln: '',
            alamat: '',
            rt: '',
            rw: '',
            kelurahan: '',
            kecamatan: '',
            no_hp: '',
            keterangan: '',
            status: 'pending',
            user_id: null
        },
        deleteId: null,

        searchFilter(nama, noKK, status) {
            if (this.searchQuery === '' && this.statusFilter === '') return true;
            
            const query = this.searchQuery.toLowerCase();
            const statusMatch = this.statusFilter === '' || status === this.statusFilter;
            const searchMatch = nama.toLowerCase().includes(query) || noKK.includes(query);
            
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

        openEditModal(item) {
            this.editData = { ...item };
            this.showEditModal = true;
            document.body.style.overflow = 'hidden';
        },

        closeEditModal() {
            this.showEditModal = false;
            document.body.style.overflow = 'auto';
        },

        updateCalonPenerima() {
            console.log('Update Data:', this.editData);
            this.showAlert('success', 'Berhasil!', 'Data calon penerima berhasil diperbarui.');
            this.closeEditModal();
        },

        deleteCalonPenerima(id) {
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
            this.showAlert('success', 'Berhasil!', 'Data calon penerima berhasil dihapus.');
            this.closeDeleteModal();
        },

        showAlert(type, title, message) {
            const alertContainer = this.$el.querySelector('[x-ref="alertContainer"]');
            if (alertContainer && alertContainer.__x) {
                alertContainer.__x.$data.showAlertMessage(type, title, message);
            }
        }
    }
}

function alertManager() {
    return {
        showAlert: false,
        alertHTML: '',

        showAlertMessage(type, title, message) {
            const alertConfig = {
                'success': {
                    bg: 'bg-green-50',
                    border: 'border-green-200', 
                    icon: `<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>`,
                    iconBg: 'bg-green-100',
                    iconColor: 'text-green-600',
                    text: 'text-green-800'
                },
                'info': {
                    bg: 'bg-blue-50',
                    border: 'border-blue-200',
                    icon: `<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>`,
                    iconBg: 'bg-blue-100',
                    iconColor: 'text-blue-600',
                    text: 'text-blue-800'
                },
                'warning': {
                    bg: 'bg-amber-50',
                    border: 'border-amber-200',
                    icon: `<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3.05h16.94a2 2 0 0 0 1.71-3.05L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>`,
                    iconBg: 'bg-amber-100',
                    iconColor: 'text-amber-600',
                    text: 'text-amber-800'
                },
                'danger': {
                    bg: 'bg-red-50',
                    border: 'border-red-200',
                    icon: `<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>`,
                    iconBg: 'bg-red-100',
                    iconColor: 'text-red-600',
                    text: 'text-red-800'
                }
            };

            const config = alertConfig[type] || alertConfig.info;

            this.alertHTML = `
                <div class="rounded-lg border ${config.border} ${config.bg} p-4">
                    <div class="flex gap-4">
                        <div class="w-10 h-10 ${config.iconBg} rounded-lg flex items-center justify-center flex-shrink-0 ${config.iconColor}">
                            ${config.icon}
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold ${config.text}">${title}</p>
                            <div class="${config.text} text-sm mt-1">
                                ${message}
                            </div>
                        </div>
                        <button @click="showAlert = false" class="flex-shrink-0 ${config.iconColor} hover:opacity-70 transition-opacity">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </div>
                </div>
            `;

            this.showAlert = true;

            setTimeout(() => {
                this.showAlert = false;
            }, 5000);
        }
    }
}
</script>

<style>
[x-cloak] { 
    display: none !important; 
}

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
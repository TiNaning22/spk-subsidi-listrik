@extends('layouts.app')
@section('page_title', 'Kelola Calon Penerima')
@section('content')

<div class="space-y-6" x-data="calonPenerimaManager()">
    
    {{-- ✅ ALERT COMPONENT UNTUK OPERASI CRUD --}}
    <div x-show="alertState.show" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform translate-y-2"
         class="fixed top-4 right-4 z-[60] max-w-sm w-full">
        <div class="rounded-lg border p-4 shadow-lg"
             :class="{
                 'bg-green-50 border-green-200': alertState.type === 'success',
                 'bg-red-50 border-red-200': alertState.type === 'danger',
                 'bg-amber-50 border-amber-200': alertState.type === 'warning',
                 'bg-blue-50 border-blue-200': alertState.type === 'info'
             }">
            <div class="flex gap-3">
                {{-- Icon --}}
                <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5"
                     :class="{
                         'text-green-600': alertState.type === 'success',
                         'text-red-600': alertState.type === 'danger',
                         'text-amber-600': alertState.type === 'warning',
                         'text-blue-600': alertState.type === 'info'
                     }">
                    <svg x-show="alertState.type === 'success'" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <svg x-show="alertState.type === 'danger'" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                    </svg>
                    <svg x-show="alertState.type === 'warning'" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    <svg x-show="alertState.type === 'info'" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                </div>

                {{-- Content --}}
                <div class="flex-1">
                    <p class="font-semibold" 
                       :class="{
                           'text-green-800': alertState.type === 'success',
                           'text-red-800': alertState.type === 'danger',
                           'text-amber-800': alertState.type === 'warning',
                           'text-blue-800': alertState.type === 'info'
                       }">
                        <span x-text="alertState.title"></span>
                    </p>
                    <div class="text-sm mt-1"
                         :class="{
                             'text-green-700': alertState.type === 'success',
                             'text-red-700': alertState.type === 'danger',
                             'text-amber-700': alertState.type === 'warning',
                             'text-blue-700': alertState.type === 'info'
                         }">
                        <span x-text="alertState.message"></span>
                    </div>
                </div>

                {{-- Close Button --}}
                <button @click="closeAlert()" class="flex-shrink-0 hover:opacity-70 transition-opacity"
                        :class="{
                            'text-green-600': alertState.type === 'success',
                            'text-red-600': alertState.type === 'danger',
                            'text-amber-600': alertState.type === 'warning',
                            'text-blue-600': alertState.type === 'info'
                        }">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Kelola Calon Penerima</h1>
            <p class="text-gray-500 mt-2">Data calon penerima bantuan beserta informasi surveyor</p>
            <div>
            
            {{-- @if($periodeAktif)
            <div class="mt-2 flex items-center gap-2 text-sm">
                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded">Periode: {{ $periodeAktif->nama_periode }}</span>
                <span class="text-gray-500">
                    {{ \Carbon\Carbon::parse($periodeAktif->tanggal_mulai)->format('d M Y') }} - 
                    {{ \Carbon\Carbon::parse($periodeAktif->tanggal_selesai)->format('d M Y') }}
                </span>
            </div>
            @endif --}}
        </div>
        </div>
        <a href="{{ route('surveyor.tambah-calon-penerima') }}" class="flex items-center gap-2 px-4 py-2 bg-pln-lightblue text-white rounded-lg hover:bg-pln-darkblue hover:shadow-lg transition-all duration-200">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Calon Penerima
        </a>
    </div>

    {{-- Session Alerts --}}
    @if(session('success'))
    <div x-data="{ showSessionAlert: true }">
        <x-alert 
            type="success" 
            title="Berhasil!" 
            dismissible="true"
            @close="showSessionAlert = false"
            x-show="showSessionAlert">
            {{ session('success') }}
        </x-alert>
    </div>
    @endif

    @if(session('error'))
    <div x-data="{ showSessionError: true }">
        <x-alert 
            type="danger" 
            title="Terjadi Kesalahan!" 
            dismissible="true"
            @close="showSessionError = false"
            x-show="showSessionError">
            {{ session('error') }}
        </x-alert>
    </div>
    @endif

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
            :value="$totalCalonAll"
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
        @if($calonPenerima->hasPages())
<div class="px-6 py-4 border-t border-gray-200">
    {{ $calonPenerima->links('vendor.pagination.tailwind') }}
</div>
@endif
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
        isLoading: false,
        
        // ✅ Alert State untuk semua operasi
        alertState: {
            show: false,
            type: 'success',
            title: '',
            message: ''
        },

        // ✅ Fungsi untuk menampilkan alert
        showAlert(type, title, message) {
            this.alertState = {
                show: true,
                type: type,
                title: title,
                message: message
            };
            
            // Auto hide setelah beberapa detik
            const duration = type === 'success' ? 5000 : 8000;
            setTimeout(() => {
                if (this.alertState.show) {
                    this.alertState.show = false;
                }
            }, duration);
        },

        // ✅ Fungsi untuk menutup alert
        closeAlert() {
            this.alertState.show = false;
        },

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

        async updateCalonPenerima() {
            if (this.isLoading) return;
            
            try {
                this.isLoading = true;
                
                const formData = new FormData();
                formData.append('_method', 'PUT');
                
                // Append all form fields
                Object.keys(this.editData).forEach(key => {
                    if (this.editData[key] !== null && this.editData[key] !== undefined) {
                        formData.append(key, this.editData[key]);
                    }
                });

                const response = await fetch(`/calon-penerima/${this.editData.id}`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    this.showAlert('success', 'Berhasil!', 'Data calon penerima berhasil diupdate!');
                    this.closeEditModal();
                    // Reload halaman setelah 1.5 detik untuk memberi waktu melihat alert
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    if (result.errors) {
                        const errorList = Object.values(result.errors).flat().join(', ');
                        this.showAlert('danger', 'Validasi Gagal!', errorList);
                    } else {
                        this.showAlert('danger', 'Gagal!', result.message || 'Gagal memperbarui data.');
                    }
                }
            } catch (error) {
                console.error('Error updating calon penerima:', error);
                this.showAlert('danger', 'Error!', 'Terjadi kesalahan saat memperbarui data.');
            } finally {
                this.isLoading = false;
            }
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

        async confirmDelete() {
            if (this.isLoading) return;
            
            try {
                this.isLoading = true;

                const formData = new FormData();
                formData.append('_method', 'DELETE');

                const response = await fetch(`/calon-penerima/${this.deleteId}`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    this.showAlert('success', 'Berhasil!', 'Data calon penerima berhasil dihapus!');
                    this.closeDeleteModal();
                    // Reload halaman setelah 1.5 detik untuk memberi waktu melihat alert
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    this.showAlert('danger', 'Gagal!', result.message || 'Gagal menghapus data.');
                }
            } catch (error) {
                console.error('Error deleting calon penerima:', error);
                this.showAlert('danger', 'Error!', 'Terjadi kesalahan saat menghapus data.');
            } finally {
                this.isLoading = false;
            }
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
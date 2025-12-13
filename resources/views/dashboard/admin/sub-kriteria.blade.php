@extends('layouts.app')
@section('page_title', 'Daftar Sub Kriteria')
@section('content')

<div class="space-y-6" x-data="subKriteriaManager()">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Daftar Sub Kriteria</h1>
            <p class="text-gray-500 mt-2">Kelola parameter dari kriteria penilaian utama</p>
        </div>
        <a href="{{ route('admin.tambah.sub-kriteria') }}" class="flex items-center gap-2 px-4 py-2 bg-pln-lightblue text-white rounded-lg hover:bg-pln-darkblue hover:bg-pln-darkblue hover:shadow-lg transition-all duration-200">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Sub Kriteria
        </a>
    </div>

        <div x-show="alertState.show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform translate-y-2"
         class="fixed top-4 right-4 z-50 max-w-sm w-full">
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
            :subtitle="($subKriteria->count() > 0 ? round(($subKriteria->where('is_active', 1)->count() / $subKriteria->count()) * 100) : 0) . '% dari total'"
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
            :subtitle="($subKriteria->count() > 0 ? round(($subKriteria->where('is_active', 0)->count() / $subKriteria->count()) * 100) : 0) . '% dari total'"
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
            :value="number_format($subKriteria->count() > 0 ? $subKriteria->avg('bobot_lokal') : 0, 2)"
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

    {{-- Table Card --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Daftar Sub Kriteria</h2>
                <div class="flex items-center gap-4">
                    <select 
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                        x-model="filterKriteria"
                    >
                        <option value="">Semua Kriteria</option>
                        @foreach($kriteriaUtamaList as $kriteria)
                        <option value="{{ $kriteria->id }}">{{ $kriteria->kode_kriteria }} - {{ $kriteria->nama_kriteria }}</option>
                        @endforeach
                    </select>
                    <input 
                        type="text" 
                        placeholder="Cari sub kriteria..." 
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
                        x-show="filterData('{{ $item->kode_sub_kriteria }}', '{{ $item->nama_sub_kriteria }}', {{ $item->kriteria_utama_id }})"
                        x-transition>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-pln-softblue text-pln-darkblue text-sm font-semibold rounded-full">
                                {{ $item->kode_sub_kriteria }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ $item->nama_sub_kriteria }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $item->kriteriaUtama->nama_kriteria ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-800">
                            <div class="flex items-center gap-2">
                                {{-- <div class="flex-1 bg-gray-200 rounded-full h-2 max-w-[100px]">
                                    <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue h-2 rounded-full" 
                                         style="width: {{ min($item->bobot_lokal * 100, 100) }}%"></div>
                                </div> --}}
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
            kriteria_utama_id: '',
            kriteria_utama: '',
            bobot_lokal: '',
            is_active: false
        },
        deleteId: null,
        sisaBobotEdit: null,
        alertState: {
            show: false,
            type: 'success',
            title: '',
            message: ''
        },

        showAlert(type, title, message) {
            this.alertState = {
                show: true,
                type: type,
                title: title,
                message: message
            };

            // Auto close after 5 seconds
            setTimeout(() => {
                this.closeAlert();
            }, 5000);
        },

        closeAlert() {
            this.alertState.show = false;
        },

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
                kriteria_utama: item.kriteriaUtama?.nama_kriteria || 'N/A',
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

        async openEditModal(item) {
            this.editData = {
                id: item.id,
                kode_sub_kriteria: item.kode_sub_kriteria,
                nama_sub_kriteria: item.nama_sub_kriteria,
                kriteria_utama_id: item.kriteria_utama_id,
                kriteria_utama: item.kriteriaUtama?.nama_kriteria || 'N/A',
                bobot_lokal: item.bobot_lokal,
                is_active: item.is_active == 1
            };
            this.showEditModal = true;
            document.body.style.overflow = 'hidden';
            
            // Load bobot info untuk kriteria yang dipilih
            await this.loadBobotInfoEdit(item.kriteria_utama_id, item.id);
        },

        closeEditModal() {
            this.showEditModal = false;
            this.sisaBobotEdit = null;
            document.body.style.overflow = 'auto';
        },

        async loadBobotInfoEdit(kriteriaUtamaId, currentSubKriteriaId) {
            if (!kriteriaUtamaId) {
                this.sisaBobotEdit = null;
                return;
            }

            try {
                const response = await fetch(`/sub-kriteria/bobot-summary/${kriteriaUtamaId}`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();
                
                if (result.success) {
                    // Hitung sisa bobot tanpa menghitung bobot sub kriteria yang sedang diedit
                    const currentBobot = result.data.sub_kriteria.find(sk => sk.id === currentSubKriteriaId)?.bobot_lokal || 0;
                    this.sisaBobotEdit = result.data.sisa_bobot + currentBobot;
                }
            } catch (error) {
                console.error('Error loading bobot info:', error);
            }
        },

        async updateSubKriteria() {
            // Validasi form
            if (!this.editData.kode_sub_kriteria || !this.editData.nama_sub_kriteria || 
                !this.editData.bobot_lokal || !this.editData.kriteria_utama_id) {
                this.showAlert('warning', 'Validasi Gagal', 'Semua field wajib diisi!');
                return;
            }

            // Validasi bobot
            const bobot = parseFloat(this.editData.bobot_lokal);
            if (bobot < 0 || bobot > 1) {
                this.showAlert('warning', 'Validasi Gagal', 'Bobot lokal harus antara 0 dan 1');
                return;
            }

            // Validasi sisa bobot
            if (this.sisaBobotEdit !== null && bobot > this.sisaBobotEdit) {
                this.showAlert('warning', 'Validasi Gagal', `Bobot yang dimasukkan melebihi sisa bobot yang tersedia (${this.sisaBobotEdit.toFixed(2)})`);
                return;
            }

            try {
                const response = await fetch(`/sub-kriteria/${this.editData.id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        kriteria_utama_id: this.editData.kriteria_utama_id,
                        kode_sub_kriteria: this.editData.kode_sub_kriteria,
                        nama_sub_kriteria: this.editData.nama_sub_kriteria,
                        bobot_lokal: parseFloat(this.editData.bobot_lokal),
                        is_active: this.editData.is_active
                    })
                });

                const data = await response.json();

                if (data.success) {
                    this.showAlert('success', 'Berhasil!', 'Sub kriteria berhasil diperbarui');
                    this.closeEditModal();
                    
                    // Reload page after 1.5 seconds
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    // Tampilkan error validasi jika ada
                    if (data.errors) {
                        let errorMsg = '';
                        Object.values(data.errors).forEach(error => {
                            errorMsg += error[0] + '\n';
                        });
                        this.showAlert('danger', 'Validasi Gagal', errorMsg.trim());
                    } else {
                        this.showAlert('danger', 'Gagal', data.message || 'Gagal memperbarui sub kriteria');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                this.showAlert('danger', 'Error', 'Terjadi kesalahan saat memperbarui data');
            }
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

        async confirmDelete() {
            if (!this.deleteId) return;

            try {
                const response = await fetch(`/sub-kriteria/${this.deleteId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showAlert('success', 'Berhasil!', 'Sub kriteria berhasil dihapus');
                    this.closeDeleteModal();
                    
                    // Reload page after 1.5 seconds
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    this.showAlert('danger', 'Gagal', data.message || 'Gagal menghapus sub kriteria');
                    this.closeDeleteModal();
                }
            } catch (error) {
                console.error('Error:', error);
                this.showAlert('danger', 'Error', 'Terjadi kesalahan saat menghapus data');
                this.closeDeleteModal();
            }
        },

        async toggleStatus(id) {
            try {
                const response = await fetch(`/sub-kriteria/${id}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showAlert('success', 'Berhasil!', data.message);
                    
                    // Reload page after 1 second
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    this.showAlert('danger', 'Gagal', data.message || 'Gagal mengubah status');
                }
            } catch (error) {
                console.error('Error:', error);
                this.showAlert('danger', 'Error', 'Terjadi kesalahan saat mengubah status');
            }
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
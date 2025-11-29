@extends('layouts.app')
@section('page_title', 'Kelola Periode')
@section('content')

<div class="space-y-6" x-data="periodeManager()">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Kelola Periode</h1>
            <p class="text-gray-500 mt-2">Kelola periode penilaian untuk sistem evaluasi kandidat</p>
        </div>
        <a href="{{ route('admin.tambah.periode') }}" 
           class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg hover:shadow-lg transition-all duration-200">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Periode
        </a>
    </div>

    {{-- Alert Component --}}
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

    {{-- Success Alert --}}
    @if(session('success'))
    <div x-data="{ showSuccess: true }">
        <x-alert 
            type="success" 
            title="Berhasil!" 
            dismissible="true"
            @close="showSuccess = false"
            x-show="showSuccess">
            {{ session('success') }}
        </x-alert>
    </div>
    @endif

    {{-- Error Alert --}}
    @if(session('error'))
    <div x-data="{ showError: true }">
        <x-alert 
            type="danger" 
            title="Terjadi Kesalahan!" 
            dismissible="true"
            @close="showError = false"
            x-show="showError">
            {{ session('error') }}
        </x-alert>
    </div>
    @endif

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-stats-card 
            title="Total Periode" 
            :value="$periodes->count()"
            subtitle="Total keseluruhan periode"
            bgColor="bg-pln-softblue"
            borderColor="border-pln-lightblue">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card 
            title="Periode Aktif" 
            :value="$periodes->where('is_active', 1)->count()"
            subtitle="Sedang berjalan"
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
            title="Akan Datang" 
            :value="$periodes->where('tanggal_mulai', '>', now())->count()"
            subtitle="Periode mendatang"
            trendType="info"
            bgColor="bg-blue-100"
            borderColor="border-blue-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card 
            title="Selesai" 
            :value="$periodes->where('tanggal_selesai', '<', now())->count()"
            subtitle="Periode telah berakhir"
            trendType="neutral"
            bgColor="bg-gray-100"
            borderColor="border-gray-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </x-slot>
        </x-stats-card>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Daftar Periode</h2>
                {{-- <div class="flex items-center gap-4">
                    <input 
                        type="text" 
                        placeholder="Cari periode..." 
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                        x-model="searchQuery"
                    />
                </div> --}}
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Periode</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Mulai</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Selesai</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Deskripsi</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    
                    @forelse($periodes as $index => $periode)
                    {{-- @dd($periodes) --}}
                    <tr class="hover:bg-gray-50 transition-colors" 
                        zx-show="searchFilter('{{ $periode->kode_periode }}', '{{ $periode->nama_periode }}', '{{ $periode->deskripsi }}')"
                        x-transition>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-pln-softblue text-pln-darkblue text-sm font-semibold rounded-full">
                                {{ $periode->kode_periode }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ $periode->nama_periode }}</td>
                        <td class="px-6 py-4 text-sm text-gray-800">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                {{ \Carbon\Carbon::parse($periode->tanggal_mulai)->format('d M Y') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                {{ \Carbon\Carbon::parse($periode->tanggal_selesai)->format('d M Y') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 max-w-xs">
                            <div class="truncate" title="{{ $periode->deskripsi }}">
                                {{ Str::limit($periode->deskripsi, 50) }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $now = now();
                                $start = \Carbon\Carbon::parse($periode->tanggal_mulai);
                                $end = \Carbon\Carbon::parse($periode->tanggal_selesai);
                            @endphp
                            
                            @if($periode->is_active)
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full flex items-center gap-1 w-fit">
                                <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                Aktif
                            </span>
                            @elseif($start->isFuture())
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">
                                Akan Datang
                            </span>
                            @elseif($end->isPast())
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-full">
                                Selesai
                            </span>
                            @else
                            <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full">
                                Tidak Aktif
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                @if(!$periode->is_active && $start->isFuture())
                                <button 
                                    @click="activatePeriode({{ $periode->id }})"
                                    class="p-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition-colors"
                                    title="Aktifkan">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </button>
                                @endif
                                
                                <button 
                                    @click="deletePeriode({{ $periode->id }}, '{{ $periode->nama_periode }}')"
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
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <p class="text-gray-500 text-lg font-medium">Belum ada periode</p>
                                <p class="text-gray-400 text-sm mt-1">Klik tombol "Tambah Periode" untuk memulai</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Confirm Delete Modal --}}
    <div x-show="deleteModal.show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md"
             @click.away="deleteModal.show = false">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-xl font-semibold text-gray-800">Konfirmasi Hapus</h3>
            </div>
            
            <div class="p-6">
                <p class="text-gray-600 mb-4">Apakah Anda yakin ingin menghapus periode <span class="font-semibold" x-text="deleteModal.nama"></span>?</p>
                <p class="text-sm text-amber-600 bg-amber-50 p-3 rounded-lg">
                    <strong>Peringatan:</strong> Data yang dihapus tidak dapat dikembalikan.
                </p>
            </div>
            
            <div class="flex justify-end gap-3 p-6 border-t border-gray-200">
                <button type="button" 
                        @click="deleteModal.show = false"
                        class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="button" 
                        @click="confirmDelete()"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function periodeManager() {
    return {
        searchQuery: '',
        alertState: {
            show: false,
            type: 'success',
            title: '',
            message: ''
        },
        deleteModal: {
            show: false,
            id: null,
            nama: ''
        },
        
        searchFilter(kode, nama, deskripsi) {
            if (!this.searchQuery) return true;
            const query = this.searchQuery.toLowerCase();
            return kode.toLowerCase().includes(query) || 
                   nama.toLowerCase().includes(query) ||
                   deskripsi.toLowerCase().includes(query);
        },
        
        showAlert(type, title, message) {
            this.alertState = { show: true, type, title, message };
            setTimeout(() => this.closeAlert(), 5000);
        },
        
        closeAlert() {
            this.alertState.show = false;
        },
        
        deletePeriode(id, nama) {
            this.deleteModal = { show: true, id, nama };
        },
        
        async confirmDelete() {
            try {
                const response = await fetch(`/admin/periode/${this.deleteModal.id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                
                const result = await response.json();
                
                if (response.ok) {
                    this.showAlert('success', 'Berhasil!', result.message);
                    this.deleteModal.show = false;
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    this.showAlert('danger', 'Error!', result.message || 'Terjadi kesalahan');
                    this.deleteModal.show = false;
                }
            } catch (error) {
                this.showAlert('danger', 'Error!', 'Terjadi kesalahan jaringan');
                this.deleteModal.show = false;
            }
        },
        
        async activatePeriode(id) {
            if (!confirm('Apakah Anda yakin ingin mengaktifkan periode ini?')) return;
            
            try {
                const response = await fetch(`/admin/periode/${id}/activate`, {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                
                const result = await response.json();
                
                if (response.ok) {
                    this.showAlert('success', 'Berhasil!', result.message);
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    this.showAlert('danger', 'Error!', result.message || 'Terjadi kesalahan');
                }
            } catch (error) {
                this.showAlert('danger', 'Error!', 'Terjadi kesalahan jaringan');
            }
        }
    }
}
</script>

@endsection
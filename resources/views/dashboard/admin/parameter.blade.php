@extends('layouts.app')
@section('page_title', 'Kelola Parameter Nilai')
@section('content')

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

    {{-- Alert Notification --}}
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
            :value="$totalParameter"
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
            :value="$parameterPerSubKriteria->count()"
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
            :value="number_format(($minNilai + $maxNilai) / 2, 1)"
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
            :value="$maxNilai"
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
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <h2 class="text-xl font-semibold text-gray-800">Daftar Parameter Nilai</h2>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    {{-- Filter Sub Kriteria --}}
                    <form method="GET" action="{{ route('admin.parameter') }}" class="flex-1 sm:flex-initial">
                        <select 
                            name="sub_kriteria_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                            onchange="this.form.submit()"
                        >
                            <option value="">Semua Sub Kriteria</option>
                            @foreach($subKriteriaList as $sub)
                                <option value="{{ $sub->id }}" {{ request('sub_kriteria_id') == $sub->id ? 'selected' : '' }}>
                                    {{ $sub->kode_sub_kriteria }} - {{ $sub->nama_sub_kriteria }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    {{-- Search Form --}}
                    <form method="GET" action="{{ route('admin.parameter') }}" class="flex-1 sm:flex-initial">
                        <input type="hidden" name="sub_kriteria_id" value="{{ request('sub_kriteria_id') }}">
                        <input type="hidden" name="per_page" value="{{ request('per_page', 15) }}">
                        <div class="relative">
                            <input 
                                type="text" 
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari parameter..." 
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                            />
                            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.35-4.35"></path>
                            </svg>
                        </div>
                    </form>

                    {{-- Per Page Selector --}}
                    <form method="GET" action="{{ route('admin.parameter') }}" class="flex-initial">
                        <input type="hidden" name="sub_kriteria_id" value="{{ request('sub_kriteria_id') }}">
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        <select 
                            name="per_page"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                            onchange="this.form.submit()"
                        >
                            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 / halaman</option>
                            <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15 / halaman</option>
                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 / halaman</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 / halaman</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 / halaman</option>
                        </select>
                    </form>
                </div>
            </div>

            {{-- Showing entries info --}}
            @if($parameterNilai->total() > 0)
            <div class="mt-4 text-sm text-gray-600">
                Menampilkan <span class="font-semibold">{{ $parameterNilai->firstItem() }}</span> 
                sampai <span class="font-semibold">{{ $parameterNilai->lastItem() }}</span> 
                dari <span class="font-semibold">{{ $parameterNilai->total() }}</span> data
            </div>
            @endif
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
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-800">
                            {{ $parameterNilai->firstItem() + $index }}
                        </td>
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
                                <p class="text-gray-500 text-lg font-medium">
                                    @if(request('search'))
                                        Tidak ada hasil untuk "{{ request('search') }}"
                                    @else
                                        Belum ada parameter nilai
                                    @endif
                                </p>
                                <p class="text-gray-400 text-sm mt-1">
                                    @if(request('search'))
                                        Coba gunakan kata kunci lain
                                    @else
                                        Klik tombol "Tambah Parameter" untuk memulai
                                    @endif
                                </p>
                                @if(request('search') || request('sub_kriteria_id'))
                                <a href="{{ route('admin.parameter') }}" class="mt-4 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                                    Reset Filter
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($parameterNilai->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                {{-- Pagination Info --}}
                <div class="text-sm text-gray-600">
                    Halaman <span class="font-semibold">{{ $parameterNilai->currentPage() }}</span> 
                    dari <span class="font-semibold">{{ $parameterNilai->lastPage() }}</span>
                </div>

                {{-- Pagination Links --}}
                <div class="flex items-center gap-2">
                    {{-- Previous Button --}}
                    @if ($parameterNilai->onFirstPage())
                        <span class="px-3 py-2 text-sm text-gray-400 bg-white border border-gray-300 rounded-lg cursor-not-allowed">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </span>
                    @else
                        <a href="{{ $parameterNilai->previousPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </a>
                    @endif

                    {{-- Page Numbers --}}
                    <div class="hidden sm:flex items-center gap-1">
                        @foreach ($parameterNilai->getUrlRange(1, $parameterNilai->lastPage()) as $page => $url)
                            @if ($page == $parameterNilai->currentPage())
                                <span class="px-4 py-2 text-sm font-semibold text-white bg-gradient-to-r from-pln-darkblue to-pln-lightblue rounded-lg">
                                    {{ $page }}
                                </span>
                            @elseif ($page == 1 || $page == $parameterNilai->lastPage() || abs($page - $parameterNilai->currentPage()) <= 2)
                                <a href="{{ $url }}" class="px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                    {{ $page }}
                                </a>
                            @elseif (abs($page - $parameterNilai->currentPage()) == 3)
                                <span class="px-2 text-gray-500">...</span>
                            @endif
                        @endforeach
                    </div>

                    {{-- Mobile: Current Page Indicator --}}
                    <div class="sm:hidden">
                        <span class="px-4 py-2 text-sm font-semibold text-white bg-gradient-to-r from-pln-darkblue to-pln-lightblue rounded-lg">
                            {{ $parameterNilai->currentPage() }} / {{ $parameterNilai->lastPage() }}
                        </span>
                    </div>

                    {{-- Next Button --}}
                    @if ($parameterNilai->hasMorePages())
                        <a href="{{ $parameterNilai->nextPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </a>
                    @else
                        <span class="px-3 py-2 text-sm text-gray-400 bg-white border border-gray-300 rounded-lg cursor-not-allowed">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @endif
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

        alertState: {
            show: false,
            type: 'success',
            title: '',
            message: ''
        },

        init() {
            // Check for success message from session
            @if(session('success'))
                this.showAlert('success', 'Berhasil!', '{{ session("success") }}');
            @endif

            @if(session('error'))
                this.showAlert('danger', 'Gagal!', '{{ session("error") }}');
            @endif
        },

        showAlert(type, title, message) {
            this.alertState = {
                show: true,
                type: type,
                title: title,
                message: message
            };
            
            const duration = type === 'success' ? 5000 : 8000;
            setTimeout(() => {
                if (this.alertState.show) {
                    this.alertState.show = false;
                }
            }, duration);
        },

        closeAlert() {
            this.alertState.show = false;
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

        async updateParameter() {
            // Validasi form
            if (!this.editData.sub_kriteria_id || !this.editData.deskripsi || !this.editData.nilai_mentah || !this.editData.urutan) {
                this.showAlert('danger', 'Validasi Gagal!', 'Semua field harus diisi!');
                return;
            }

            // Validasi nilai mentah
            if (this.editData.nilai_mentah < 0 || this.editData.nilai_mentah > 5) {
                this.showAlert('danger', 'Validasi Gagal!', 'Nilai mentah harus antara 0 dan 5');
                return;
            }

            try {
                const response = await fetch(`/parameter/${this.editData.id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        sub_kriteria_id: this.editData.sub_kriteria_id,
                        deskripsi: this.editData.deskripsi,
                        nilai_mentah: parseFloat(this.editData.nilai_mentah),
                        urutan: parseInt(this.editData.urutan)
                    })
                });

                const data = await response.json();

                if (data.success) {
                    this.showAlert('success', 'Berhasil!', 'Data parameter berhasil diupdate!');
                    this.closeEditModal();
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    if (data.errors) {
                        let errorMsg = 'Validasi gagal:\n';
                        Object.values(data.errors).forEach(error => {
                            errorMsg += '- ' + error[0] + '\n';
                        });
                        this.showAlert('danger', 'Validasi Gagal!', errorMsg);
                    } else {
                        this.showAlert('danger', 'Gagal!', data.message || 'Gagal mengupdate data');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                this.showAlert('danger', 'Error!', 'Terjadi kesalahan saat mengupdate data');
            }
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

        async confirmDelete() {
            if (!this.deleteId) return;

            try {
                const response = await fetch(`/parameter/${this.deleteId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showAlert('success', 'Berhasil!', 'Data parameter berhasil dihapus!');
                    this.closeDeleteModal();
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    this.showAlert('danger', 'Gagal!', data.message || 'Gagal menghapus data');
                }
            } catch (error) {
                console.error('Error:', error);
                this.showAlert('danger', 'Error!', 'Terjadi kesalahan saat menghapus data');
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
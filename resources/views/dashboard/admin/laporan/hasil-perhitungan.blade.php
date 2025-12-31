@extends('layouts.app')
@section('page_title', 'Laporan Hasil Perhitungan')
@section('content')

@php
    // Data dari controller
    $hasilPerhitungan = $hasilList ?? collect();
    $periodeAktif = $periodeAktif ?? null;
    $stats = $stats ?? [];
    
    $totalLayak = $stats['layak'] ?? 0;
    $totalTidakLayak = $stats['tidak_layak'] ?? 0;
    $skorRataRata = $stats['rata_rata_skor'] ?? 0;
@endphp

<div class="space-y-6" x-data="laporanManager()">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Laporan Hasil Perhitungan</h1>
            <p class="text-gray-500 mt-2">Hasil perhitungan SMART Method untuk seleksi calon penerima</p>
            
            @if($periodeAktif)
            <div class="mt-2 flex items-center gap-2 text-sm">
                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded">Periode: {{ $periodeAktif->nama_periode }}</span>
                <span class="text-gray-500">
                    {{ \Carbon\Carbon::parse($periodeAktif->tanggal_mulai)->format('d M Y') }} - 
                    {{ \Carbon\Carbon::parse($periodeAktif->tanggal_selesai)->format('d M Y') }}
                </span>
            </div>
            @endif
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

    {{-- Notification Alert --}}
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

    {{-- Warning jika tidak ada periode aktif --}}
    @if(!$periodeAktif)
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    Tidak ada periode aktif. Silakan buat periode baru terlebih dahulu.
                    <a href="{{ route('periode.create') }}" class="font-medium underline text-yellow-700 hover:text-yellow-600">
                        Buat periode baru
                    </a>
                </p>
            </div>
        </div>
    </div>
    @endif

    {{-- Stats Cards --}}
    @if($periodeAktif)
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-stats-card 
            title="Total Calon" 
            :value="$stats['total_kandidat'] ?? 0"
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
    @endif

    {{-- Periode Selection --}}
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <select id="periodeSelect" class="block appearance-none w-full bg-white border border-gray-300 text-gray-700 py-2 px-4 pr-8 rounded-lg leading-tight focus:outline-none focus:bg-white focus:border-blue-500">
                        <option value="">Pilih Periode</option>
                        @foreach($periodeList as $periode)
                            <option value="{{ $periode->id }}" {{ $periodeAktif && $periodeAktif->id == $periode->id ? 'selected' : '' }}>
                                {{ $periode->nama_periode }} - {{ $periode->tahun }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                        </svg>
                    </div>
                </div>
                
                @if($periodeAktif)
                    <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                        Periode Aktif: {{ $periodeAktif->nama_periode }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Daftar Hasil Perhitungan</h2>
                @if($periodeAktif)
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
                @endif
            </div>
        </div>

        @if(!$periodeAktif)
        <div class="p-12 text-center">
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
                <p class="text-gray-500 text-lg font-medium">Tidak ada periode aktif</p>
                <p class="text-gray-400 text-sm mt-1">Silakan buat periode baru untuk melihat hasil perhitungan</p>
                <a href="{{ route('periode.create') }}" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Buat Periode Baru
                </a>
            </div>
        </div>
        @elseif($hasilPerhitungan->isEmpty())
        <div class="p-12 text-center">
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
                <p class="text-gray-400 text-sm mt-1">Proses perhitungan SMART belum dilakukan untuk periode ini</p>
            </div>
        </div>
        @else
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
                    @forelse($hasilPerhitungan as $item)
                    <tr class="hover:bg-gray-50 transition-colors" 
                        x-show="searchFilter('{{ $item->calonPenerima->nama ?? '' }}', '{{ $item->calonPenerima->nik ?? '' }}', '{{ $item->status_rekomendasi ?? '' }}')"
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
                                <div class="text-sm font-medium text-gray-900">{{ $item->calonPenerima->nama_kepala_keluarga ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-500">{{ $item->calonPenerima->alamat ?? '' }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800 font-mono">{{ $item->calonPenerima->no_kk ?? 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                {{-- <div class="flex-1 bg-gray-200 rounded-full h-2 max-w-[120px]">
                                    <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue h-2 rounded-full" 
                                         style="width: {{ ($item->skor_akhir_smart ?? 0) * 100 }}%"></div>
                                </div> --}}
                                <span class="font-bold text-gray-800">{{ number_format($item->skor_akhir_smart ?? 0, 3) }}</span>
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
                                    @click="openDetailModal({{ json_encode([
                                        'id' => $item->id,
                                        'calonPenerima' => [
                                            'nama_kepala_keluarga' => $item->calonPenerima->nama_kepala_keluarga ?? '',
                                            'no_kk' => $item->calonPenerima->no_kk ?? '',
                                            'alamat' => $item->calonPenerima->alamat ?? ''
                                        ],
                                        'skor_akhir_smart' => $item->skor_akhir_smart,
                                        'peringkat' => $item->peringkat,
                                        'status_rekomendasi' => $item->status_rekomendasi,
                                        'detail_skor' => json_decode($item->detail_skor, true) ?? [],
                                        'catatan' => $item->catatan ?? '',
                                        'created_at' => $item->created_at
                                    ]) }})"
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
            
            {{-- Pagination --}}
            @if($hasilPerhitungan instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $hasilPerhitungan->links() }}
            </div>
            @endif
        </div>
        @endif
    </div>

    {{-- Detail Modal --}}
    @include('partials.surveyor.detail-modal-hasil-perhitungan')
</div>

<script>
// Update script Alpine.js di bagian bawah view
function laporanManager() {
    return {
        searchQuery: '',
        statusFilter: '',
        showDetailModal: false,
        detailData: {},
        isExporting: false,
        alertState: {
            show: false,
            type: 'success',
            title: '',
            message: ''
        },

        searchFilter(nama, nik, status) {
            if (this.searchQuery === '' && this.statusFilter === '') return true;
            
            const query = this.searchQuery.toLowerCase();
            const statusMatch = this.statusFilter === '' || status === this.statusFilter;
            const searchMatch = nama.toLowerCase().includes(query) || nik.includes(query);
            
            return statusMatch && searchMatch;
        },

        formatCriterionName(criterion) {
            const names = {
                'penghasilan': 'Penghasilan',
                'tanggungan': 'Tanggungan',
                'kondisi_rumah': 'Kondisi Rumah',
                'kepemilikan_aset': 'Kepemilikan Aset',
                'jarak_lokasi': 'Jarak Lokasi'
            };
            return names[criterion] || criterion.replace(/_/g, ' ');
        },

        openDetailModal(item) {
            // Pastikan struktur data sesuai dengan controller
            this.detailData = {
                kandidat: item.calonPenerima || {},
                hasil: {
                    skor_akhir_smart: item.skor_akhir_smart,
                    peringkat: item.peringkat,
                    status_rekomendasi: item.status_rekomendasi,
                    created_at: item.created_at,
                    catatan: item.catatan
                },
                periode: item.periode || { nama_periode: "{{ $periodeAktif->nama_periode ?? '' }}" },
                detail_skor: {},
                detail_by_kriteria: {}
            };
            
            // Proses detail_skor jika ada
            if (item.detail_skor) {
                try {
                    const detailSkor = typeof item.detail_skor === 'string' 
                        ? JSON.parse(item.detail_skor) 
                        : item.detail_skor;
                    
                    // Group by kriteria utama seperti di controller
                    const detailByKriteria = {};
                    for (const [kode, detail] of Object.entries(detailSkor)) {
                        const kriteriaUtama = detail.kriteria_utama;
                        
                        if (!detailByKriteria[kriteriaUtama]) {
                            detailByKriteria[kriteriaUtama] = {
                                nama_kriteria: kriteriaUtama,
                                sub_kriterias: [],
                                total_utility: 0
                            };
                        }
                        
                        detailByKriteria[kriteriaUtama].sub_kriterias.push(detail);
                        detailByKriteria[kriteriaUtama].total_utility += parseFloat(detail.utility || 0);
                    }
                    
                    this.detailData.detail_skor = detailSkor;
                    this.detailData.detail_by_kriteria = detailByKriteria;
                } catch (e) {
                    console.error('Error parsing detail_skor:', e);
                    this.detailData.detail_skor = {};
                    this.detailData.detail_by_kriteria = {};
                }
            }
            
            this.showDetailModal = true;
            document.body.style.overflow = 'hidden';
        },

        closeDetailModal() {
            this.showDetailModal = false;
            document.body.style.overflow = 'auto';
        },

       async exportPDF() {
            if (this.isExporting) return;
            
            this.isExporting = true;
            
            try {
                // Show loading
                this.showNotification('info', 'Tunggu Sebentar', 'Memproses export PDF...');
                
                // Fetch untuk cek data terlebih dahulu
                const checkResponse = await fetch('{{ route("hasil.perhitungan.check.data") }}');
                const checkData = await checkResponse.json();
                
                if (!checkData.has_data) {
                    this.showNotification('warning', 'Tidak Ada Data', checkData.message);
                    this.isExporting = false;
                    return;
                }
                
                // Redirect to export PDF route
                window.location.href = '{{ route("hasil.perhitungan.export.pdf") }}';
                
                // Reset after delay
                setTimeout(() => {
                    this.isExporting = false;
                    this.showNotification('success', 'Berhasil', 'Export PDF berhasil!');
                }, 2000);
                
            } catch (error) {
                console.error('Error exporting PDF:', error);
                this.showNotification('error', 'Gagal', 'Gagal export PDF: ' + error.message);
                this.isExporting = false;
            }
        },

        /**
         * Export ke Excel
         */
        async exportExcel() {
            if (this.isExporting) return;
            
            this.isExporting = true;
            
            try {
                // Show loading
                this.showNotification('info', 'Tunggu Sebentar', 'Memproses export Excel...');
                
                // Fetch untuk cek data terlebih dahulu
                const checkResponse = await fetch('{{ route("hasil.perhitungan.check.data") }}');
                const checkData = await checkResponse.json();
                
                if (!checkData.has_data) {
                    this.showNotification('warning', 'Tidak Ada Data', checkData.message);
                    this.isExporting = false;
                    return;
                }
                
                // Redirect to export Excel route
                window.location.href = '{{ route("hasil.perhitungan.export.excel") }}';
                
                // Reset after delay
                setTimeout(() => {
                    this.isExporting = false;
                    this.showNotification('success', 'Berhasil', 'Export Excel berhasil!');
                }, 2000);
                
            } catch (error) {
                console.error('Error exporting Excel:', error);
                this.showNotification('error', 'Gagal', 'Gagal export Excel: ' + error.message);
                this.isExporting = false;
            }
        },

        showNotification(type, title, message) {
            this.alertState = {
                show: true,
                type: type,
                title: title,
                message: message
            };
            
            // Auto hide setelah 5 detik untuk success, 8 detik untuk error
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
    }
}

document.getElementById('periodeSelect').addEventListener('change', function () {
    if (this.value) {
        window.location.href = `?periode_id=${this.value}`;
    }
});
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
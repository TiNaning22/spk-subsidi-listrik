@extends('layouts.app')
@section('page_title', 'Tambah Sub Kriteria')
@section('content')

<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Tambah Sub Kriteria</h1>
            <p class="text-gray-500 mt-2">Tambahkan parameter dari kriteria penilaian utama</p>
        </div>
        <a href="{{ route('admin.sub-kriteria') }}" class="flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
            Kembali
        </a>
    </div>

    {{-- Alert Section --}}
    <div x-data="{ showAlert: true }">
        <x-alert 
            type="info" 
            title="Panduan Pengisian" 
            dismissible="true"
            x-show="showAlert">
            Sub kriteria adalah parameter/indikator dari kriteria utama. Kode sub kriteria harus unik, dan bobot lokal harus bernilai antara 0 dan 1. Pastikan untuk memilih kriteria utama terlebih dahulu.
        </x-alert>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg shadow-md p-8">
        <form method="POST" action="{{ route('admin.sub-kriteria.store') }}" class="space-y-6">
            @csrf

            {{-- Kriteria Utama Selection --}}
            <div>
                <label for="kriteria_utama_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    Kriteria Utama <span class="text-red-500">*</span>
                </label>
                <select 
                    id="kriteria_utama_id" 
                    name="kriteria_utama_id" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                    required
                    x-data="{ selectedKriteria: null }"
                    @change="selectedKriteria = $el.value"
                >
                    <option value="">-- Pilih Kriteria Utama --</option>
                    @foreach($kriteriaUtamaList as $kriteria)
                        <option value="{{ $kriteria->id }}">
                            {{ $kriteria->kode_kriteria }} - {{ $kriteria->nama_kriteria }} 
                            (Bobot Global: {{ $kriteria->bobot_global }})
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Pilih kriteria utama yang akan dijadikan induk sub kriteria ini</p>
            </div>

            {{-- Form Row 1: Kode Parameter dan Nama Parameter --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Kode Sub Kriteria --}}
                <div>
                    <label for="kode_sub_kriteria" class="block text-sm font-semibold text-gray-700 mb-2">
                        Kode Sub Kriteria <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="kode_sub_kriteria" 
                        name="kode_sub_kriteria" 
                        placeholder="Contoh: SK001, SK002" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                        required
                    />
                    <p class="text-xs text-gray-500 mt-1">Kode unik untuk identifikasi sub kriteria</p>
                </div>

                {{-- Nama Sub Kriteria --}}
                <div>
                    <label for="nama_sub_kriteria" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Sub Kriteria <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nama_sub_kriteria" 
                        name="nama_sub_kriteria" 
                        placeholder="Contoh: Penghasilan Sangat Rendah, Tanggungan Besar" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                        required
                    />
                    <p class="text-xs text-gray-500 mt-1">Nama deskriptif sub kriteria/parameter</p>
                </div>

                <div>
                    <label for="tipe" class="block text-sm font-semibold text-gray-700 mb-2">
                        Tipe Kriteria <span class="text-red-500">*</span>
                    </label>
                    <select 
                        id="tipe" 
                        name="tipe" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('tipe') border-red-300 @enderror"
                        required
                    >
                        <option value="">-- Pilih Tipe --</option>
                        <option value="benefit" {{ old('tipe') == 'benefit' ? 'selected' : '' }}>Benefit (Semakin Tinggi Semakin Baik)</option>
                        <option value="cost" {{ old('tipe') == 'cost' ? 'selected' : '' }}>Cost (Semakin Rendah Semakin Baik)</option>
                    </select>
                    @error('tipe')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Tentukan tipe kriteria penilaian</p>
                </div>

                {{-- Bobot Lokal --}}
                <div class="max-w-md">
                    <label for="bobot_lokal" class="block text-sm font-semibold text-gray-700 mb-2">
                        Bobot Lokal <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input 
                            type="number" 
                            id="bobot_lokal" 
                            name="bobot_lokal" 
                            placeholder="0.25" 
                            step="0.01"
                            min="0"
                            max="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                            required
                        />
                        <span class="absolute right-4 top-2.5 text-gray-500 text-sm">%</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Nilai antara 0 dan 1 (0.25 = 25%)</p>
                </div>
            </div>

            {{-- Status Active --}}
            <div>
                <label class="flex items-center gap-3">
                    <input 
                        type="checkbox" 
                        name="is_active" 
                        value="1"
                        checked
                        class="w-4 h-4 text-pln-lightblue rounded focus:ring-2 focus:ring-pln-lightblue cursor-pointer"
                    />
                    <span class="text-sm font-medium text-gray-700">Sub Kriteria Aktif</span>
                </label>
                <p class="text-xs text-gray-500 mt-1 ml-7">Centang jika sub kriteria ini akan digunakan dalam penilaian</p>
            </div>

            {{-- Divider --}}
            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi & Contoh</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Info Box --}}
                    <div class="bg-pln-softblue rounded-lg p-4">
                        <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                            Catatan Penting
                        </h4>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li class="flex items-start gap-2">
                                <span class="text-pln-lightblue font-bold">•</span>
                                <span>Sub kriteria adalah parameter/indikator dari kriteria utama</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-pln-lightblue font-bold">•</span>
                                <span>Total bobot lokal dalam satu kriteria harus = 1.0</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-pln-lightblue font-bold">•</span>
                                <span>Kode sub kriteria harus unik di seluruh sistem</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Example Box --}}
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2L15.09 8.26H22L17.55 12.79L18.91 19.04L12 14.71L5.09 19.04L6.45 12.79L2 8.26H8.91L12 2Z"></path>
                            </svg>
                            Contoh Pengisian
                        </h4>
                        <div class="space-y-2 text-xs text-gray-700">
                            <p><span class="font-semibold">Kriteria:</span> K001 - Penghasilan</p>
                            <p><span class="font-semibold">Sub 1:</span> SK001 - Penghasilan Sangat Rendah (0.4)</p>
                            <p><span class="font-semibold">Sub 2:</span> SK002 - Penghasilan Rendah (0.3)</p>
                            <p><span class="font-semibold">Sub 3:</span> SK003 - Penghasilan Cukup (0.3)</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="flex gap-4 pt-6 border-t">
                <button 
                    type="submit" 
                    class="flex items-center gap-2 px-6 py-3 bg-pln-lightblue text-white rounded-lg font-semibold hover:bg-pln-darkblue hover:bg-pln-darkblue  hover:shadow-lg transition-all duration-200"
                >
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Simpan Sub Kriteria
                </button>
                <a 
                    href="{{ url('/sub-kriteria') }}" 
                    class="flex items-center gap-2 px-6 py-3 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 transition-all duration-200"
                >
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

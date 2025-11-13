@extends('layouts.app')
@section('page_title', 'Tambah Sub Kriteria')
@section('content')

<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Tambah Sub Kriteria</h1>
            <p class="text-gray-500 mt-2">Tambahkan parameter detail untuk kriteria penilaian</p>
        </div>
        <a href="{{ url('/admin/sub-kriteria') }}" class="flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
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
            Sub kriteria adalah detail dari kriteria utama. Kode parameter harus unik, dan bobot lokal harus bernilai antara 0 dan 1. Pastikan untuk memilih kriteria utama terlebih dahulu.
        </x-alert>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg shadow-md p-8">
        <form method="POST" action="{{ url('/admin/sub-kriteria/store') }}" class="space-y-6">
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
                    <option value="1">K001 - Penghasilan Keluarga</option>
                    <option value="2">K002 - Tanggungan Keluarga</option>
                    <option value="3">K003 - Kondisi Rumah</option>
                    <option value="4">K004 - Status Pekerjaan</option>
                    <option value="5">K005 - Kepemilikan Aset</option>
                </select>
                <p class="text-xs text-gray-500 mt-1">Pilih kriteria utama yang akan dijadikan induk sub kriteria ini</p>
            </div>

            {{-- Form Row 1: Kode Parameter dan Nama Parameter --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Kode Parameter --}}
                <div>
                    <label for="kode_parameter" class="block text-sm font-semibold text-gray-700 mb-2">
                        Kode Parameter <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="kode_parameter" 
                        name="kode_parameter" 
                        placeholder="Contoh: P001, P002" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                        required
                    />
                    <p class="text-xs text-gray-500 mt-1">Kode unik untuk identifikasi parameter</p>
                </div>

                {{-- Nama Parameter --}}
                <div>
                    <label for="nama_parameter" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Parameter <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nama_parameter" 
                        name="nama_parameter" 
                        placeholder="Contoh: Penghasilan < 1 Juta, Tanggungan 4-5 Orang" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                        required
                    />
                    <p class="text-xs text-gray-500 mt-1">Nama deskriptif parameter detail</p>
                </div>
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
                    <span class="text-sm font-medium text-gray-700">Parameter Aktif</span>
                </label>
                <p class="text-xs text-gray-500 mt-1 ml-7">Centang jika parameter ini akan digunakan dalam penilaian</p>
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
                                <span>Sub kriteria detail dari kriteria utama</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-pln-lightblue font-bold">•</span>
                                <span>Total bobot lokal dalam satu kriteria harus = 1.0</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-pln-lightblue font-bold">•</span>
                                <span>Kode parameter harus unik di seluruh sistem</span>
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
                            <p><span class="font-semibold">Sub 1:</span> P001 - Penghasilan &lt; 1 Juta (0.4)</p>
                            <p><span class="font-semibold">Sub 2:</span> P002 - Penghasilan 1-2 Juta (0.3)</p>
                            <p><span class="font-semibold">Sub 3:</span> P003 - Penghasilan &gt; 2 Juta (0.3)</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="flex gap-4 pt-6 border-t">
                <button 
                    type="submit" 
                    class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-200"
                >
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Simpan Parameter
                </button>
                <a 
                    href="{{ url('/admin/sub-kriteria') }}" 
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

@extends('layouts.app')
@section('page_title', 'Tambah Kriteria Utama')
@section('content')

<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Tambah Kriteria Utama</h1>
            <p class="text-gray-500 mt-2">Tambahkan kriteria penilaian baru untuk sistem</p>
        </div>
        <a href="{{ route('admin.kriteria') }}" class="flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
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
            @close="showAlert = false"
            x-show="showAlert">
            Pastikan kode kriteria unik dan nama kriteria deskriptif. Bobot global harus bernilai antara 0 dan 1 (contoh: 0.35 untuk 35%).
        </x-alert>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
    <div x-data="{ showValidation: true }">
        <x-alert 
            type="danger" 
            title="Terdapat Kesalahan Input!" 
            dismissible="true"
            @close="showValidation = false"
            x-show="showValidation">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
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

    {{-- Form Card --}}
    <div class="bg-white rounded-lg shadow-md p-8">
        <form method="POST" action="{{ route('admin.kriteria.store') }}" class="space-y-6">
            @csrf
            
            {{-- Form Row 1: Kode Kriteria dan Nama Kriteria --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Kode Kriteria --}}
                <div>
                    <label for="kode_kriteria" class="block text-sm font-semibold text-gray-700 mb-2">
                        Kode Kriteria <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="kode_kriteria" 
                        name="kode_kriteria" 
                        value="{{ old('kode_kriteria') }}"
                        placeholder="Contoh: K001, K002" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('kode_kriteria') border-red-300 @enderror"
                        required
                    />
                    @error('kode_kriteria')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Kode unik untuk identifikasi kriteria</p>
                </div>

                {{-- Nama Kriteria --}}
                <div>
                    <label for="nama_kriteria" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Kriteria <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nama_kriteria" 
                        name="nama_kriteria" 
                        value="{{ old('nama_kriteria') }}"
                        placeholder="Contoh: Penghasilan, Tanggungan Keluarga" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('nama_kriteria') border-red-300 @enderror"
                        required
                    />
                    @error('nama_kriteria')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Nama deskriptif kriteria penilaian</p>
                </div>
            </div>

            {{-- Form Row 2: Bobot Global dan Tipe --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Bobot Global --}}
                <div>
                    <label for="bobot_global" class="block text-sm font-semibold text-gray-700 mb-2">
                        Bobot Global <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input 
                            type="number" 
                            id="bobot_global" 
                            name="bobot_global" 
                            value="{{ old('bobot_global') }}"
                            placeholder="0.35" 
                            step="0.01"
                            min="0"
                            max="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('bobot_global') border-red-300 @enderror"
                            required
                        />
                    </div>
                    @error('bobot_global')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Nilai antara 0 dan 1 (0.35 = 35%)</p>
                </div>

                {{-- Tipe --}}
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
            </div>

            {{-- Status Active --}}
            <div>
                <label class="flex items-center gap-3">
                    <input 
                        type="checkbox" 
                        name="is_active" 
                        value="1"
                        {{ old('is_active', true) ? 'checked' : '' }}
                        class="w-4 h-4 text-pln-lightblue rounded focus:ring-2 focus:ring-pln-lightblue cursor-pointer"
                    />
                    <span class="text-sm font-medium text-gray-700">Kriteria Aktif</span>
                </label>
                @error('is_active')
                    <p class="text-red-500 text-xs mt-1 ml-7">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1 ml-7">Centang jika kriteria ini akan digunakan dalam penilaian</p>
            </div>

            {{-- Divider --}}
            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Tambahan</h3>
                <div class="bg-pln-softblue rounded-lg p-4">
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-pln-lightblue mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Kriteria ini akan tersedia untuk digunakan dalam penilaian kandidat</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-pln-lightblue mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Setelah disimpan, Anda dapat menambahkan sub-kriteria untuk menyempurnakan penilaian</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-pln-lightblue mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Total bobot global semua kriteria harus sama dengan 1.0 (100%)</span>
                        </li>
                    </ul>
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
                    Simpan Kriteria
                </button>
                <a 
                    href="{{ route('admin.kriteria') }}" 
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
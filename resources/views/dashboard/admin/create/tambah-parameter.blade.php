@extends('layouts.app')
@section('page_title', 'Tambah Parameter Nilai')
@section('content')

<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Tambah Parameter Nilai</h1>
            <p class="text-gray-500 mt-2">Tambahkan nilai/deskripsi untuk sub kriteria</p>
        </div>
        <a href="{{ route('admin.parameter') }}" class="flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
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
            Parameter nilai adalah nilai/deskripsi detail dari sub kriteria. Setiap parameter nilai memiliki deskripsi dan nilai mentah yang digunakan dalam perhitungan. Urutan menentukan prioritas pada sub kriteria yang sama.
        </x-alert>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg shadow-md p-8">
        <form method="POST" action="{{ route('admin.parameter.store') }}" class="space-y-6">
            @csrf

            {{-- Sub Kriteria Selection --}}
            <div>
                <label for="sub_kriteria_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    Sub Kriteria <span class="text-red-500">*</span>
                </label>
                <select 
                    id="sub_kriteria_id" 
                    name="sub_kriteria_id" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                    required
                >
                    <option value="">-- Pilih Sub Kriteria --</option>
                    @foreach($subKriteriaList->groupBy('kriteriaUtama.kode_kriteria') as $kriteriaKode => $subKriteriaGroup)
                        @php
                            $kriteria = $subKriteriaGroup->first()->kriteriaUtama;
                        @endphp
                        <optgroup label="{{ $kriteria->kode_kriteria }} - {{ $kriteria->nama_kriteria }}">
                            @foreach($subKriteriaGroup as $subKriteria)
                                <option value="{{ $subKriteria->id }}">
                                    {{ $subKriteria->kode_sub_kriteria }} - {{ $subKriteria->nama_sub_kriteria }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                @error('sub_kriteria_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Pilih sub kriteria yang akan diberikan nilai/parameter</p>
            </div>

            {{-- Form Row 1: Deskripsi --}}
            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">
                    Deskripsi <span class="text-red-500">*</span>
                </label>
                <textarea 
                    id="deskripsi" 
                    name="deskripsi" 
                    rows="3"
                    placeholder="Contoh: Penghasilan kurang dari 1 juta rupiah per bulan" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                    required
                ></textarea>
                @error('deskripsi')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Deskripsi detail dari parameter nilai ini</p>
            </div>

            {{-- Form Row 2: Nilai Mentah dan Urutan --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nilai Mentah --}}
                <div>
                    <label for="nilai_mentah" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nilai Mentah <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="nilai_mentah" 
                        name="nilai_mentah" 
                        placeholder="1-5" 
                        min="0"
                        max="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                        required
                    />
                    @error('nilai_mentah')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Nilai numerik untuk perhitungan (0-5)</p>
                </div>

                {{-- Urutan --}}
                <div>
                    <label for="urutan" class="block text-sm font-semibold text-gray-700 mb-2">
                        Urutan <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="urutan" 
                        name="urutan" 
                        placeholder="0" 
                        min="0"
                        value="0"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                        required
                    />
                    @error('urutan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Urutan prioritas (5 = prioritas tertinggi)</p>
                </div>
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
                                <span>Parameter nilai adalah nilai detail dari sub kriteria</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-pln-lightblue font-bold">•</span>
                                <span>Nilai mentah digunakan dalam perhitungan scoring</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-pln-lightblue font-bold">•</span>
                                <span>Urutan dapat digunakan untuk prioritas atau ranking</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-pln-lightblue font-bold">•</span>
                                <span>Satu sub kriteria dapat memiliki beberapa parameter nilai</span>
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
                            <p><span class="font-semibold">Sub Kriteria:</span> SK001</p>
                            <p><span class="font-semibold">Param 1:</span> &lt; 1 Juta (nilai: 90, urutan: 0)</p>
                            <p><span class="font-semibold">Param 2:</span> 1-2 Juta (nilai: 60, urutan: 1)</p>
                            <p><span class="font-semibold">Param 3:</span> &gt; 2 Juta (nilai: 30, urutan: 2)</p>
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
                    Simpan Parameter Nilai
                </button>
                <a 
                    href="{{ url('/admin/parameter-nilai') }}" 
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

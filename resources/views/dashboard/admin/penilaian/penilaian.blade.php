@extends('layouts.app')
@section('page_title', 'Formulir Penilaian - Step by Step')
@section('content')

<div class="space-y-6" x-data="penilaianManager()">
    {{-- Header dengan Info Kandidat --}}
    <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue rounded-lg shadow-md p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-90 mb-1">Menilai Kandidat</p>
                <h1 class="text-3xl font-bold">Udin</h1>
                <div class="flex items-center gap-4 mt-3">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span class="font-medium">ID PLN: 512345678</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <span>Depok, Yogyakarta</span>
                    </div>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm opacity-90">Status Penilaian</p>
                <span class="inline-block mt-2 px-4 py-2 bg-white/20 backdrop-blur-sm rounded-lg font-semibold">
                    Belum Dinilai
                </span>
            </div>
        </div>
    </div>

    {{-- Alert Info --}}
    <div x-data="{ show: true }">
        <x-alert 
            type="info" 
            title="Panduan Penilaian Step by Step" 
            dismissible="true"
            @close="show = false"
            x-show="show">
            Silakan lengkapi penilaian langkah demi langkah. Setiap langkah berisi parameter terkait yang perlu diisi sebelum melanjutkan.
        </x-alert>
    </div>

    {{-- Progress Stepper --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between mb-6">
            <div class="flex-1">
                <div class="flex items-center justify-between">
                    <!-- Step 1 -->
                    <div class="flex flex-col items-center flex-1">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300"
                             :class="currentStep >= 1 ? 
                                 'bg-pln-lightblue text-white' : 
                                 'bg-gray-200 text-gray-500'">
                            <span x-show="currentStep > 1">✓</span>
                            <span x-show="currentStep <= 1">1</span>
                        </div>
                        <span class="text-xs mt-2 font-medium"
                              :class="currentStep >= 1 ? 'text-pln-darkblue' : 'text-gray-500'">
                            Kondisi Fisik
                        </span>
                    </div>
                    
                    <!-- Connector -->
                    <div class="flex-1 h-1 mx-2 bg-gray-200 relative">
                        <div class="absolute top-0 left-0 h-full bg-pln-lightblue transition-all duration-300"
                             :class="currentStep >= 2 ? 'w-full' : 'w-0'"></div>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex flex-col items-center flex-1">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300"
                             :class="currentStep >= 2 ? 
                                 'bg-pln-lightblue text-white' : 
                                 'bg-gray-200 text-gray-500'">
                            <span x-show="currentStep > 2">✓</span>
                            <span x-show="currentStep <= 2">2</span>
                        </div>
                        <span class="text-xs mt-2 font-medium"
                              :class="currentStep >= 2 ? 'text-pln-darkblue' : 'text-gray-500'">
                            Ekonomi
                        </span>
                    </div>

                    <!-- Connector -->
                    <div class="flex-1 h-1 mx-2 bg-gray-200 relative">
                        <div class="absolute top-0 left-0 h-full bg-pln-lightblue transition-all duration-300"
                             :class="currentStep >= 3 ? 'w-full' : 'w-0'"></div>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex flex-col items-center flex-1">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300"
                             :class="currentStep >= 3 ? 
                                 'bg-pln-lightblue text-white' : 
                                 'bg-gray-200 text-gray-500'">
                            <span x-show="currentStep > 3">✓</span>
                            <span x-show="currentStep <= 3">3</span>
                        </div>
                        <span class="text-xs mt-2 font-medium"
                              :class="currentStep >= 3 ? 'text-pln-darkblue' : 'text-gray-500'">
                            Konsumsi
                        </span>
                    </div>

                    <!-- Connector -->
                    <div class="flex-1 h-1 mx-2 bg-gray-200 relative">
                        <div class="absolute top-0 left-0 h-full bg-pln-lightblue transition-all duration-300"
                             :class="currentStep >= 4 ? 'w-full' : 'w-0'"></div>
                    </div>

                    <!-- Step 4 -->
                    <div class="flex flex-col items-center flex-1">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300"
                             :class="currentStep >= 4 ? 
                                 'bg-pln-lightblue text-white' : 
                                 'bg-gray-200 text-gray-500'">
                            <span>4</span>
                        </div>
                        <span class="text-xs mt-2 font-medium"
                              :class="currentStep >= 4 ? 'text-pln-darkblue' : 'text-gray-500'">
                            Review
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Progress Bar --}}
        <div class="mt-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700">Progress Pengisian</span>
                <span class="text-sm font-semibold text-pln-darkblue" x-text="progress + '%'"></span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue h-3 rounded-full transition-all duration-300" 
                     :style="'width: ' + progress + '%'"></div>
            </div>
            <p class="text-xs text-gray-500 mt-2" x-text="filledCount + ' dari ' + totalFields + ' parameter telah diisi'"></p>
        </div>
    </div>

    {{-- Step Content --}}
    <div class="bg-white rounded-lg shadow-md p-8">
        {{-- Step 1: Kondisi Fisik --}}
        <div x-show="currentStep === 1" x-transition class="space-y-8">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Kondisi Fisik Rumah</h2>
                <p class="text-gray-600">Pilih kondisi fisik rumah kandidat berdasarkan parameter berikut</p>
            </div>

            {{-- Luas Lantai --}}
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    </svg>
                    Luas Lantai Rumah
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="option in luasLantaiOptions" :key="option.value">
                        <div class="cursor-pointer"
                             @click="formData.luas_lantai = option.value">
                            <div class="border-2 rounded-xl p-6 transition-all duration-200 h-full"
                                 :class="formData.luas_lantai === option.value ? 
                                     'border-pln-lightblue bg-pln-softblue shadow-md' : 
                                     'border-gray-200 bg-white hover:border-pln-lightblue hover:bg-pln-softblue/50'">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="font-semibold text-gray-800" x-text="option.label"></h4>
                                    <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all"
                                         :class="formData.luas_lantai === option.value ? 
                                             'border-pln-lightblue bg-pln-lightblue' : 
                                             'border-gray-300'">
                                        <svg x-show="formData.luas_lantai === option.value" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600" x-text="option.description"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Kualitas Dinding --}}
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"></rect>
                    </svg>
                    Kualitas Dinding Rumah
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="option in dindingOptions" :key="option.value">
                        <div class="cursor-pointer"
                             @click="formData.kualitas_dinding = option.value">
                            <div class="border-2 rounded-xl p-6 transition-all duration-200 h-full"
                                 :class="formData.kualitas_dinding === option.value ? 
                                     'border-pln-lightblue bg-pln-softblue shadow-md' : 
                                     'border-gray-200 bg-white hover:border-pln-lightblue hover:bg-pln-softblue/50'">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="font-semibold text-gray-800" x-text="option.label"></h4>
                                    <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all"
                                         :class="formData.kualitas_dinding === option.value ? 
                                             'border-pln-lightblue bg-pln-lightblue' : 
                                             'border-gray-300'">
                                        <svg x-show="formData.kualitas_dinding === option.value" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600" x-text="option.description"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Fasilitas BAB --}}
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    </svg>
                    Fasilitas Buang Air Besar
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="option in fasilitasBABOptions" :key="option.value">
                        <div class="cursor-pointer"
                             @click="formData.fasilitas_bab = option.value">
                            <div class="border-2 rounded-xl p-6 transition-all duration-200 h-full"
                                 :class="formData.fasilitas_bab === option.value ? 
                                     'border-pln-lightblue bg-pln-softblue shadow-md' : 
                                     'border-gray-200 bg-white hover:border-pln-lightblue hover:bg-pln-softblue/50'">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="font-semibold text-gray-800" x-text="option.label"></h4>
                                    <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all"
                                         :class="formData.fasilitas_bab === option.value ? 
                                             'border-pln-lightblue bg-pln-lightblue' : 
                                             'border-gray-300'">
                                        <svg x-show="formData.fasilitas_bab === option.value" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600" x-text="option.description"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Sumber Air --}}
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                    </svg>
                    Sumber Air Bersih
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="option in sumberAirOptions" :key="option.value">
                        <div class="cursor-pointer"
                             @click="formData.sumber_air = option.value">
                            <div class="border-2 rounded-xl p-6 transition-all duration-200 h-full"
                                 :class="formData.sumber_air === option.value ? 
                                     'border-pln-lightblue bg-pln-softblue shadow-md' : 
                                     'border-gray-200 bg-white hover:border-pln-lightblue hover:bg-pln-softblue/50'">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="font-semibold text-gray-800" x-text="option.label"></h4>
                                    <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all"
                                         :class="formData.sumber_air === option.value ? 
                                             'border-pln-lightblue bg-pln-lightblue' : 
                                             'border-gray-300'">
                                        <svg x-show="formData.sumber_air === option.value" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600" x-text="option.description"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Step 2: Ekonomi --}}
        <div x-show="currentStep === 2" x-transition class="space-y-8">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Profil Ekonomi Keluarga</h2>
                <p class="text-gray-600">Pilih kondisi ekonomi dan aset produktif keluarga</p>
            </div>

            {{-- Pendapatan --}}
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23"></line>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                    Pendapatan Bulanan Keluarga
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="option in pendapatanOptions" :key="option.value">
                        <div class="cursor-pointer"
                             @click="formData.pendapatan = option.value">
                            <div class="border-2 rounded-xl p-6 transition-all duration-200 h-full"
                                 :class="formData.pendapatan === option.value ? 
                                     'border-pln-lightblue bg-pln-softblue shadow-md' : 
                                     'border-gray-200 bg-white hover:border-pln-lightblue hover:bg-pln-softblue/50'">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="font-semibold text-gray-800" x-text="option.label"></h4>
                                    <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all"
                                         :class="formData.pendapatan === option.value ? 
                                             'border-pln-lightblue bg-pln-lightblue' : 
                                             'border-gray-300'">
                                        <svg x-show="formData.pendapatan === option.value" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600" x-text="option.description"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Pekerjaan --}}
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                    </svg>
                    Jenis Pekerjaan Utama
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="option in pekerjaanOptions" :key="option.value">
                        <div class="cursor-pointer"
                             @click="formData.pekerjaan = option.value">
                            <div class="border-2 rounded-xl p-6 transition-all duration-200 h-full"
                                 :class="formData.pekerjaan === option.value ? 
                                     'border-pln-lightblue bg-pln-softblue shadow-md' : 
                                     'border-gray-200 bg-white hover:border-pln-lightblue hover:bg-pln-softblue/50'">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="font-semibold text-gray-800" x-text="option.label"></h4>
                                    <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all"
                                         :class="formData.pekerjaan === option.value ? 
                                             'border-pln-lightblue bg-pln-lightblue' : 
                                             'border-gray-300'">
                                        <svg x-show="formData.pekerjaan === option.value" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600" x-text="option.description"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Aset Produktif --}}
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                    </svg>
                    Kepemilikan Aset Produktif
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="option in asetProduktifOptions" :key="option.value">
                        <div class="cursor-pointer"
                             @click="formData.aset_produktif = option.value">
                            <div class="border-2 rounded-xl p-6 transition-all duration-200 h-full"
                                 :class="formData.aset_produktif === option.value ? 
                                     'border-pln-lightblue bg-pln-softblue shadow-md' : 
                                     'border-gray-200 bg-white hover:border-pln-lightblue hover:bg-pln-softblue/50'">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="font-semibold text-gray-800" x-text="option.label"></h4>
                                    <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all"
                                         :class="formData.aset_produktif === option.value ? 
                                             'border-pln-lightblue bg-pln-lightblue' : 
                                             'border-gray-300'">
                                        <svg x-show="formData.aset_produktif === option.value" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600" x-text="option.description"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Step 3: Konsumsi & Lainnya --}}
        <div x-show="currentStep === 3" x-transition class="space-y-8">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Pola Konsumsi & Demografi</h2>
                <p class="text-gray-600">Pilih pola konsumsi dan kondisi demografi keluarga</p>
            </div>

            {{-- Konsumsi Listrik --}}
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                    </svg>
                    Konsumsi Listrik Bulanan
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="option in konsumsiListrikOptions" :key="option.value">
                        <div class="cursor-pointer"
                             @click="formData.konsumsi_listrik = option.value">
                            <div class="border-2 rounded-xl p-6 transition-all duration-200 h-full"
                                 :class="formData.konsumsi_listrik === option.value ? 
                                     'border-pln-lightblue bg-pln-softblue shadow-md' : 
                                     'border-gray-200 bg-white hover:border-pln-lightblue hover:bg-pln-softblue/50'">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="font-semibold text-gray-800" x-text="option.label"></h4>
                                    <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all"
                                         :class="formData.konsumsi_listrik === option.value ? 
                                             'border-pln-lightblue bg-pln-lightblue' : 
                                             'border-gray-300'">
                                        <svg x-show="formData.konsumsi_listrik === option.value" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600" x-text="option.description"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Beban Tanggungan --}}
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    Jumlah Anggota Keluarga
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="option in bebanTanggunganOptions" :key="option.value">
                        <div class="cursor-pointer"
                             @click="formData.beban_tanggungan = option.value">
                            <div class="border-2 rounded-xl p-6 transition-all duration-200 h-full"
                                 :class="formData.beban_tanggungan === option.value ? 
                                     'border-pln-lightblue bg-pln-softblue shadow-md' : 
                                     'border-gray-200 bg-white hover:border-pln-lightblue hover:bg-pln-softblue/50'">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="font-semibold text-gray-800" x-text="option.label"></h4>
                                    <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all"
                                         :class="formData.beban_tanggungan === option.value ? 
                                             'border-pln-lightblue bg-pln-lightblue' : 
                                             'border-gray-300'">
                                        <svg x-show="formData.beban_tanggungan === option.value" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600" x-text="option.description"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Kelompok Rentan --}}
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    Kelompok Rentan dalam Keluarga
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="option in kelompokRentanOptions" :key="option.value">
                        <div class="cursor-pointer"
                             @click="formData.kelompok_rentan = option.value">
                            <div class="border-2 rounded-xl p-6 transition-all duration-200 h-full"
                                 :class="formData.kelompok_rentan === option.value ? 
                                     'border-pln-lightblue bg-pln-softblue shadow-md' : 
                                     'border-gray-200 bg-white hover:border-pln-lightblue hover:bg-pln-softblue/50'">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="font-semibold text-gray-800" x-text="option.label"></h4>
                                    <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all"
                                         :class="formData.kelompok_rentan === option.value ? 
                                             'border-pln-lightblue bg-pln-lightblue' : 
                                             'border-gray-300'">
                                        <svg x-show="formData.kelompok_rentan === option.value" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600" x-text="option.description"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Step 4: Review --}}
        <div x-show="currentStep === 4" x-transition class="space-y-8">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Review Penilaian</h2>
                <p class="text-gray-600">Tinjau kembali semua penilaian sebelum menyimpan</p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Kondisi Fisik --}}
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-pln-darkblue border-b pb-2">Kondisi Fisik</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm font-medium text-gray-600">Luas Lantai:</span>
                                <p class="font-semibold" x-text="getOptionLabel('luas_lantai')"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-600">Kualitas Dinding:</span>
                                <p class="font-semibold" x-text="getOptionLabel('kualitas_dinding')"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-600">Fasilitas BAB:</span>
                                <p class="font-semibold" x-text="getOptionLabel('fasilitas_bab')"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-600">Sumber Air:</span>
                                <p class="font-semibold" x-text="getOptionLabel('sumber_air')"></p>
                            </div>
                        </div>
                    </div>

                    {{-- Ekonomi --}}
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-pln-darkblue border-b pb-2">Ekonomi</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm font-medium text-gray-600">Pendapatan:</span>
                                <p class="font-semibold" x-text="getOptionLabel('pendapatan')"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-600">Pekerjaan:</span>
                                <p class="font-semibold" x-text="getOptionLabel('pekerjaan')"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-600">Aset Produktif:</span>
                                <p class="font-semibold" x-text="getOptionLabel('aset_produktif')"></p>
                            </div>
                        </div>
                    </div>

                    {{-- Konsumsi --}}
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-pln-darkblue border-b pb-2">Konsumsi & Lainnya</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm font-medium text-gray-600">Konsumsi Listrik:</span>
                                <p class="font-semibold" x-text="getOptionLabel('konsumsi_listrik')"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-600">Jumlah Tanggungan:</span>
                                <p class="font-semibold" x-text="getOptionLabel('beban_tanggungan')"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-600">Kelompok Rentan:</span>
                                <p class="font-semibold" x-text="getOptionLabel('kelompok_rentan')"></p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Total Score --}}
                <div class="mt-8 p-4 bg-white rounded-lg border border-pln-lightblue">
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-semibold text-gray-800">Total Skor Penilaian:</span>
                        <span class="text-2xl font-bold text-pln-darkblue" x-text="calculateTotalScore()"></span>
                    </div>
                    <p class="text-sm text-gray-600 mt-2" x-text="getScoreInterpretation()"></p>
                </div>
            </div>
        </div>
    </div>

    {{-- Navigation Buttons --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <button x-show="currentStep > 1"
                        @click="previousStep()"
                        class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200 font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                    Sebelumnya
                </button>
            </div>
            
            <div class="text-sm text-gray-600 text-center">
                <p class="font-medium">Langkah <span x-text="currentStep"></span> dari 4</p>
                <p class="text-xs text-gray-500 mt-1" x-text="getStepDescription()"></p>
            </div>

            <div>
                <button x-show="currentStep < 4"
                        @click="nextStep()"
                        :disabled="!isStepComplete(currentStep)"
                        :class="!isStepComplete(currentStep) ? 'bg-gray-300 cursor-not-allowed' : 'bg-gradient-to-r from-pln-darkblue to-pln-lightblue hover:shadow-lg'"
                        class="px-6 py-3 text-white rounded-lg transition-all duration-200 font-medium flex items-center gap-2">
                    Selanjutnya
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </button>

                <button x-show="currentStep === 4"
                        @click="submitPenilaian()"
                        :disabled="filledCount < totalFields"
                        :class="filledCount < totalFields ? 'bg-gray-300 cursor-not-allowed' : 'bg-gradient-to-r from-green-500 to-green-600 hover:shadow-lg'"
                        class="px-6 py-3 text-white rounded-lg transition-all duration-200 font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Simpan Penilaian
                </button>
            </div>
        </div>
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
                </div>
                <div class="flex-1">
                    <p class="font-semibold" 
                       :class="{
                           'text-green-800': alertState.type === 'success',
                           'text-red-800': alertState.type === 'danger'
                       }">
                        <span x-text="alertState.title"></span>
                    </p>
                    <div class="text-sm mt-1"
                         :class="{
                             'text-green-700': alertState.type === 'success',
                             'text-red-700': alertState.type === 'danger'
                         }">
                        <span x-text="alertState.message"></span>
                    </div>
                </div>
                <button @click="closeAlert()" class="flex-shrink-0 hover:opacity-70 transition-opacity"
                        :class="{
                            'text-green-600': alertState.type === 'success',
                            'text-red-600': alertState.type === 'danger'
                        }">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('script/penilaian.js') }}"></script>

<style>
[x-cloak] { 
    display: none !important; 
}

/* Smooth transitions */
.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 300ms;
}

/* Custom card hover effects */
.cursor-pointer:hover .border-gray-200 {
    border-color: #0066cc;
    background-color: rgba(0, 102, 204, 0.05);
}
</style>

@endsection
@extends('layouts.app')
@section('page_title', 'Formulir Penilaian - Step by Step')
@section('content')

<div class="space-y-6" x-data="penilaianManager({{ json_encode($kriteriaData) }}, {{ json_encode($kandidat) }})">
    {{-- Header dengan Info Kandidat --}}
    <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue rounded-lg shadow-md p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-90 mb-1">Menilai Kandidat</p>
                <h1 class="text-3xl font-bold">{{ $kandidat->nama_kepala_keluarga }}</h1>
                <div class="flex items-center gap-4 mt-3">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span class="font-medium">ID PLN: {{ $kandidat->id_pelanggan_pln ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <span>{{ $kandidat->kelurahan ?? '' }}{{ $kandidat->kecamatan ? ', ' . $kandidat->kecamatan : '' }}</span>
                    </div>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm opacity-90">Status Penilaian</p>
                <span class="inline-block mt-2 px-4 py-2 bg-white/20 backdrop-blur-sm rounded-lg font-semibold">
                    {{ $kandidat->status === 'pending' ? 'Belum Dinilai' : 'Sudah Dinilai' }}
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
                    <template x-for="(step, index) in steps" :key="index">
                        <template x-if="index > 0">
                            <div class="flex items-center flex-1">
                                {{-- Connector --}}
                                <div class="flex-1 h-1 mx-2 bg-gray-200 relative">
                                    <div class="absolute top-0 left-0 h-full bg-pln-lightblue transition-all duration-300"
                                         :style="'width: ' + (currentStep > index ? '100%' : '0')"></div>
                                </div>
                                
                                {{-- Step Circle --}}
                                <div class="flex flex-col items-center">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300"
                                         :class="currentStep >= index + 1 ? 
                                             'bg-pln-lightblue text-white' : 
                                             'bg-gray-200 text-gray-500'">
                                        <span x-show="currentStep > index + 1">✓</span>
                                        <span x-show="currentStep <= index + 1" x-text="index + 1"></span>
                                    </div>
                                    <span class="text-xs mt-2 font-medium"
                                          :class="currentStep >= index + 1 ? 'text-pln-darkblue' : 'text-gray-500'"
                                          x-text="step.label"></span>
                                </div>
                            </div>
                        </template>
                        <template x-if="index === 0">
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300"
                                     :class="currentStep >= 1 ? 
                                         'bg-pln-lightblue text-white' : 
                                         'bg-gray-200 text-gray-500'">
                                    <span x-show="currentStep > 1">✓</span>
                                    <span x-show="currentStep <= 1">1</span>
                                </div>
                                <span class="text-xs mt-2 font-medium"
                                      :class="currentStep >= 1 ? 'text-pln-darkblue' : 'text-gray-500'"
                                      x-text="step.label"></span>
                            </div>
                        </template>
                    </template>
                </div>
            </div>
        </div>

        {{-- Progress Bar --}}
        {{-- <div class="mt-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700">Progress Pengisian</span>
                <span class="text-sm font-semibold text-pln-darkblue" x-text="progress + '%'"></span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue h-3 rounded-full transition-all duration-300" 
                     :style="'width: ' + progress + '%'"></div>
            </div>
            <p class="text-xs text-gray-500 mt-2" x-text="filledCount + ' dari ' + totalFields + ' parameter telah diisi'"></p>
        </div> --}}
    </div>

    {{-- Step Content - Dynamic Steps --}}
    <div class="bg-white rounded-lg shadow-md p-8">
        <template x-for="(step, stepIndex) in steps" :key="stepIndex">
            <div x-show="currentStep === stepIndex + 1" x-transition class="space-y-8">
                {{-- Step Header --}}
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2" x-text="step.title"></h2>
                    <p class="text-gray-600" x-text="step.description"></p>
                </div>

                {{-- Sub Kriteria Loop --}}
                <template x-for="subKriteria in step.sub_kriterias" :key="subKriteria.id">
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            </svg>
                            <span x-text="subKriteria.nama"></span>
                        </h3>
                        
                        {{-- Parameter Options --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <template x-for="param in subKriteria.parameters" :key="param.id">
                                <div class="cursor-pointer"
                                     @click="selectParameter(subKriteria.id, param.id)">
                                    <div class="border-2 rounded-xl p-6 transition-all duration-200 h-full"
                                         :class="isSelected(subKriteria.id, param.id) ? 
                                             'border-pln-lightblue bg-pln-softblue shadow-md' : 
                                             'border-gray-200 bg-white hover:border-pln-lightblue hover:bg-pln-softblue/50'">
                                        <div class="flex items-start justify-between mb-3">
                                            <h4 class="font-semibold text-gray-800" x-text="param.deskripsi"></h4>
                                            <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all"
                                                 :class="isSelected(subKriteria.id, param.id) ? 
                                                     'border-pln-lightblue bg-pln-lightblue' : 
                                                     'border-gray-300'">
                                                <svg x-show="isSelected(subKriteria.id, param.id)" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2 text-sm text-gray-600">
                                            <span class="font-medium">Nilai:</span>
                                            <span class="px-2 py-1 bg-pln-lightblue/10 text-pln-darkblue rounded font-semibold" x-text="param.nilai"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        {{-- Step Review --}}
        <div x-show="currentStep === totalSteps" x-transition class="space-y-8">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Review Penilaian</h2>
                <p class="text-gray-600">Tinjau kembali semua penilaian sebelum menyimpan</p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <template x-for="(step, index) in steps" :key="index">
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-pln-darkblue border-b pb-2" x-text="step.label"></h3>
                            <div class="space-y-3">
                                <template x-for="subKriteria in step.sub_kriterias" :key="subKriteria.id">
                                    <div>
                                        <span class="text-sm font-medium text-gray-600" x-text="subKriteria.nama + ':'"></span>
                                        <p class="font-semibold" x-text="getSelectedLabel(subKriteria.id)"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Total Score Preview --}}
                <div class="mt-8 p-4 bg-white rounded-lg border border-pln-lightblue">
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-semibold text-gray-800">Total Parameter Diisi:</span>
                        <span class="text-2xl font-bold text-pln-darkblue" x-text="filledCount + ' / ' + totalFields"></span>
                    </div>
                    <p class="text-sm text-gray-600 mt-2">Skor akhir akan dihitung menggunakan metode SMART setelah penilaian disimpan</p>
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
                <p class="font-medium">Langkah <span x-text="currentStep"></span> dari <span x-text="totalSteps"></span></p>
                <p class="text-xs text-gray-500 mt-1" x-text="getStepDescription()"></p>
            </div>

            <div>
                <button x-show="currentStep < totalSteps"
                        @click="nextStep()"
                        :disabled="!isStepComplete(currentStep)"
                        :class="!isStepComplete(currentStep) ? 'bg-gray-300 cursor-not-allowed' : 'bg-gradient-to-r from-pln-darkblue to-pln-lightblue hover:shadow-lg'"
                        class="px-6 py-3 text-white rounded-lg transition-all duration-200 font-medium flex items-center gap-2">
                    Selanjutnya
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </button>

                <button x-show="currentStep === totalSteps"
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

<script>
function penilaianManager(kriteriaData, kandidat) {
    return {
        // Data State
        kandidat: kandidat,
        kriteriaData: kriteriaData,
        formData: {},
        currentStep: 1,
        steps: [],
        totalSteps: 0,
        
        // Alert State
        alertState: {
            show: false,
            type: 'info',
            title: '',
            message: ''
        },

        // Initialize
        init() {
            this.buildSteps();
            this.totalSteps = this.steps.length + 1; // +1 untuk review step
            this.initializeFormData();
            console.log('Penilaian Manager Initialized', {
                kandidat: this.kandidat,
                steps: this.steps,
                totalFields: this.totalFields
            });
        },

        // Build steps from kriteria data
        buildSteps() {
            this.steps = this.kriteriaData.map((kriteria, index) => {
                return {
                    id: kriteria.id,
                    key: kriteria.key,
                    label: this.getShortLabel(kriteria.nama),
                    title: kriteria.nama,
                    description: this.getStepDescriptionByName(kriteria.nama),
                    sub_kriterias: kriteria.sub_kriterias
                };
            });
        },

        // Get short label for stepper
        getShortLabel(nama) {
            const mapping = {
                'Kondisi Fisik Rumah': 'Kondisi Fisik',
                'Profil Ekonomi': 'Ekonomi',
                'Konsumsi & Demografi': 'Konsumsi'
            };
            return mapping[nama] || nama;
        },

        // Get step description
        getStepDescriptionByName(nama) {
            const mapping = {
                'Kondisi Fisik Rumah': 'Pilih kondisi fisik rumah kandidat berdasarkan parameter berikut',
                'Profil Ekonomi': 'Pilih kondisi ekonomi dan aset produktif keluarga',
                'Konsumsi & Demografi': 'Pilih pola konsumsi dan kondisi demografi keluarga'
            };
            return mapping[nama] || 'Lengkapi penilaian untuk kriteria ini';
        },

        // Initialize form data structure
        initializeFormData() {
            this.steps.forEach(step => {
                step.sub_kriterias.forEach(subKriteria => {
                    this.formData[subKriteria.id] = null;
                });
            });
        },

        // Select parameter
        selectParameter(subKriteriaId, parameterId) {
            this.formData[subKriteriaId] = parameterId;
            console.log('Parameter selected:', { subKriteriaId, parameterId });
        },

        // Check if parameter is selected
        isSelected(subKriteriaId, parameterId) {
            return this.formData[subKriteriaId] === parameterId;
        },

        // Get selected label for review
        getSelectedLabel(subKriteriaId) {
            const parameterId = this.formData[subKriteriaId];
            if (!parameterId) return 'Belum dipilih';

            // Find parameter in all steps
            for (let step of this.steps) {
                for (let subKriteria of step.sub_kriterias) {
                    if (subKriteria.id === subKriteriaId) {
                        const param = subKriteria.parameters.find(p => p.id === parameterId);
                        return param ? param.deskripsi : 'Belum dipilih';
                    }
                }
            }
            return 'Belum dipilih';
        },

        // Calculate progress
        get totalFields() {
            return Object.keys(this.formData).length;
        },

        get filledCount() {
            return Object.values(this.formData).filter(v => v !== null).length;
        },

        get progress() {
            if (this.totalFields === 0) return 0;
            return Math.round((this.filledCount / this.totalFields) * 100);
        },

        // Check if step is complete
        isStepComplete(stepNumber) {
            if (stepNumber > this.steps.length) return false;
            
            const step = this.steps[stepNumber - 1];
            return step.sub_kriterias.every(subKriteria => 
                this.formData[subKriteria.id] !== null
            );
        },

        // Navigation
        nextStep() {
            if (this.currentStep < this.totalSteps && this.isStepComplete(this.currentStep)) {
                this.currentStep++;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else if (!this.isStepComplete(this.currentStep)) {
                this.showAlert('warning', 'Lengkapi Semua Field', 'Mohon lengkapi semua parameter pada step ini sebelum melanjutkan');
            }
        },

        previousStep() {
            if (this.currentStep > 1) {
                this.currentStep--;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        // Get step description for navigation
        getStepDescription() {
            if (this.currentStep <= this.steps.length) {
                return this.steps[this.currentStep - 1].description;
            }
            return 'Review semua penilaian sebelum menyimpan';
        },

        // Submit penilaian
        async submitPenilaian() {
            if (this.filledCount < this.totalFields) {
                this.showAlert('warning', 'Penilaian Belum Lengkap', 'Mohon lengkapi semua parameter penilaian');
                return;
            }

            // Prepare data for submission
            const penilaianData = [];
            for (let [subKriteriaId, parameterId] of Object.entries(this.formData)) {
                if (parameterId !== null) {
                    penilaianData.push({
                        sub_kriteria_id: parseInt(subKriteriaId),
                        parameter_nilai_id: parseInt(parameterId),
                        keterangan: null
                    });
                }
            }

            const payload = {
                calon_penerima_id: this.kandidat.id,
                penilaian: penilaianData,
                _token: document.querySelector('meta[name="csrf-token"]').content
            };

            console.log('Submitting penilaian:', payload);

            try {
                const response = await fetch('/admin/penilaian/store', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': payload._token,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    this.showAlert('success', 'Berhasil!', result.message || 'Penilaian berhasil disimpan');
                    
                    // Redirect after 2 seconds
                    setTimeout(() => {
                        window.location.href = result.redirect || '/admin/penilaian';
                    }, 2000);
                } else {
                    this.showAlert('danger', 'Gagal!', result.message || 'Terjadi kesalahan saat menyimpan penilaian');
                }
            } catch (error) {
                console.error('Error submitting penilaian:', error);
                this.showAlert('danger', 'Error!', 'Terjadi kesalahan koneksi. Silakan coba lagi.');
            }
        },

        // Alert management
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
        }
    };
}
</script>

<style>
[x-cloak] { 
    display: none !important; 
}

.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 300ms;
}

.cursor-pointer:hover .border-gray-200 {
    border-color: #0066cc;
    background-color: rgba(0, 102, 204, 0.05);
}
</style>

@endsection
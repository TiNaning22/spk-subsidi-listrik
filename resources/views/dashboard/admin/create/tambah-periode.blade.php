@extends('layouts.app')
@section('page_title', 'Tambah Periode')
@section('content')

<div class="space-y-6" x-data="tambahPeriode()">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Tambah Periode Baru</h1>
            <p class="text-gray-500 mt-2">Tambah periode penilaian baru untuk sistem evaluasi kandidat</p>
        </div>
        <a href="{{ route('admin.periode') }}" 
           class="flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
            Kembali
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

    {{-- Quick Action Card --}}
    <div class="bg-white rounded-lg shadow-md p-8">
        <h2 class="text-xl font-semibold text-gray-800 mb-2">Pilihan Cepat</h2>
        <p class="text-gray-500 mb-6">Pilih metode pembuatan periode baru</p>
        
        <div class="flex items-center gap-4">
            <div class="flex-1">
                <label for="template_choice" class="block text-sm font-semibold text-gray-700 mb-2">
                    Template Periode
                </label>
                <select id="template_choice"
                        x-model="templateChoice" 
                        @change="handleTemplateChange()"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all">
                    <option value="">-- Pilih Template --</option>
                    <option value="blank">Buat Baru (Blank)</option>
                    <option value="restore_last">Restore dari Periode Sebelumnya</option>
                </select>
                <p class="text-xs text-gray-500 mt-1">Pilih untuk membuat periode baru dengan template tertentu</p>
            </div>
            
            <div class="pt-6">
                <button type="button" 
                        @click="applyTemplate()"
                        :disabled="!templateChoice"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors disabled:bg-gray-300 disabled:cursor-not-allowed flex items-center gap-2">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    Terapkan
                </button>
            </div>
        </div>
        
        {{-- Restore Options --}}
        <div x-show="templateChoice === 'restore_last'" 
             x-transition
             class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <h3 class="font-semibold text-blue-800 mb-3">Restore dari Periode Sebelumnya</h3>
            <div class="space-y-3">
                <label class="flex items-center gap-3">
                    <input type="checkbox" 
                           x-model="restoreOptions.kriteria"
                           class="w-4 h-4 text-pln-lightblue rounded focus:ring-2 focus:ring-pln-lightblue cursor-pointer">
                    <span class="text-sm font-medium text-gray-700">Restore Kriteria & Sub Kriteria</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" 
                           x-model="restoreOptions.bobot"
                           class="w-4 h-4 text-pln-lightblue rounded focus:ring-2 focus:ring-pln-lightblue cursor-pointer">
                    <span class="text-sm font-medium text-gray-700">Restore Bobot Kriteria</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" 
                           x-model="restoreOptions.kandidat"
                           class="w-4 h-4 text-pln-lightblue rounded focus:ring-2 focus:ring-pln-lightblue cursor-pointer">
                    <span class="text-sm font-medium text-gray-700">Restore Data Kandidat</span>
                </label>
            </div>
            <p class="text-xs text-blue-600 mt-3">
                <strong>Info:</strong> Data akan di-copy dari periode aktif terakhir ke periode baru
            </p>
        </div>
    </div>

    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
        <h3 class="font-semibold text-yellow-800 mb-2">🔍 Debug Info:</h3>
        <div class="text-sm space-y-1">
            <p><strong>Periode Terakhir ID:</strong> {{ $periodeTerakhir->id ?? 'null' }}</p>
            <p><strong>Periode Terakhir Nama:</strong> {{ $periodeTerakhir->nama_periode ?? 'Tidak ada' }}</p>
            <p><strong>Periode Terakhir Status:</strong> {{ $periodeTerakhir->status ?? 'N/A' }}</p>
            <p><strong>Preview Kriteria:</strong> {{ $previewKriteria ? 'Ada ('.($previewKriteria['total_kriteria'] ?? 0).' kriteria)' : 'Tidak ada' }}</p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg shadow-md p-8">
        <form @submit.prevent="submitForm()" class="space-y-6">
            {{-- Form Row 1: Kode dan Nama Periode --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Kode Periode --}}
                <div>
                    <label for="kode_periode" class="block text-sm font-semibold text-gray-700 mb-2">
                        Kode Periode <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="kode_periode"
                           x-model="formData.kode_periode"
                           placeholder="Contoh: PER001, PER202401"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                           required>
                    <p class="text-xs text-gray-500 mt-1">Kode unik untuk identifikasi periode</p>
                </div>
                
                {{-- Nama Periode --}}
                <div>
                    <label for="nama_periode" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Periode <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="nama_periode"
                           x-model="formData.nama_periode"
                           placeholder="Contoh: Periode Rekrutmen 2024"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                           required>
                    <p class="text-xs text-gray-500 mt-1">Nama lengkap periode penilaian</p>
                </div>
            </div>
            
            {{-- Form Row 2: Tanggal Mulai dan Selesai --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Tanggal Mulai --}}
                <div>
                    <label for="tanggal_mulai" class="block text-sm font-semibold text-gray-700 mb-2">
                        Tanggal Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           id="tanggal_mulai"
                           x-model="formData.tanggal_mulai"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                           required>
                    <p class="text-xs text-gray-500 mt-1">Tanggal mulai periode penilaian</p>
                </div>
                
                {{-- Tanggal Selesai --}}
                <div>
                    <label for="tanggal_selesai" class="block text-sm font-semibold text-gray-700 mb-2">
                        Tanggal Selesai <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           id="tanggal_selesai"
                           x-model="formData.tanggal_selesai"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                           required>
                    <p class="text-xs text-gray-500 mt-1">Tanggal selesai periode penilaian</p>
                </div>
            </div>
            
            {{-- Deskripsi --}}
            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">
                    Deskripsi
                </label>
                <textarea 
                    id="deskripsi"
                    x-model="formData.deskripsi"
                    rows="4"
                    placeholder="Deskripsi detail tentang periode penilaian ini..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"></textarea>
                <p class="text-xs text-gray-500 mt-1">Opsional: Jelaskan tujuan atau informasi tambahan tentang periode ini</p>
            </div>
            
            {{-- Status Active --}}
            <div>
                <label class="flex items-center gap-3">
                    <input type="checkbox" 
                           x-model="formData.is_active"
                           class="w-4 h-4 text-pln-lightblue rounded focus:ring-2 focus:ring-pln-lightblue cursor-pointer">
                    <span class="text-sm font-medium text-gray-700">Aktifkan periode ini sekarang</span>
                </label>
                <p class="text-xs text-gray-500 mt-1 ml-7">Centang jika periode ini akan langsung aktif digunakan</p>
            </div>

            {{-- Restore Data Section --}}
            <div x-show="formData.restore_data && formData.template_type === 'restore_last'" 
                 x-transition
                 class="p-4 bg-green-50 rounded-lg border border-green-200">
                <h3 class="font-semibold text-green-800 mb-3">Data yang akan di-restore:</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span class="text-sm text-gray-700">Kriteria & Sub Kriteria</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span class="text-sm text-gray-700">Bobot Kriteria</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span class="text-sm text-gray-700">Data Kandidat</span>
                    </div>
                </div>
                <p class="text-xs text-green-600 mt-2">
                    <strong>Periode Sumber:</strong> <span x-text="lastPeriodInfo.nama_periode || 'Tidak ada periode sebelumnya'"></span>
                </p>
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
                            <span>Periode aktif akan digunakan untuk penilaian kandidat saat ini</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-pln-lightblue mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Hanya satu periode yang dapat aktif dalam satu waktu</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-pln-lightblue mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Restore data memungkinkan Anda melanjutkan dari periode sebelumnya</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            {{-- Form Actions --}}
            <div class="flex gap-4 pt-6 border-t">
                <button type="submit" 
                        class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-200"
                        :disabled="loading">
                    <svg x-show="!loading" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    <svg x-show="loading" class="w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 12a9 9 0 11-6.219-8.56"></path>
                    </svg>
                    <span x-text="loading ? 'Menyimpan...' : 'Simpan Periode'"></span>
                </button>
                <a href="{{ route('admin.periode') }}" 
                   class="flex items-center gap-2 px-6 py-3 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 transition-all duration-200">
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

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('tambahPeriode', () => ({
        loading: false,
        templateChoice: '',
        alertState: {
            show: false,
            type: 'success',
            title: '',
            message: ''
        },
        restoreOptions: {
            kriteria: true,
            bobot: true,
            kandidat: false
        },
        // ✅ PERBAIKAN: Gunakan variabel yang benar dari Blade
        lastPeriodInfo: {
            nama_periode: '{{ $periodeTerakhir->nama_periode ?? "Tidak ada" }}',
            id: {{ $periodeTerakhir->id ?? 'null' }}
        },
        formData: {
            kode_periode: '',
            nama_periode: '',
            tanggal_mulai: '',
            tanggal_selesai: '',
            deskripsi: '',
            is_active: false,
            kriteria_option: '', // ✅ Default kosong, harus pilih template dulu
            template_type: '',
            restore_data: false,
            restore_options: {}
        },
        
        init() {
            console.log('🔍 Init - Last Period Info:', this.lastPeriodInfo);
            
            const today = new Date().toISOString().split('T')[0];
            this.formData.tanggal_mulai = today;
            
            const nextMonth = new Date();
            nextMonth.setDate(nextMonth.getDate() + 30);
            this.formData.tanggal_selesai = nextMonth.toISOString().split('T')[0];
        },
        
        showAlert(type, title, message) {
            this.alertState = { show: true, type, title, message };
            setTimeout(() => this.closeAlert(), 5000);
        },
        
        closeAlert() {
            this.alertState.show = false;
        },
        
        handleTemplateChange() {
            console.log('📝 Template Changed:', this.templateChoice);
            if (this.templateChoice !== 'restore_last') {
                this.restoreOptions = {
                    kriteria: true,
                    bobot: true,
                    kandidat: false
                };
            }
        },
        
        applyTemplate() {
            console.log('✅ Applying Template:', this.templateChoice);
            if (this.templateChoice === 'blank') {
                this.applyBlankTemplate();
            } else if (this.templateChoice === 'restore_last') {
                this.applyRestoreTemplate();
            }
        },
        
        applyBlankTemplate() {
            console.log('🆕 Applying Blank Template');
            this.formData.template_type = 'blank';
            this.formData.kriteria_option = 'blank';
            this.formData.restore_data = false;
            this.formData.restore_options = {};
            this.generateAutoKode();
            this.showAlert('success', 'Template diterapkan!', 'Periode baru akan dibuat dari awal tanpa data sebelumnya.');
        },
        
        applyRestoreTemplate() {
            console.log('🔄 Applying Restore Template');
            console.log('Last Period ID:', this.lastPeriodInfo.id);
            
            if (!this.lastPeriodInfo.id || this.lastPeriodInfo.id === null) {
                this.showAlert('warning', 'Peringatan!', 'Tidak ada periode sebelumnya untuk di-restore.');
                return;
            }
            
            this.formData.template_type = 'restore_last';
            this.formData.kriteria_option = 'restore_last';
            this.formData.restore_data = true;
            this.formData.restore_options = { ...this.restoreOptions };
            this.formData.periode_sumber_id = this.lastPeriodInfo.id; // ✅ TAMBAHAN: Kirim ID periode sumber
            this.generateAutoKode();
            
            const currentYear = new Date().getFullYear();
            this.formData.nama_periode = `Periode Rekrutmen ${currentYear}`;
            this.formData.deskripsi = `Periode baru dengan restore data dari ${this.lastPeriodInfo.nama_periode}`;
            
            this.showAlert('success', 'Template diterapkan!', `Data akan di-restore dari periode: ${this.lastPeriodInfo.nama_periode}`);
            
            console.log('✅ Restore Template Applied', this.formData);
        },
        
        generateAutoKode() {
            const year = new Date().getFullYear();
            const month = (new Date().getMonth() + 1).toString().padStart(2, '0');
            const random = Math.floor(Math.random() * 100).toString().padStart(2, '0');
            this.formData.kode_periode = `PER${year}${month}${random}`;
            console.log('🔢 Generated Kode:', this.formData.kode_periode);
        },
        
        validateForm() {
            console.log('🔍 Validating Form...');
            
            if (!this.formData.kode_periode || !this.formData.nama_periode) {
                this.showAlert('warning', 'Peringatan!', 'Kode dan Nama Periode harus diisi.');
                return false;
            }
            
            if (!this.formData.tanggal_mulai || !this.formData.tanggal_selesai) {
                this.showAlert('warning', 'Peringatan!', 'Tanggal mulai dan selesai harus diisi.');
                return false;
            }
            
            const startDate = new Date(this.formData.tanggal_mulai);
            const endDate = new Date(this.formData.tanggal_selesai);
            
            if (endDate <= startDate) {
                this.showAlert('warning', 'Peringatan!', 'Tanggal selesai harus setelah tanggal mulai.');
                return false;
            }
            
            if (!this.formData.kriteria_option) {
                this.showAlert('warning', 'Peringatan!', 'Silakan pilih dan terapkan template terlebih dahulu.');
                return false;
            }
            
            console.log('✅ Validation Passed');
            return true;
        },
        
        async submitForm() {
            console.log('📤 Submitting Form...');
            
            if (!this.validateForm()) {
                console.log('❌ Validation Failed');
                return;
            }
            
            this.loading = true;
            
            // ✅ Log data yang akan dikirim
            console.log('📦 Data yang akan dikirim:', JSON.stringify(this.formData, null, 2));
            
            try {
                const response = await fetch('/periode', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(this.formData)
                });
                
                console.log('📥 Response Status:', response.status);
                
                const result = await response.json();
                console.log('📥 Response Data:', result);
                
                if (response.ok) {
                    this.showAlert('success', 'Berhasil!', result.message);
                    console.log('✅ Periode berhasil dibuat');
                    setTimeout(() => {
                        window.location.href = '{{ route("admin.periode") }}';
                    }, 1500);
                } else {
                    console.error('❌ Error Response:', result);
                    this.showAlert('danger', 'Error!', result.message || 'Terjadi kesalahan');
                }
            } catch (error) {
                console.error('❌ Network Error:', error);
                this.showAlert('danger', 'Error!', 'Terjadi kesalahan jaringan: ' + error.message);
            } finally {
                this.loading = false;
            }
        }
    }));
});
</script>

@endsection
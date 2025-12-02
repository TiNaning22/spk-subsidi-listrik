@extends('layouts.app')
@section('page_title', 'Tambah Calon Penerima')
@section('content')

<div class="space-y-6" x-data="formCalonPenerima">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Tambah Calon Penerima</h1>
            <p class="text-gray-500 mt-2">Tambahkan data calon penerima bantuan baru</p>
        </div>
        <a href="{{ route('surveyor.calon-penerima') }}" class="flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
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
            Pastikan data yang dimasukkan akurat dan lengkap. Nomor Kartu Keluarga (No KK) harus unik dan belum terdaftar sebelumnya.
        </x-alert>
    </div>

    {{-- Custom Alert Toast --}}
    <div x-show="showAlertToast" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform translate-y-2"
         class="fixed top-4 right-4 z-[60] max-w-sm w-full">
        <div class="rounded-lg border p-4 shadow-lg"
             :class="{
                 'bg-green-50 border-green-200': alertType === 'success',
                 'bg-red-50 border-red-200': alertType === 'danger',
                 'bg-amber-50 border-amber-200': alertType === 'warning',
                 'bg-blue-50 border-blue-200': alertType === 'info'
             }">
            <div class="flex gap-3">
                {{-- Icon --}}
                <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5"
                     :class="{
                         'text-green-600': alertType === 'success',
                         'text-red-600': alertType === 'danger',
                         'text-amber-600': alertType === 'warning',
                         'text-blue-600': alertType === 'info'
                     }">
                    <svg x-show="alertType === 'success'" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <svg x-show="alertType === 'danger'" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                    </svg>
                    <svg x-show="alertType === 'warning'" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    <svg x-show="alertType === 'info'" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                </div>

                {{-- Content --}}
                <div class="flex-1">
                    <p class="font-semibold" 
                       :class="{
                           'text-green-800': alertType === 'success',
                           'text-red-800': alertType === 'danger',
                           'text-amber-800': alertType === 'warning',
                           'text-blue-800': alertType === 'info'
                       }">
                        <span x-text="alertTitle"></span>
                    </p>
                    <div class="text-sm mt-1"
                         :class="{
                             'text-green-700': alertType === 'success',
                             'text-red-700': alertType === 'danger',
                             'text-amber-700': alertType === 'warning',
                             'text-blue-700': alertType === 'info'
                         }">
                        <span x-text="alertMessage"></span>
                    </div>
                </div>

                {{-- Close Button --}}
                <button @click="closeAlertToast()" class="flex-shrink-0 hover:opacity-70 transition-opacity"
                        :class="{
                            'text-green-600': alertType === 'success',
                            'text-red-600': alertType === 'danger',
                            'text-amber-600': alertType === 'warning',
                            'text-blue-600': alertType === 'info'
                        }">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>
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

    {{-- Form Card --}}
    <div class="bg-white rounded-lg shadow-md p-8">
        <form id="formCalonPenerima" @submit.prevent="submitForm" class="space-y-6">
            @csrf
            
            {{-- Form Row 1: Nama Kepala Keluarga dan No KK --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama Kepala Keluarga --}}
                <div>
                    <label for="nama_kepala_keluarga" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Kepala Keluarga <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nama_kepala_keluarga" 
                        name="nama_kepala_keluarga" 
                        value="{{ old('nama_kepala_keluarga') }}"
                        placeholder="Contoh: Ahmad Santoso" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('nama_kepala_keluarga') border-red-300 @enderror"
                        required
                    />
                    <div id="error-nama_kepala_keluarga" class="text-red-500 text-xs mt-1 hidden"></div>
                    <p class="text-xs text-gray-500 mt-1">Nama lengkap kepala keluarga</p>
                </div>

                {{-- No KK --}}
                <div>
                    <label for="no_kk" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nomor Kartu Keluarga <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="no_kk" 
                        name="no_kk" 
                        value="{{ old('no_kk') }}"
                        placeholder="Contoh: 3578010101010001" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('no_kk') border-red-300 @enderror"
                        required
                    />
                    <div id="error-no_kk" class="text-red-500 text-xs mt-1 hidden"></div>
                    <p class="text-xs text-gray-500 mt-1">Nomor KK 16 digit (harus unik)</p>
                </div>
            </div>

            {{-- Form Row 2: ID Pelanggan PLN dan No HP --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- ID Pelanggan PLN --}}
                <div>
                    <label for="id_pelanggan_pln" class="block text-sm font-semibold text-gray-700 mb-2">
                        ID Pelanggan PLN
                    </label>
                    <input 
                        type="text" 
                        id="id_pelanggan_pln" 
                        name="id_pelanggan_pln" 
                        value="{{ old('id_pelanggan_pln') }}"
                        placeholder="Contoh: 12345678901" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('id_pelanggan_pln') border-red-300 @enderror"
                    />
                    <div id="error-id_pelanggan_pln" class="text-red-500 text-xs mt-1 hidden"></div>
                    <p class="text-xs text-gray-500 mt-1">Nomor ID pelanggan PLN (opsional)</p>
                </div>

                {{-- No HP --}}
                <div>
                    <label for="no_hp" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nomor HP
                    </label>
                    <input 
                        type="tel" 
                        id="no_hp" 
                        name="no_hp" 
                        value="{{ old('no_hp') }}"
                        placeholder="Contoh: 081234567890" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('no_hp') border-red-300 @enderror"
                    />
                    <div id="error-no_hp" class="text-red-500 text-xs mt-1 hidden"></div>
                    <p class="text-xs text-gray-500 mt-1">Nomor telepon yang dapat dihubungi</p>
                </div>
            </div>

            {{-- Alamat Lengkap --}}
            <div>
                <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">
                    Alamat Lengkap <span class="text-red-500">*</span>
                </label>
                <textarea 
                    id="alamat" 
                    name="alamat" 
                    rows="3"
                    placeholder="Contoh: Jl. Merdeka No. 123, Kelurahan Menteng, Kecamatan Jakarta Pusat"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('alamat') border-red-300 @enderror"
                    required
                >{{ old('alamat') }}</textarea>
                <div id="error-alamat" class="text-red-500 text-xs mt-1 hidden"></div>
                <p class="text-xs text-gray-500 mt-1">Alamat tempat tinggal lengkap</p>
            </div>

            {{-- Form Row 3: RT, RW, Kelurahan, Kecamatan --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                {{-- RT --}}
                <div>
                    <label for="rt" class="block text-sm font-semibold text-gray-700 mb-2">
                        RT
                    </label>
                    <input 
                        type="text" 
                        id="rt" 
                        name="rt" 
                        value="{{ old('rt') }}"
                        placeholder="001" 
                        maxlength="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('rt') border-red-300 @enderror"
                    />
                    <div id="error-rt" class="text-red-500 text-xs mt-1 hidden"></div>
                    <p class="text-xs text-gray-500 mt-1">Nomor RT</p>
                </div>

                {{-- RW --}}
                <div>
                    <label for="rw" class="block text-sm font-semibold text-gray-700 mb-2">
                        RW
                    </label>
                    <input 
                        type="text" 
                        id="rw" 
                        name="rw" 
                        value="{{ old('rw') }}"
                        placeholder="002" 
                        maxlength="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('rw') border-red-300 @enderror"
                    />
                    <div id="error-rw" class="text-red-500 text-xs mt-1 hidden"></div>
                    <p class="text-xs text-gray-500 mt-1">Nomor RW</p>
                </div>

                {{-- Kelurahan --}}
                <div>
                    <label for="kelurahan" class="block text-sm font-semibold text-gray-700 mb-2">
                        Kelurahan
                    </label>
                    <input 
                        type="text" 
                        id="kelurahan" 
                        name="kelurahan" 
                        value="{{ old('kelurahan') }}"
                        placeholder="Nama Kelurahan" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('kelurahan') border-red-300 @enderror"
                    />
                    <div id="error-kelurahan" class="text-red-500 text-xs mt-1 hidden"></div>
                    <p class="text-xs text-gray-500 mt-1">Nama kelurahan</p>
                </div>

                {{-- Kecamatan --}}
                <div>
                    <label for="kecamatan" class="block text-sm font-semibold text-gray-700 mb-2">
                        Kecamatan
                    </label>
                    <input 
                        type="text" 
                        id="kecamatan" 
                        name="kecamatan" 
                        value="{{ old('kecamatan') }}"
                        placeholder="Nama Kecamatan" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('kecamatan') border-red-300 @enderror"
                    />
                    <div id="error-kecamatan" class="text-red-500 text-xs mt-1 hidden"></div>
                    <p class="text-xs text-gray-500 mt-1">Nama kecamatan</p>
                </div>
            </div>

            {{-- Form Row 4: Surveyor dan Status --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Surveyor --}}
                <div>
                    <label for="user_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Surveyor <span class="text-red-500">*</span>
                    </label>
                    <select 
                        id="user_id" 
                        name="user_id" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('user_id') border-red-300 @enderror"
                        required
                    >
                        <option value="">-- Pilih Surveyor --</option>
                        @foreach($surveyors as $surveyor)
                            <option value="{{ $surveyor->id }}" {{ old('user_id') == $surveyor->id ? 'selected' : '' }}>
                                {{ $surveyor->name }} ({{ $surveyor->email }})
                            </option>
                        @endforeach
                    </select>
                    <div id="error-user_id" class="text-red-500 text-xs mt-1 hidden"></div>
                    <p class="text-xs text-gray-500 mt-1">Pilih surveyor yang akan bertugas</p>
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select 
                        id="status" 
                        name="status" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('status') border-red-300 @enderror"
                        required
                    >
                        <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending (Menunggu Penilaian)</option>
                        <option value="dinilai" {{ old('status') == 'dinilai' ? 'selected' : '' }}>Sedang Dinilai (Proses Penilaian)</option>
                        <option value="final" {{ old('status') == 'final' ? 'selected' : '' }}>Final (Selesai Dinilai)</option>
                    </select>
                    <div id="error-status" class="text-red-500 text-xs mt-1 hidden"></div>
                    <p class="text-xs text-gray-500 mt-1">Status awal calon penerima</p>
                </div>
            </div>

            {{-- Keterangan --}}
            <div>
                <label for="keterangan" class="block text-sm font-semibold text-gray-700 mb-2">
                    Keterangan Tambahan
                </label>
                <textarea 
                    id="keterangan" 
                    name="keterangan" 
                    rows="3"
                    placeholder="Contoh: Keluarga dengan 3 tanggungan, kondisi rumah memerlukan perbaikan, dll."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all @error('keterangan') border-red-300 @enderror"
                >{{ old('keterangan') }}</textarea>
                <div id="error-keterangan" class="text-red-500 text-xs mt-1 hidden"></div>
                <p class="text-xs text-gray-500 mt-1">Informasi tambahan tentang kondisi keluarga (opsional)</p>
            </div>

            {{-- Divider --}}
            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Penting</h3>
                <div class="bg-pln-softblue rounded-lg p-4">
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-pln-lightblue mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Pastikan data yang dimasukkan sudah diverifikasi kebenarannya</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-pln-lightblue mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Nomor Kartu Keluarga (No KK) harus valid dan belum terdaftar sebelumnya</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-pln-lightblue mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Calon penerima akan masuk ke dalam sistem penilaian berdasarkan status yang dipilih</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-pln-lightblue mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Surveyor yang dipilih akan bertanggung jawab untuk melakukan penilaian lapangan</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="flex gap-4 pt-6 border-t">
                <button 
                    type="submit" 
                    id="submitBtn"
                    class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-200"
                >
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Simpan Data
                </button>
                <a 
                    href="{{ route('surveyor.calon-penerima') }}" 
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

<script>
// Alpine.js Component
document.addEventListener('alpine:init', () => {
    Alpine.data('formCalonPenerima', () => ({
        // Alert state
        showAlertToast: false,
        alertType: 'info',
        alertTitle: '',
        alertMessage: '',
        isSubmitting: false,
        
        // Initialize
        init() {
            console.log('Form component initialized');
            
            // Real-time validation for required fields
            this.setupRealTimeValidation();
        },
        
        // Setup real-time validation
        setupRealTimeValidation() {
            const form = document.getElementById('formCalonPenerima');
            if (!form) return;
            
            form.querySelectorAll('[required]').forEach(input => {
                input.addEventListener('blur', () => {
                    if (!input.value.trim()) {
                        this.showFieldError(input.name, 'Field ini wajib diisi');
                    }
                });
                
                input.addEventListener('input', () => {
                    if (input.value.trim()) {
                        this.clearFieldError(input.name);
                    }
                });
            });
        },
        
        // Submit form data
        async submitForm() {
            if (this.isSubmitting) return;
            
            const form = document.getElementById('formCalonPenerima');
            const submitBtn = document.getElementById('submitBtn');
            
            // Validate required fields
            const isValid = this.validateForm();
            if (!isValid) {
                this.showAlert('warning', 'Form Tidak Lengkap', 'Mohon lengkapi semua field yang wajib diisi');
                return;
            }
            
            // Set submitting state
            this.isSubmitting = true;
            this.setLoadingState(true, submitBtn);
            
            try {
                // Prepare form data
                const formData = new FormData(form);
                
                // Send POST request
                const response = await fetch('{{ route("surveyor.calon-penerima.store") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: formData
                });
                
                const result = await response.json();
                
                if (response.ok) {
                    // Success
                    this.showAlert('success', 'Berhasil!', result.message || 'Data calon penerima berhasil disimpan');
                    
                    // Redirect after 2 seconds
                    setTimeout(() => {
                        window.location.href = '{{ route("surveyor.calon-penerima") }}';
                    }, 2000);
                    
                } else {
                    // Handle validation errors
                    if (result.errors) {
                        this.handleValidationErrors(result.errors);
                        this.showAlert('danger', 'Validasi Gagal', 'Mohon periksa kembali data yang dimasukkan');
                    } else {
                        this.showAlert('danger', 'Gagal!', result.message || 'Terjadi kesalahan saat menyimpan data');
                    }
                }
                
            } catch (error) {
                console.error('Error:', error);
                this.showAlert('danger', 'Error!', 'Terjadi kesalahan koneksi. Silakan coba lagi.');
            } finally {
                // Reset submitting state
                this.isSubmitting = false;
                this.setLoadingState(false, submitBtn);
            }
        },
        
        // Validate form
        validateForm() {
            this.clearErrors();
            
            const form = document.getElementById('formCalonPenerima');
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    this.showFieldError(field.name, 'Field ini wajib diisi');
                    isValid = false;
                }
            });
            
            return isValid;
        },
        
        // Handle validation errors
        handleValidationErrors(errors) {
            for (const [field, messages] of Object.entries(errors)) {
                this.showFieldError(field, Array.isArray(messages) ? messages[0] : messages);
            }
        },
        
        // Clear all error messages
        clearErrors() {
            // Clear error messages
            document.querySelectorAll('[id^="error-"]').forEach(el => {
                el.classList.add('hidden');
                el.textContent = '';
            });
            
            // Remove error classes from inputs
            document.querySelectorAll('.border-red-300').forEach(el => {
                el.classList.remove('border-red-300');
            });
        },
        
        // Show field error
        showFieldError(fieldName, message) {
            const errorElement = document.getElementById(`error-${fieldName}`);
            if (errorElement) {
                errorElement.textContent = message;
                errorElement.classList.remove('hidden');
                
                // Add error class to input
                const input = document.querySelector(`[name="${fieldName}"]`);
                if (input) {
                    input.classList.add('border-red-300');
                }
            }
        },
        
        // Clear field error
        clearFieldError(fieldName) {
            const errorElement = document.getElementById(`error-${fieldName}`);
            if (errorElement) {
                errorElement.classList.add('hidden');
                errorElement.textContent = '';
                
                // Remove error class from input
                const input = document.querySelector(`[name="${fieldName}"]`);
                if (input) {
                    input.classList.remove('border-red-300');
                }
            }
        },
        
        // Set loading state
        setLoadingState(isLoading, button) {
            if (isLoading) {
                button.disabled = true;
                button.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Menyimpan...
                `;
            } else {
                button.disabled = false;
                button.innerHTML = `
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Simpan Data
                `;
            }
        },
        
        // Show alert toast
        showAlert(type, title, message) {
            this.alertType = type;
            this.alertTitle = title;
            this.alertMessage = message;
            this.showAlertToast = true;
            
            // Auto hide after 5 seconds
            setTimeout(() => {
                this.closeAlertToast();
            }, 5000);
        },
        
        // Close alert toast
        closeAlertToast() {
            this.showAlertToast = false;
        }
    }));
});
</script>

@endsection
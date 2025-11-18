@extends('layouts.app')
@section('page_title', 'Tambah Calon Penerima')
@section('content')

<div class="space-y-6">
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
        <form method="POST" action="{{ route('surveyor.calon-penerima.store') }}" class="space-y-6">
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
                    @error('nama_kepala_keluarga')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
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
                    @error('no_kk')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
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
                    @error('id_pelanggan_pln')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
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
                    @error('no_hp')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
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
                @error('alamat')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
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
                    @error('rt')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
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
                    @error('rw')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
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
                    @error('kelurahan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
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
                    @error('kecamatan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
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
                    @error('user_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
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
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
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
                @error('keterangan')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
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

@endsection
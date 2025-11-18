@extends('layouts.app')
@section('page_title', 'Tambah Pengguna')
@section('content')

<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Tambah Pengguna Baru</h1>
            <p class="text-gray-500 mt-2">Tambahkan admin atau surveyor baru ke sistem</p>
        </div>
        <a href="{{ route('admin.user') }}" class="flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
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
            Pastikan data yang dimasukkan valid. Email akan digunakan untuk login dan notifikasi sistem. Password default akan dikirim ke email pengguna.
        </x-alert>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Form Card --}}
    <div class="bg-white rounded-lg shadow-md p-8">
    
        {{-- Divider --}}
            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi & Panduan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Info Box --}}
                    <div class="bg-pln-softblue rounded-lg p-4">
                        <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                            Hak Akses Role
                        </h4>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li class="flex items-start gap-2">
                                <span class="text-pln-lightblue font-bold">•</span>
                                <span><strong>Admin:</strong> Akses penuh ke semua fitur sistem</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-pln-lightblue font-bold">•</span>
                                <span><strong>Surveyor:</strong> Hanya dapat menginput data survey dan melihat laporan</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-pln-lightblue font-bold">•</span>
                                <span>Pastikan role sesuai dengan tugas pengguna</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Example Box --}}
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Contoh Pengisian
                        </h4>
                        <div class="space-y-2 text-xs text-gray-700">
                            <p><span class="font-semibold">Admin:</span> manager.area@pln.co.id</p>
                            <p><span class="font-semibold">Surveyor:</span> surveyor.jakarta@pln.co.id</p>
                            <p><span class="font-semibold">Status:</span> Aktif untuk pengguna baru</p>
                            <p><span class="font-semibold">Password:</span> Auto-generated & secure</p>
                        </div>
                    </div>
                </div>
            </div>
        <form method="POST" action="{{ route('register.user') }}" class="space-y-6">
            @csrf

            {{-- Form Row 1: Nama dan Email --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama Lengkap --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                        required
                    />
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Nama lengkap pengguna sistem</p>
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        placeholder="contoh@pln.co.id" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                        required
                    />
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Email aktif untuk login dan notifikasi</p>
                </div>
            </div>

            {{-- Form Row 2: Role dan Status --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Role --}}
                <div>
                    <label for="role" class="block text-sm font-semibold text-gray-700 mb-2">
                        Role <span class="text-red-500">*</span>
                    </label>
                    <select 
                        id="role" 
                        name="role" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                        required
                    >
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="surveyor" {{ old('role') == 'surveyor' ? 'selected' : '' }}>Surveyor</option>
                    </select>
                    @error('role')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Tentukan hak akses pengguna</p>
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Status Akun
                    </label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input 
                                type="checkbox" 
                                name="is_active" 
                                value="1" 
                                {{ old('is_active', true) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-pln-lightblue focus:ring-pln-lightblue"
                            >
                            <span class="ml-2 text-sm text-gray-600">Aktifkan akun setelah dibuat</span>
                        </label>
                        <p class="text-xs text-gray-500">Akun yang tidak aktif tidak dapat login</p>
                    </div>
                </div>
            </div>

            {{-- Password Section --}}
            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Pengaturan Password</h3>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <div>
                            <h4 class="font-semibold text-yellow-800">Informasi Password</h4>
                            <p class="text-sm text-yellow-700 mt-1">
                                Password akan digenerate secara otomatis dan dikirim ke email pengguna. 
                                Pengguna akan diminta untuk mengganti password pada login pertama.
                            </p>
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
                    Simpan Pengguna
                </button>
                <a 
                    href="{{ route('admin.user') }}" 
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
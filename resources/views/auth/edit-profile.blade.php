@extends('layouts.app')

@section('page_title', 'Profil Saya')

@section('content')

<div class="p-6 bg-gray-50 min-h-screen" x-data="{ 
    activeTab: 'profile',
    alertState: {
        show: false,
        type: 'success',
        title: '',
        message: ''
    },
    showAlert(type, title, message) {
        this.alertState = {
            show: true,
            type: type,
            title: title,
            message: message
        };
        setTimeout(() => {
            this.closeAlert();
        }, 5000);
    },
    closeAlert() {
        this.alertState.show = false;
    }
}" x-init="
    @if(session('success'))
        showAlert('success', 'Berhasil!', '{{ session('success') }}');
    @endif
    @if(session('error'))
        showAlert('danger', 'Gagal!', '{{ session('error') }}');
    @endif
">
    <div class="max-w-4xl mx-auto">
        
        {{-- Alert Messages --}}
        <div x-show="alertState.show" 
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform translate-y-2"
            x-transition:enter-end="opacity-100 transform translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform translate-y-0"
            x-transition:leave-end="opacity-0 transform translate-y-2"
            class="fixed top-4 right-4 z-[60] max-w-sm w-full mb-6">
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
                        <svg x-show="alertState.type === 'warning'" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                        <svg x-show="alertState.type === 'info'" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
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

        {{-- Profile Card --}}
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            
            {{-- Header Profile --}}
            <div class="bg-pln-darkblue p-8 text-white">
                <div class="flex items-center gap-6">
                    <div class="w-24 h-24 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center text-4xl font-bold shadow-lg">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold mb-1">{{ Auth::user()->name }}</h2>
                        <p class="text-pln-softblue text-sm capitalize">{{ Auth::user()->role }}</p>
                        <p class="text-white/80 text-sm mt-1">{{ Auth::user()->email }}</p>
                    </div>
                </div>
            </div>

            {{-- Tabs --}}
            <div class="border-b border-gray-200 bg-gray-50">
                <nav class="flex px-8 -mb-px">
                    <button 
                        @click="activeTab = 'profile'"
                        :class="activeTab === 'profile' ? 'border-pln-lightblue text-pln-darkblue' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-4 px-6 border-b-2 font-medium text-sm transition-colors duration-200">
                        Informasi Profil
                    </button>
                    <button 
                        @click="activeTab = 'password'"
                        :class="activeTab === 'password' ? 'border-pln-lightblue text-pln-darkblue' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-4 px-6 border-b-2 font-medium text-sm transition-colors duration-200">
                        Ubah Password
                    </button>
                </nav>
            </div>

            {{-- Tab Content --}}
            <div class="p-8">
                
                {{-- Profile Information Tab --}}
                <div x-show="activeTab === 'profile'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                    <form method="POST" action="{{ route('admin.profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            {{-- Name Field --}}
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nama Lengkap
                                </label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    value="{{ old('name', Auth::user()->name) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all duration-200 @error('name') border-red-500 @enderror"
                                    placeholder="Masukkan nama lengkap">
                                @error('name')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            {{-- Email Field --}}
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Email
                                </label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email', Auth::user()->email) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all duration-200 @error('email') border-red-500 @enderror"
                                    placeholder="nama@email.com">
                                @error('email')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            {{-- Role (Read Only) --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Role
                                </label>
                                <div class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-lg text-gray-600 capitalize">
                                    {{ Auth::user()->role }}
                                </div>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="mt-8 flex justify-end gap-3">
                            <button 
                                type="reset"
                                class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 font-medium">
                                Reset
                            </button>
                            <button 
                                type="submit"
                                class="px-6 py-3 bg-pln-lightblue text-white rounded-lg hover:bg-pln-darkblue hover:shadow-lg transition-all duration-200 font-medium">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Change Password Tab --}}
                <div x-show="activeTab === 'password'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0" style="display: none;">
                    <form method="POST" action="{{ route('admin.profile.update') }}" x-data="{ showCurrent: false, showNew: false, showConfirm: false }">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            {{-- Current Password --}}
                            <div>
                                <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Password Saat Ini
                                </label>
                                <div class="relative">
                                    <input 
                                        :type="showCurrent ? 'text' : 'password'"
                                        id="current_password" 
                                        name="current_password" 
                                        class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all duration-200 @error('current_password') border-red-500 @enderror"
                                        placeholder="Masukkan password saat ini">
                                    <button 
                                        type="button"
                                        @click="showCurrent = !showCurrent"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                        <svg x-show="!showCurrent" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <svg x-show="showCurrent" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                        </svg>
                                    </button>
                                </div>
                                @error('current_password')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            {{-- New Password --}}
                            <div>
                                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Password Baru
                                </label>
                                <div class="relative">
                                    <input 
                                        :type="showNew ? 'text' : 'password'"
                                        id="password" 
                                        name="password" 
                                        class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all duration-200 @error('password') border-red-500 @enderror"
                                        placeholder="Masukkan password baru (min. 8 karakter)">
                                    <button 
                                        type="button"
                                        @click="showNew = !showNew"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                        <svg x-show="!showNew" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <svg x-show="showNew" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            {{-- Confirm Password --}}
                            <div>
                                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Konfirmasi Password Baru
                                </label>
                                <div class="relative">
                                    <input 
                                        :type="showConfirm ? 'text' : 'password'"
                                        id="password_confirmation" 
                                        name="password_confirmation" 
                                        class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all duration-200"
                                        placeholder="Ulangi password baru">
                                    <button 
                                        type="button"
                                        @click="showConfirm = !showConfirm"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                        <svg x-show="!showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <svg x-show="showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Password Tips --}}
                            <div class="bg-pln-softblue border border-pln-lightblue/30 rounded-lg p-4">
                                <p class="text-sm text-pln-darkblue font-medium mb-2">Tips Password Aman:</p>
                                <ul class="text-sm text-gray-700 space-y-1 ml-4">
                                    <li class="flex items-start">
                                        <span class="text-pln-lightblue mr-2">•</span>
                                        Minimal 8 karakter
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-pln-lightblue mr-2">•</span>
                                        Gunakan kombinasi huruf besar dan kecil
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-pln-lightblue mr-2">•</span>
                                        Tambahkan angka dan simbol
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="mt-8 flex justify-end gap-3">
                            <button 
                                type="reset"
                                class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 font-medium">
                                Reset
                            </button>
                            <button 
                                type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg hover:shadow-lg transition-all duration-200 font-medium">
                                Ubah Password
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
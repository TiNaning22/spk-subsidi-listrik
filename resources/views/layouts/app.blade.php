<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistem Verifikasi Subsidi</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'pln-blue': '#00549E',
                        'pln-blue-dark': '#003E76',
                        'pln-red': '#E30613',
                    }
                }
            }
        }
    </script>
    
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/core@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .nav-link-active {
            @apply bg-pln-blue text-white;
        }
        .nav-link-default {
            @apply text-gray-300 hover:bg-pln-blue-dark hover:text-white;
        }
    </style>

</head>
<body class="bg-gray-100">

    <div x-data="{ sidebarOpen: false }" class="flex h-screen bg-gray-100">
        
        <aside 
            class="fixed inset-y-0 left-0 z-30 w-64 bg-gray-900 shadow-lg transform lg:transform-none lg:static lg:inset-auto"
            :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            @click.away="sidebarOpen = false">
            
            <div class="flex items-center justify-center h-16 bg-gray-800 shadow-md">
                <svg class="h-8 w-auto text-pln-blue" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                </svg>
                <span class="ml-2 text-white text-lg font-semibold">SPK Subsidi</span>
            </div>

            <nav class="py-4">

                @if(Auth::user()->role == 'admin')
                    <h3 class="px-4 py-2 text-xs text-gray-500 uppercase tracking-wider">Admin Panel</h3>
                    <a href="" 
                       class="flex items-center px-4 py-2 mt-2 text-sm font-medium rounded-lg mx-2 transition-colors duration-200
                              {{ request()->is('admin/dashboard*') ? 'nav-link-active' : 'nav-link-default' }}">
                        <span class="w-6 h-6 mr-3"> 🏠 </span>
                        Dashboard
                    </a>
                    <a href="" 
                       class="flex items-center px-4 py-2 mt-2 text-sm font-medium rounded-lg mx-2 transition-colors duration-200
                              {{ request()->is('admin/kriteria*') ? 'nav-link-active' : 'nav-link-default' }}">
                        <span class="w-6 h-6 mr-3"> ⚙️ </span>
                        Manajemen Kriteria
                    </a>
                    <a href="" 
                       class="flex items-center px-4 py-2 mt-2 text-sm font-medium rounded-lg mx-2 transition-colors duration-200
                              {{ request()->is('admin/perhitungan*') ? 'nav-link-active' : 'nav-link-default' }}">
                        <span class="w-6 h-6 mr-3"> 🧮 </span>
                        Proses Perhitungan
                    </a>
                    <a href="" 
                       class="flex items-center px-4 py-2 mt-2 text-sm font-medium rounded-lg mx-2 transition-colors duration-200
                              {{ request()->is('admin/users*') ? 'nav-link-active' : 'nav-link-default' }}">
                        <span class="w-6 h-6 mr-3"> 👥 </span>
                        Manajemen Pengguna
                    </a>

                @elseif(Auth::user()->role == 'surveyor')
                    {{-- === NAVIGASI SURVEYOR === --}}
                    <h3 class="px-4 py-2 text-xs text-gray-500 uppercase tracking-wider">Surveyor Panel</h3>
                    <a href="" 
                       class="flex items-center px-4 py-2 mt-2 text-sm font-medium rounded-lg mx-2 transition-colors duration-200
                              {{ request()->is('surveyor/dashboard*') ? 'nav-link-active' : 'nav-link-default' }}">
                        <span class="w-6 h-6 mr-3"> 🏠 </span>
                        Dashboard
                    </a>
                    <a href="" 
                       class="flex items-center px-4 py-2 mt-2 text-sm font-medium rounded-lg mx-2 transition-colors duration-200
                              {{ request()->is('surveyor/calon-penerima*') ? 'nav-link-active' : 'nav-link-default' }}">
                        <span class="w-6 h-6 mr-3"> 📝 </span>
                        Data Calon Penerima
                    </a>

                @elseif(Auth::user()->role == 'pimpinan')
                    {{-- === NAVIGASI PIMPINAN === --}}
                    <h3 class="px-4 py-2 text-xs text-gray-500 uppercase tracking-wider">Pimpinan Panel</h3>
                    <a href="" 
                       class="flex items-center px-4 py-2 mt-2 text-sm font-medium rounded-lg mx-2 transition-colors duration-200
                              {{ request()->is('pimpinan/dashboard*') ? 'nav-link-active' : 'nav-link-default' }}">
                        <span class="w-6 h-6 mr-3"> 🏠 </span>
                        Dashboard
                    </a>
                    <a href="" 
                       class="flex items-center px-4 py-2 mt-2 text-sm font-medium rounded-lg mx-2 transition-colors duration-200
                              {{ request()->is('pimpinan/laporan*') ? 'nav-link-active' : 'nav-link-default' }}">
                        <span class="w-6 h-6 mr-3"> 📊 </span>
                        Laporan Hasil Akhir
                    </a>
                @endif


            </nav>

            {{-- Tombol Logout di bawah --}}
            <div class="absolute bottom-0 w-full p-2">
                <form method="POST" action="">
                    @csrf
                    <button type="submit" 
                            class="flex items-center w-full px-4 py-2 text-sm font-medium rounded-lg text-gray-300 hover:bg-pln-red hover:text-white transition-colors duration-200">
                        <span class="w-6 h-6 mr-3"> 🚪 </span>
                        Keluar
                    </button>
                </form>
            </div>

        </aside>
        <div 
            class="fixed inset-0 z-20 bg-black opacity-50 lg:hidden" 
            :class="{'block': sidebarOpen, 'hidden': !sidebarOpen}"
            @click="sidebarOpen = false">
        </div>


        <div class="flex-1 flex flex-col overflow-hidden">
            
            <header class="flex items-center justify-between h-16 py-4 px-6 bg-white border-b border-gray-200 shadow-sm">
                
                {{-- Hamburger Menu (Mobile) --}}
                <div class="flex items-center">
                    <button 
                        @click.stop="sidebarOpen = !sidebarOpen" 
                        class="text-gray-500 focus:outline-none lg:hidden">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6H20M4 12H20M4 18H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>

                    {{-- Judul Halaman Dinamis --}}
                    <h1 class="text-2xl font-semibold text-gray-700 ml-2">
                        @yield('title', 'Dashboard')
                    </h1>
                </div>

                {{-- User Menu Dropdown --}}
                <div class="flex items-center" x-data="{ userMenuOpen: false }">
                    <button @click="userMenuOpen = !userMenuOpen" class="flex items-center focus:outline-none">
                        <span class="mr-2 text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                        {{-- Avatar Sederhana --}}
                        <div class="w-8 h-8 rounded-full bg-pln-blue text-white flex items-center justify-center text-xs font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <svg class="h-5 w-5 ml-1 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    {{-- Dropdown Menu --}}
                    <div 
                        x-show="userMenuOpen" 
                        @click.away="userMenuOpen = false" 
                        class="absolute right-4 top-16 w-48 bg-white rounded-md shadow-lg py-1 z-20"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        style="display: none;">
                        
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil Saya</a>
                        
                        {{-- Tombol Logout (untuk mobile/dropdown) --}}
                        <form method="POST" action="">
                            @csrf
                            <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </header>
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">
                <div class="container mx-auto px-6 py-8">
                    
                    {{-- Di sinilah konten dari halaman anak akan dimuat --}}
                    @yield('content')

                </div>
            </main>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // Ambil token dari localStorage
                const token = localStorage.getItem('auth_token');

                if (token) {
                    console.log('Auth token ditemukan:', token);

                    // Tambahkan token ke header semua request AJAX (jika kamu pakai fetch)
                    window.defaultHeaders = {
                        'Authorization': `Bearer ${token}`,
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    };
                } else {
                    console.warn('Tidak ada auth_token di localStorage');
                }
            });
        </script>

</body>
</html>
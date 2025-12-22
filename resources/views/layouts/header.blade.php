<header class="flex items-center justify-between h-16 py-4 px-6 bg-white border-b border-gray-200 shadow-sm">
    <div class="flex items-center gap-4">
        <button 
            @click.stop="sidebarOpen = !sidebarOpen" 
            class="text-gray-500 hover:text-gray-700 focus:outline-none lg:hidden transition-colors duration-200">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4 6H20M4 12H20M4 18H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </button>
        <h1 class="text-2xl font-bold text-gray-800">
            @yield('page_title', 'Dashboard')
        </h1>

        @if(isset($periodeAktif))
            <div class="ms-auto me-3">
                <span class="badge bg-primary fs-6">
                    <i class="fas fa-calendar-alt"></i>
                    Periode: {{ $periodeAktif->nama_periode }}
                    <small>({{ $periodeAktif->tanggal_mulai->format('d/m/Y') }} - {{ $periodeAktif->tanggal_selesai->format('d/m/Y') }})</small>
                </span>
            </div>
        @else
            <div class="ms-auto me-3">
                <span class="badge bg-danger fs-6">
                    <i class="fas fa-exclamation-triangle"></i>
                    Tidak Ada Periode Aktif
                </span>
            </div>
        @endif
    </div>

    {{-- Breadcrumb / Status Info (Optional) --}}
    <div class="hidden md:flex items-center gap-2 text-sm text-gray-500">
        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="1"></circle>
            <path d="M12 1v6m0 6v6"></path>
        </svg>
        <span>{{ now()->format('d M Y') }}</span>
    </div>

    {{-- User Menu --}}
    <div class="flex items-center" x-data="{ userMenuOpen: false }">
        <button @click="userMenuOpen = !userMenuOpen" 
                class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 transition-colors duration-200 focus:outline-none">
            {{-- User Avatar --}}
            {{-- <div class="w-8 h-8 rounded-full bg-gradient-to-br from-pln-lightblue to-pln-darkblue text-white flex items-center justify-center text-sm font-semibold shadow-sm">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div> --}}
            
            {{-- User Name --}}
            <span class="hidden sm:block text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
            
            {{-- Dropdown Icon --}}
            <svg class="h-4 w-4 text-gray-500 transition-transform duration-200" :class="{'rotate-180': userMenuOpen}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
        </button>

        {{-- Dropdown Menu --}}
        <div 
            x-show="userMenuOpen" 
            @click.away="userMenuOpen = false" 
            class="absolute right-6 top-16 w-56 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-20"
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 transform scale-95"
            x-transition:enter-end="opacity-100 transform scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="opacity-100 transform scale-100"
            x-transition:leave-end="opacity-0 transform scale-95"
            style="display: none;">
            
            {{-- User Info --}}
            <div class="px-4 py-3 border-b border-gray-200">
                <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
            </div>
            
            {{-- Menu Items --}}
            <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-4 py-2 border-b border-gray-200 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-150">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                Profil Saya
            </a>
            
            {{-- <a href="#" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-150 border-b border-gray-200">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="1"></circle>
                    <path d="M12 1v6m0 6v6M4.22 4.22l4.24 4.24m2.12 0l4.24-4.24M1 12h6m6 0h6m-9.78 9.78l4.24-4.24m2.12 0l4.24 4.24"></path>
                </svg>
                Pengaturan
            </a> --}}
            
            {{-- Logout Button --}}
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors duration-150">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </div>
</header>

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
    
    {{-- Logo Section --}}
    <div class="flex items-center justify-center h-16 bg-gray-800 shadow-md border-b border-gray-700">
        <svg class="h-8 w-auto text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
        </svg>
        <span class="ml-2 text-white text-lg font-semibold">SPK Subsidi</span>
    </div>

    {{-- Navigation --}}
    <nav class="py-4 px-2">
        @if(Auth::user()->role == 'admin')
            {{-- Admin Navigation --}}
            <div class="mb-6">
                <h3 class="px-4 py-2 text-xs text-gray-400 uppercase tracking-wider font-semibold">Admin Panel</h3>
                
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center px-4 py-2.5 mt-2 text-sm font-medium rounded-lg mx-1 transition-all duration-200
                          {{ request()->is('admin/dashboard*') ? 'bg-pln-lightblue text-white shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    Dashboard
                </a>

                <a href="" 
                   class="flex items-center px-4 py-2.5 mt-2 text-sm font-medium rounded-lg mx-1 transition-all duration-200
                          {{ request()->is('admin/kriteria*') ? 'bg-pln-lightblue text-white shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"></path>
                    </svg>
                    Manajemen Kriteria
                </a>

                <a href="" 
                   class="flex items-center px-4 py-2.5 mt-2 text-sm font-medium rounded-lg mx-1 transition-all duration-200
                          {{ request()->is('admin/perhitungan*') ? 'bg-pln-lightblue text-white shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                        <path d="M9 7v10M15 7v10"></path>
                    </svg>
                    Proses Perhitungan
                </a>

                <a href="" 
                   class="flex items-center px-4 py-2.5 mt-2 text-sm font-medium rounded-lg mx-1 transition-all duration-200
                          {{ request()->is('admin/users*') ? 'bg-pln-lightblue text-white shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    Manajemen Pengguna
                </a>

                <a href="" 
                   class="flex items-center px-4 py-2.5 mt-2 text-sm font-medium rounded-lg mx-1 transition-all duration-200
                          {{ request()->is('laporan*') ? 'bg-pln-lightblue text-white shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <polyline points="19 12 12 19 5 12"></polyline>
                    </svg>
                    Laporan Hasil Akhir
                </a>
            </div>

        @elseif(Auth::user()->role == 'surveyor')
            {{-- Surveyor Navigation --}}
            <div class="mb-6">
                <h3 class="px-4 py-2 text-xs text-gray-400 uppercase tracking-wider font-semibold">Surveyor Panel</h3>
                
                <a href="{{ route('surveyor.dashboard') }}" 
                   class="flex items-center px-4 py-2.5 mt-2 text-sm font-medium rounded-lg mx-1 transition-all duration-200
                          {{ request()->is('surveyor/dashboard*') ? 'bg-pln-lightblue text-white shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    Dashboard
                </a>

                <a href="" 
                   class="flex items-center px-4 py-2.5 mt-2 text-sm font-medium rounded-lg mx-1 transition-all duration-200
                          {{ request()->is('surveyor/calon-penerima*') ? 'bg-pln-lightblue text-white shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    Data Calon Penerima
                </a>

                <a href="" 
                   class="flex items-center px-4 py-2.5 mt-2 text-sm font-medium rounded-lg mx-1 transition-all duration-200
                          {{ request()->is('laporan*') ? 'bg-pln-lightblue text-white shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <polyline points="19 12 12 19 5 12"></polyline>
                    </svg>
                    Laporan Hasil Akhir
                </a>
            </div>
        @endif
    </nav>

    {{-- Logout Section --}}
    <div class="absolute bottom-0 w-full p-2 border-t border-gray-700 bg-gray-800">
        <form method="POST" action="">
            @csrf
            <button type="submit" 
                    class="flex items-center w-full px-4 py-2.5 text-sm font-medium rounded-lg text-gray-300 hover:bg-red-600 hover:text-white transition-all duration-200">
                <svg class="w-5 h-5 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                Keluar
            </button>
        </form>
    </div>
</aside>

{{-- Overlay untuk mobile --}}
<div 
    class="fixed inset-0 z-20 bg-black opacity-50 lg:hidden" 
    :class="{'block': sidebarOpen, 'hidden': !sidebarOpen}"
    @click="sidebarOpen = false">
</div>

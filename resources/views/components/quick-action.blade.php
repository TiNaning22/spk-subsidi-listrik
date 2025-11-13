{{-- 
    Component: Quick Action Card
    Komponen untuk menampilkan aksi cepat dalam dashboard
    Props:
    - href: string (URL link)
    - title: string (judul aksi)
    - subtitle: string (deskripsi singkat)
    - icon: string (SVG icon)
    - iconBg: string (class background icon)
    - iconColor: string (class warna icon)
    - badge: string|null (badge notification)
    - badgeBg: string (class background badge)
--}}

@props([
    'href' => '#',
    'title' => 'Aksi',
    'subtitle' => 'Deskripsi',
    'icon' => null,
    'iconBg' => 'bg-blue-100',
    'iconColor' => 'text-blue-600',
    'badge' => null,
    'badgeBg' => 'bg-red-600'
])

<a href="{{ $href }}" class="group flex items-center gap-3 p-3 rounded-lg hover:bg-pln-softblue transition-colors duration-200 border border-transparent hover:border-pln-lightblue relative">
    @if($icon)
        <div class="w-10 h-10 {{ $iconBg }} rounded-lg flex items-center justify-center flex-shrink-0 group-hover:{{ str_replace('bg-', 'group-hover:bg-', $iconBg) }} transition-colors">
            {!! $icon !!}
        </div>
    @endif
    
    <div class="flex-1 min-w-0">
        <p class="text-sm font-medium text-gray-800 group-hover:text-pln-darkblue">{{ $title }}</p>
        <p class="text-xs text-gray-500 truncate">{{ $subtitle }}</p>
    </div>

    @if($badge)
        <span class="inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1 {{ $badgeBg }} rounded-full group-hover:translate-x-0 transition-transform">
            {{ $badge }}
        </span>
    @else
        <svg class="w-4 h-4 text-gray-400 group-hover:text-pln-lightblue transition-colors flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
    @endif
</a>

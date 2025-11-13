{{-- 
    Component: Alert Box
    Alert component untuk berbagai jenis pesan
    Props:
    - type: string (info | success | warning | danger)
    - title: string (judul alert)
    - dismissible: boolean (bisa ditutup)
    - icon: string|null (custom icon)
--}}

@props([
    'type' => 'info',
    'title' => 'Alert',
    'dismissible' => false,
    'icon' => null
])

@php
    $typeConfig = [
        'info' => [
            'bg' => 'bg-blue-50',
            'border' => 'border-blue-200',
            'icon_bg' => 'bg-blue-100',
            'icon_color' => 'text-blue-600',
            'text' => 'text-blue-800',
            'icon' => '<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>'
        ],
        'success' => [
            'bg' => 'bg-green-50',
            'border' => 'border-green-200',
            'icon_bg' => 'bg-green-100',
            'icon_color' => 'text-green-600',
            'text' => 'text-green-800',
            'icon' => '<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>'
        ],
        'warning' => [
            'bg' => 'bg-amber-50',
            'border' => 'border-amber-200',
            'icon_bg' => 'bg-amber-100',
            'icon_color' => 'text-amber-600',
            'text' => 'text-amber-800',
            'icon' => '<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3.05h16.94a2 2 0 0 0 1.71-3.05L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>'
        ],
        'danger' => [
            'bg' => 'bg-red-50',
            'border' => 'border-red-200',
            'icon_bg' => 'bg-red-100',
            'icon_color' => 'text-red-600',
            'text' => 'text-red-800',
            'icon' => '<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>'
        ]
    ];
    
    $config = $typeConfig[$type] ?? $typeConfig['info'];
@endphp

<div x-data="{ show: true }" x-show="show" class="rounded-lg border {{ $config['border'] }} {{ $config['bg'] }} p-4">
    <div class="flex gap-4">
        {{-- Icon --}}
        <div class="w-10 h-10 {{ $config['icon_bg'] }} rounded-lg flex items-center justify-center flex-shrink-0 {{ $config['icon_color'] }}">
            {!! $icon ?? $config['icon'] !!}
        </div>

        {{-- Content --}}
        <div class="flex-1">
            @if($title)
                <p class="font-semibold {{ $config['text'] }}">{{ $title }}</p>
            @endif
            <div class="{{ $config['text'] }} text-sm mt-1">
                {{ $slot }}
            </div>
        </div>

        {{-- Close Button --}}
        @if($dismissible)
            <button @click="show = false" class="flex-shrink-0 {{ $config['icon_color'] }} hover:opacity-70 transition-opacity">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        @endif
    </div>
</div>

@props([
    'title' => 'Statistik',
    'value' => '0',
    'subtitle' => 'Informasi',
    'trend' => null,
    'trendType' => 'success',
    'bgColor' => 'bg-blue-100',
    'borderColor' => 'border-pln-lightblue',
    'icon' => null
])

<div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 p-6 border-l-4 {{ $borderColor }}">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-gray-500 text-sm font-medium">{{ $title }}</p>
            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $value }}</p>
            @if($subtitle)
                <p class="text-xs mt-1 
                    @if($trendType === 'success') text-green-600
                    @elseif($trendType === 'danger') text-red-600
                    @elseif($trendType === 'warning') text-amber-600
                    @else text-gray-500
                    @endif">
                    {{ $trend ?? $subtitle }}
                </p>
            @endif
        </div>
        @if($icon)
            <div class="{{ $bgColor }} p-3 rounded-lg">
                {!! $icon !!}
            </div>
        @endif
    </div>
</div>

{{-- 
    Component: Bar Chart
    Simple bar chart component dengan Alpine.js
    Props:
    - title: string
    - subtitle: string
    - data: array of objects dengan keys: label, percentage, class
--}}

@props([
    'title' => 'Chart',
    'subtitle' => 'Data Visualization',
    'data' => [],
    'height' => '16rem'
])

<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-4">
        <h3 class="text-lg font-semibold text-gray-800">{{ $title }}</h3>
        @if($subtitle)
            <p class="text-sm text-gray-500 mt-1">{{ $subtitle }}</p>
        @endif
    </div>

    <div x-data="barChartData()" class="space-y-4">
        <div class="flex items-end justify-around {{ $height }} bg-gray-50 rounded-lg p-4">
            <template x-for="(item, index) in data" :key="index">
                <div class="flex flex-col items-center gap-2">
                    <div 
                        :style="`height: ${item.percentage}%`"
                        class="w-12 rounded-t-lg shadow-md transition-all duration-300 hover:shadow-lg"
                        :class="item.class"
                        @mouseenter="item.hovered = true"
                        @mouseleave="item.hovered = false">
                        <div x-show="item.hovered" class="text-center text-white text-xs font-bold mt-1">
                            <span x-text="item.percentage + '%'"></span>
                        </div>
                    </div>
                    <span class="text-xs font-medium text-gray-600 text-center" x-text="item.label"></span>
                </div>
            </template>
        </div>

        {{-- Slot untuk legend --}}
        <div class="pt-4 border-t">
            {{ $slot }}
        </div>
    </div>
</div>

<script>
    function barChartData() {
        return {
            data: @json($data)
        }
    }
</script>

@props([
    'number' => null,
    'title' => '',
    'description' => '',
    'icon' => null
])

<div class="flex flex-col sm:flex-row items-start p-4 bg-blue-50 rounded-lg border border-blue-100">
    @if($number || $icon)
        <div class="flex-shrink-0 w-6 h-6 bg-[#045257] text-white rounded-full flex items-center justify-center text-sm mb-2 sm:mb-0 sm:mr-3 mt-0.5">
            @if($number){{ $number }}@endif
            @if($icon){!! $icon !!}@endif
        </div>
    @endif
    <div class="flex-1 min-w-0">
        <h4 class="font-semibold text-[#045257] text-base sm:text-lg">{{ $title }}</h4>
        <p class="text-gray-600 text-sm sm:text-base mt-1">{{ $description }}</p>
    </div>
</div>
<!-- resources\views\knowledge-base\website\[partials]\card.blade.php -->
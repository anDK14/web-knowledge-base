@props([
    'number' => null,
    'title' => '',
    'description' => '',
    'icon' => null
])

<div class="flex items-start p-4 bg-blue-50 rounded-lg border border-blue-100">
    @if($number)
        <div class="flex-shrink-0 w-6 h-6 bg-[#045257] text-white rounded-full flex items-center justify-center text-sm mr-3 mt-0.5">
            {{ $number }}
        </div>
    @endif
    @if($icon)
        <div class="flex-shrink-0 w-6 h-6 bg-[#045257] text-white rounded-full flex items-center justify-center text-sm mr-3 mt-0.5">
            {!! $icon !!}
        </div>
    @endif
    <div>
        <h4 class="font-semibold text-[#045257]">{{ $title }}</h4>
        <p class="text-gray-600 text-sm mt-1">{{ $description }}</p>
    </div>
</div>
<!-- resources\views\knowledge-base\website\[partials]\card.blade.php -->
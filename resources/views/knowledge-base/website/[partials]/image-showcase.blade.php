@props([
    'title' => '',
    'imageSrc' => '',
    'imageAlt' => '',
    'description' => ''
])

<div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
    <div class="flex items-center mb-4">
        <div class="w-3 h-3 bg-[#045257] rounded-full mr-2"></div>
        <h4 class="font-semibold text-[#045257]">{{ $title }}</h4>
    </div>
    <div class="bg-gray-50 p-4 rounded-lg border-2 border-dashed border-gray-200">
        @if($imageSrc)
            <img src="{{ asset($imageSrc) }}" 
                 alt="{{ $imageAlt }}" 
                 class="w-full h-auto rounded-lg shadow-sm">
        @else
            <div class="text-center py-8">
                <div class="w-12 h-12 bg-[#045257]/10 rounded-full flex items-center justify-center mx-auto mb-2">
                    <svg class="w-6 h-6 text-[#045257]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500">Gambar tidak tersedia</p>
            </div>
        @endif
        @if($description)
            <p class="text-center text-sm text-gray-500 mt-2">{{ $description }}</p>
        @endif
    </div>
</div>
<!-- resources\views\knowledge-base\website\[partials]\image-showcase.blade.php -->
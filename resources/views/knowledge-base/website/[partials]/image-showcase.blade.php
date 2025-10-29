@props([
    'title' => '',
    'imageSrc' => '',
    'imageAlt' => '',
    'description' => ''
])

<div class="bg-white rounded-lg sm:rounded-xl border border-gray-200 p-4 sm:p-5 lg:p-6 shadow-sm">
    <!-- Header Section -->
    <div class="flex items-center mb-3 sm:mb-4">
        <div class="w-2 h-2 sm:w-3 sm:h-3 bg-[#045257] rounded-full mr-2 sm:mr-3 flex-shrink-0"></div>
        <h4 class="font-semibold text-[#045257] text-sm sm:text-base lg:text-lg break-words leading-tight">{{ $title }}</h4>
    </div>

    <!-- Image/Content Section -->
    <div class="bg-gray-50 p-3 sm:p-4 lg:p-5 rounded-lg sm:rounded-xl border-2 border-dashed border-gray-200">
        @if($imageSrc)
            <div class="relative overflow-hidden rounded-lg">
                <img src="{{ asset($imageSrc) }}" 
                     alt="{{ $imageAlt }}" 
                     class="w-full h-auto max-w-full object-contain rounded-lg shadow-sm transition-transform duration-300 hover:scale-105"
                     loading="lazy"
                     decoding="async">
            </div>
        @else
            <!-- Fallback Content -->
            <div class="text-center py-6 sm:py-8 lg:py-10">
                <div class="w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 bg-[#045257]/10 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 lg:w-7 lg:h-7 text-[#045257]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-xs sm:text-sm text-gray-500 px-2">Gambar tidak tersedia</p>
            </div>
        @endif

        <!-- Description -->
        @if($description)
            <p class="text-center text-xs sm:text-sm text-gray-500 mt-2 sm:mt-3 lg:mt-4 px-2 sm:px-0 leading-relaxed">
                {{ $description }}
            </p>
        @endif
    </div>
</div>
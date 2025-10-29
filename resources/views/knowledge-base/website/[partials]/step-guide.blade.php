@props([
    'number' => 1,
    'title' => '',
    'steps' => []
])

<div class="bg-white rounded-lg sm:rounded-xl border border-gray-200 p-4 sm:p-5 lg:p-6 shadow-sm">
    <!-- Header Section -->
    <div class="flex items-start sm:items-center mb-4 sm:mb-5 lg:mb-6">
        <div class="w-7 h-7 sm:w-8 sm:h-8 lg:w-9 lg:h-9 bg-[#045257] text-white rounded-full flex items-center justify-center font-semibold text-xs sm:text-sm flex-shrink-0 mr-3 sm:mr-4 mt-0.5 sm:mt-0">
            {{ $number }}
        </div>
        <h4 class="text-base sm:text-lg lg:text-xl font-semibold text-[#045257] leading-tight break-words flex-1">
            {{ $title }}
        </h4>
    </div>

    <!-- Steps List -->
    <ol class="space-y-3 sm:space-y-4 ml-0 sm:ml-11">
        @foreach($steps as $index => $step)
            <li class="flex items-start">
                <!-- Step Number -->
                <span class="flex-shrink-0 w-5 h-5 sm:w-6 sm:h-6 bg-blue-100 text-[#000000] rounded-full flex items-center justify-center text-xs sm:text-sm font-medium mr-3 sm:mr-4 mt-0.5 sm:mt-1">
                    {{ $index + 1 }}
                </span>
                
                <!-- Step Content -->
                <div class="text-gray-700 flex-1 min-w-0">
                    @if(is_array($step) && isset($step['main']))
                        <!-- Step dengan sub-items -->
                        <div class="mb-2 sm:mb-3 text-sm sm:text-base leading-relaxed font-medium text-gray-800">
                            {{ $step['main'] }}
                        </div>
                        @if(isset($step['sub']) && is_array($step['sub']))
                            <ul class="space-y-2 sm:space-y-3 ml-2 sm:ml-4">
                                @foreach($step['sub'] as $subStep)
                                    <li class="flex items-start">
                                        <span class="text-gray-500 mr-2 sm:mr-3 mt-1.5 sm:mt-1.5 text-xs sm:text-sm flex-shrink-0">•</span>
                                        <span class="text-gray-600 text-sm sm:text-base leading-relaxed flex-1">
                                            {{ $subStep }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    @else
                        <!-- Step biasa (string) -->
                        <span class="text-sm sm:text-base leading-relaxed text-gray-700">
                            {{ $step }}
                        </span>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</div>
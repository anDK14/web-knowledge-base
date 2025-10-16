@props([
    'number' => 1,
    'title' => '',
    'steps' => []
])

<div class="bg-white rounded-lg border border-gray-200 p-6">
    <div class="flex items-center mb-4">
        <div class="w-8 h-8 bg-[#045257] text-white rounded-full flex items-center justify-center font-semibold text-sm mr-3">
            {{ $number }}
        </div>
        <h4 class="text-lg font-semibold text-[#045257]">{{ $title }}</h4>
    </div>
    <ol class="space-y-3 ml-11">
        @foreach($steps as $index => $step)
            <li class="flex items-start">
                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-[#000000] rounded-full flex items-center justify-center text-sm font-medium mr-3 mt-0.5">
                    {{ $index + 1 }}
                </span>
                <div class="text-gray-700 flex-1">
                    @if(is_array($step) && isset($step['main']))
                        <!-- Step dengan sub-items -->
                        <div class="mb-2">{{ $step['main'] }}</div>
                        @if(isset($step['sub']) && is_array($step['sub']))
                            <ul class="space-y-2 ml-4">
                                @foreach($step['sub'] as $subStep)
                                    <li class="flex items-start">
                                        <span class="text-gray-500 mr-2 mt-1">•</span>
                                        <span class="text-gray-600">{{ $subStep }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    @else
                        <!-- Step biasa (string) -->
                        {{ $step }}
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</div>
<!-- resources\views\knowledge-base\website\[partials]\step-guide.blade.php -->
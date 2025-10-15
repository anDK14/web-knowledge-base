@props([
    'number' => 1,
    'title' => '',
    'steps' => []
])

<div class="bg-white rounded-lg border border-gray-200 p-6">
    <div class="flex items-center mb-4">
        <div class="w-8 h-8 bg-[#FC9E49] text-white rounded-full flex items-center justify-center font-semibold text-sm mr-3">
            {{ $number }}
        </div>
        <h4 class="text-lg font-semibold text-[#FC9E49]">{{ $title }}</h4>
    </div>
    <ol class="space-y-3 ml-11">
        @foreach($steps as $index => $step)
            <li class="flex items-start">
                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-[#000000] rounded-full flex items-center justify-center text-sm font-medium mr-3 mt-0.5">
                    {{ $index + 1 }}
                </span>
                <span class="text-gray-700">{{ $step }}</span>
            </li>
        @endforeach
    </ol>
</div>
@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-4 sm:space-y-6">
    <div class="grid gap-3 sm:gap-4 lg:gap-6">
        @forelse($fiturUtama as $index => $fitur)
            @include('knowledge-base.website.[partials].card', [
                'number' => $index + 1,
                'title' => $fitur->title,
                'description' => $fitur->description
            ])
        @empty
            <div class="text-center py-6 sm:py-8 text-gray-500 text-sm sm:text-base">
                Konten fitur utama belum tersedia
            </div>
        @endforelse
    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-6 sm:space-y-8">
    @forelse($panduanLangkah as $index => $panduan)
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => $index + 1,
            'title' => $panduan->title,
            'steps' => $panduan->getProcessedSteps()
        ])
    @empty
        <div class="text-center py-6 sm:py-8 text-gray-500 text-sm sm:text-base">
            Panduan langkah belum tersedia
        </div>
    @endforelse
</div>
@endsection

@section('contoh-tampilan')
<div class="space-y-4 sm:space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6">
        @forelse($contohTampilan as $contoh)
            <a href="{{ $contoh->getImageUrl() }}" data-fancybox="gallery" data-caption="{{ $contoh->title }}" class="block transform transition-transform duration-300 hover:scale-105">
                @include('knowledge-base.website.[partials].image-showcase', [
                    'title' => $contoh->title,
                    'imageSrc' => $contoh->getImageUrl(),
                    'imageAlt' => $contoh->getImageAlt(),
                    'description' => $contoh->getImageDescription()
                ])
            </a>
        @empty
            <div class="col-span-full text-center py-6 sm:py-8 text-gray-500 text-sm sm:text-base">
                Contoh tampilan belum tersedia
            </div>
        @endforelse
    </div>
</div>
@endsection

@if($tipBox)
    @section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg sm:rounded-xl p-3 sm:p-4">
        <h4 class="font-semibold text-blue-800 mb-2 text-sm sm:text-base">{{ $tipBox->title }}</h4>
        <ul class="text-blue-700 space-y-1 sm:space-y-2 text-xs sm:text-sm">
            @foreach($tipBox->getTipBoxContent() as $tip)
                <li class="flex items-start">
                    <span class="text-blue-500 mr-2 mt-0.5 flex-shrink-0">•</span>
                    <span class="flex-1 leading-relaxed">{{ $tip }}</span>
                </li>
            @endforeach
        </ul>
    </div>
    @endsection
@endif
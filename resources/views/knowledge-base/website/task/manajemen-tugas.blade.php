@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">
        @forelse($fiturUtama as $index => $fitur)
            @include('knowledge-base.website.[partials].card', [
                'number' => $index + 1,
                'title' => $fitur->title,
                'description' => $fitur->description
            ])
        @empty
            <div class="text-center py-8 text-gray-500">
                Konten fitur utama belum tersedia
            </div>
        @endforelse
    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">
    @forelse($panduanLangkah as $index => $panduan)
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => $index + 1,
            'title' => $panduan->title,
            'steps' => $panduan->getProcessedSteps()
        ])
    @empty
        <div class="text-center py-8 text-gray-500">
            Panduan langkah belum tersedia
        </div>
    @endforelse
</div>
@endsection
@section('contoh-tampilan')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($contohTampilan as $contoh)
            <a href="{{ $contoh->getImageUrl() }}" target="_blank" class="block">
                @include('knowledge-base.website.[partials].image-showcase', [
                    'title' => $contoh->title,
                    'imageSrc' => $contoh->getImageUrl(),
                    'imageAlt' => $contoh->getImageAlt(),
                    'description' => $contoh->getImageDescription()
                ])
            </a>
        @empty
            <div class="text-center py-8 text-gray-500">
                Contoh tampilan belum tersedia
            </div>
        @endforelse
    </div>
</div>
@endsection

@if($tipBox)
    @section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">{{ $tipBox->title }}</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            @foreach($tipBox->getTipBoxContent() as $tip)
                <li>{{ $tip }}</li>
            @endforeach
        </ul>
    </div>
    @endsection
@endif
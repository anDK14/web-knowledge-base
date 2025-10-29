@extends('layouts.app')

@section('content')
    <section class="mb-6 md:mb-8 px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 mb-4 md:mb-6">
            <div class="flex-1">
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-2 md:mb-3">{{ $module->name }}</h1>
                <p class="text-gray-600 text-sm sm:text-base">{{ $module->description }}</p>
            </div>
            <span class="bg-[#FC9E49] text-white text-xs sm:text-sm px-3 py-2 rounded-full self-start sm:self-auto">
                {{ $processedFeatures->count() }} Fitur
            </span>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 px-4 sm:px-6">
        @foreach($processedFeatures as $item)
            <a href="{{ url("/mobile/{$moduleSlug}/{$item['slug']}") }}" 
               class="bg-white p-4 sm:p-6 rounded-xl shadow hover:shadow-lg transition border-l-4 border-[#FC9E49] group h-full flex flex-col">
                <div class="flex justify-between items-start mb-3 sm:mb-4">
                    <div>
                        <span class="inline-block bg-[#FC9E49]/0 text-[#FC9E49] font-bold text-xs px-2 py-1 rounded-lg border border-[#FC9E49]/20">
                            Mobile Karyawan
                        </span>
                    </div>
                    <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        {{ $item['feature']->view_count }}
                    </span>
                </div>
                
                <h3 class="text-base sm:text-lg font-bold text-gray-800 group-hover:text-[#FC9E49] transition-colors mb-2 sm:mb-3 flex-grow">
                    {{ $item['feature']->name }}
                </h3>
                
                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 sm:mb-6 flex-grow">
                    {{ Str::limit($item['feature']->description, 100) }}
                </p>
                
                <div class="flex items-center text-[#FC9E49] text-xs sm:text-sm font-medium mt-auto">
                    <span>Buka panduan</span>
                    <svg class="w-3 h-3 sm:w-4 sm:h-4 ml-1 transform group-hover:translate-x-1 transition-transform" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>
        @endforeach

        @if($processedFeatures->isEmpty())
            <div class="col-span-1 lg:col-span-2 text-center py-8 sm:py-12">
                <p class="text-gray-500 text-base sm:text-lg">Belum ada fitur untuk modul ini.</p>
            </div>
        @endif
    </div>

    <div class="mt-8 md:mt-10 px-4 sm:px-6">
        <a href="{{ url('/mobile') }}" class="inline-flex items-center text-[#FC9E49] hover:text-[#e08a3a] hover:underline text-sm sm:text-base transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Modul Mobile
        </a>
    </div>
@endsection
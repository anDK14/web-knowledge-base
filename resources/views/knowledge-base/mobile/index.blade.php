@extends('layouts.app')

@section('content')
    <section class="text-center mb-8 md:mb-12 px-4 sm:px-6">
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-3 md:mb-4">Panduan Aplikasi Mobile Karyawan</h1>
        <p class="text-gray-600 max-w-2xl mx-auto text-sm sm:text-base px-4">
            Panduan lengkap untuk karyawan dalam menggunakan fitur-fitur aplikasi mobile KelolaHR.
        </p>
    </section>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 px-4 sm:px-6">
        @foreach($processedModules as $item)
            <a href="{{ url("/mobile/{$item['slug']}") }}" 
               class="bg-white p-4 sm:p-6 rounded-xl shadow hover:shadow-lg transition border-l-4 border-[#FC9E49] group h-full flex flex-col">
                <div class="flex justify-between items-start mb-3 sm:mb-4">
                    <div>
                        <span class="inline-block bg-[#FC9E49]/0 text-[#FC9E49] font-bold text-xs px-2 py-1 rounded-lg border border-[#FC9E49]/20">
                            Mobile Karyawan
                        </span>
                    </div>
                    <span class="bg-[#FC9E49] text-white text-xs sm:text-sm px-2 sm:px-3 py-1 rounded-full">
                        {{ $item['features_count'] }} Fitur
                    </span>
                </div>
                
                <h3 class="text-base sm:text-lg font-bold text-gray-800 group-hover:text-[#FC9E49] transition-colors mb-2 sm:mb-3 flex-grow">
                    {{ $item['display_name'] }}
                </h3>
                
                <p class="text-xs sm:text-sm text-gray-600 mb-4 sm:mb-6 leading-relaxed flex-grow">
                    {{ $item['module']->description }}
                </p>
                
                <div class="flex items-center text-[#FC9E49] text-xs sm:text-sm font-medium mt-auto">
                    <span>Lihat panduan</span>
                    <svg class="w-3 h-3 sm:w-4 sm:h-4 ml-1 transform group-hover:translate-x-1 transition-transform" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-8 md:mt-10 px-4 sm:px-6">
        <a href="{{ url('/') }}" class="inline-flex items-center text-[#FC9E49] hover:text-[#e58e42] hover:underline text-sm sm:text-base transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Beranda
        </a>
    </div>
@endsection
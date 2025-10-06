@extends('layouts.app')

@section('content')
    <section class="text-center mb-12">
        <h1 class="text-3xl font-bold mb-4">Panduan Website KelolaHR</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Panduan lengkap untuk Admin dan HR dalam mengelola sistem KelolaHR melalui website.
        </p>
    </section>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($processedModules as $item)
            <a href="{{ url("/website/{$item['slug']}") }}" 
               class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition border-l-4 border-[#045257] group">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-block bg-[#045257]/0 text-[#045257] font-bold text-xs px-2 py-1 rounded-lg border border-[#045257]/20">
                            KelolaHR
                        </span>
                    </div>
                    <span class="bg-[#045257] text-white text-xs w-8 h-8 rounded-full flex items-center justify-center">
                        {{ $item['submodules_count'] }}
                    </span>
                </div>
                <h3 class="text-lg font-bold text-gray-800 group-hover:text-[#045257] transition-colors">
                    {{ $item['display_name'] }}
                </h3>
                <p class="text-sm text-gray-600 mt-2">{{ $item['module']->description }}</p>
                <div class="mt-4 flex items-center text-[#045257] text-sm font-medium">
                    <span>Lihat panduan</span>
                    <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-10">
        <a href="{{ url('/') }}" class="text-[#045257] hover:underline">← Kembali ke Beranda</a>
    </div>
@endsection
<!-- resources\views\knowledge-base\website\index.blade.php -->
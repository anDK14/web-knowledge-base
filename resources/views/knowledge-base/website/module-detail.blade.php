@extends('layouts.app')

@section('content')
    <section class="mb-8">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-3xl font-bold mb-2">{{ $module->name }}</h1>
                <p class="text-gray-600">{{ $module->description }}</p>
            </div>
            <span class="bg-[#045257] text-white text-sm px-3 py-1 rounded-full">
                {{ $processedSubmodules->count() }} Sub-Modul
            </span>
        </div>
    </section>

    <div class="grid md:grid-cols-2 gap-6">
        @foreach($processedSubmodules as $item)
            <a href="{{ url("/website/{$moduleSlug}/{$item['slug']}") }}" 
               class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition border-l-4 border-[#045257] group">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-block bg-[#045257]/0 text-[#045257] font-bold text-xs px-2 py-1 rounded-lg border border-[#045257]/20">
                            KelolaHR
                        </span>
                    </div>
                    <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">
                        {{ $item['submodule']->view_count }}
                    </span>
                </div>
                
                <h3 class="text-lg font-bold text-gray-800 group-hover:text-[#045257] transition-colors">
                    {{ $item['submodule']->name }}
                </h3>
                
                <p class="text-sm text-gray-600 mt-2 leading-relaxed">
                    {{ Str::limit($item['submodule']->description, 100) }}
                </p>
                
                <div class="mt-4 flex items-center text-[#045257] text-sm font-medium">
                    <span>Buka panduan</span>
                    <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>
        @endforeach

        @if($processedSubmodules->isEmpty())
            <div class="col-span-2 text-center py-8">
                <p class="text-gray-500 text-lg">Belum ada submodule untuk modul ini.</p>
            </div>
        @endif
    </div>

    <div class="mt-10">
        <a href="{{ url('/website') }}" class="text-[#045257] hover:underline">← Kembali ke Daftar Modul</a>
    </div>
@endsection
<!-- resources\views\knowledge-base\website\module-detail.blade.php -->
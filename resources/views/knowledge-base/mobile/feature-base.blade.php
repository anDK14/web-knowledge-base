@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-6">
                <!-- Breadcrumb -->
                <nav class="flex mb-4" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-sm">
                        <li>
                            <a href="{{ route('knowledge-base.mobile.index') }}" class="text-gray-500 hover:text-gray-700">
                                Mobile Knowledge Base
                            </a>
                        </li>
                        <li class="flex items-center">
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <a href="{{ route('kb.mobile.module.detail', $moduleSlug) }}" 
                               class="ml-2 text-gray-500 hover:text-gray-700">
                                {{ $module->name }}
                            </a>
                        </li>
                        <li class="flex items-center">
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="ml-2 text-gray-900 font-medium">{{ $feature->name }}</span>
                        </li>
                    </ol>
                </nav>

                <!-- Judul dan Deskripsi -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $feature->name }}</h1>
                    <p class="text-lg text-gray-600">{{ $feature->description ?? 'Deskripsi tidak tersedia' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Navigasi -->
            <div class="lg:w-1/4">
                <div class="bg-white rounded-lg border border-gray-200 sticky top-8">
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="font-semibold text-gray-900">Navigasi</h3>
                    </div>
                    <nav class="p-4">
                        <ul class="space-y-2">
                            <li>
                                <a href="#fitur-utama" class="block py-2 px-3 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                    Fitur Utama
                                </a>
                            </li>
                            <li>
                                <a href="#panduan-langkah" class="block py-2 px-3 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                    Panduan Langkah
                                </a>
                            </li>
                            <li>
                                <a href="#contoh-tampilan" class="block py-2 px-3 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                    Contoh Tampilan
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>

            <!-- Konten Utama -->
            <div class="lg:w-3/4">
                <div class="bg-white rounded-lg border border-gray-200">
                    <!-- Fitur Utama -->
                    <section id="fitur-utama" class="p-6 border-b border-gray-200">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Fitur Utama</h2>
                        <div class="prose prose-blue max-w-none">
                            @yield('fitur-utama')
                        </div>
                    </section>

                    <!-- Panduan Langkah -->
                    <section id="panduan-langkah" class="p-6 border-b border-gray-200">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Panduan Langkah</h2>
                        <div class="prose prose-blue max-w-none">
                            @yield('panduan-langkah')
                        </div>
                    </section>

                    <!-- Contoh Tampilan -->
                    <section id="contoh-tampilan" class="p-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Contoh Tampilan</h2>
                        <div class="prose prose-blue max-w-none">
                            @yield('contoh-tampilan')
                        </div>
                    </section>
                </div>

                <!-- Navigasi Halaman -->
                <div class="mt-8 flex justify-between items-center">
                    <div>
                        @if($previousFeature)
                            <a href="{{ route('kb.mobile.feature.detail', [$moduleSlug, $previousFeature['slug']]) }}" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                                Sebelumnya: {{ $previousFeature['name'] }}
                            </a>
                        @endif
                    </div>
                    <div>
                        @if($nextFeature)
                            <a href="{{ route('kb.mobile.feature.detail', [$moduleSlug, $nextFeature['slug']]) }}" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                Selanjutnya: {{ $nextFeature['name'] }}
                                <svg class="ml-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
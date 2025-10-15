@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-6">
                <!-- Breadcrumb -->
                <nav class="flex mb-4" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-sm">
                        <li>
                            <a href="{{ route('knowledge-base.mobile.index') }}" 
                               class="text-gray-500 hover:text-[#FC9E49] transition-colors duration-200">
                                Mobile Knowledge Base
                            </a>
                        </li>
                        <li class="flex items-center">
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <a href="{{ route('kb.mobile.module.detail', $moduleSlug) }}" 
                               class="ml-2 text-gray-500 hover:text-[#FC9E49] transition-colors duration-200">
                                {{ $module->name }}
                            </a>
                        </li>
                        <li class="flex items-center">
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="ml-2 text-[#FC9E49] font-semibold">{{ $feature->name }}</span>
                        </li>
                    </ol>
                </nav>

                <!-- Judul dan Deskripsi -->
                <div class="mb-4">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h1 class="text-3xl font-bold text-[#FC9E49] mb-3 tracking-tight">
                                {{ $feature->name }}
                            </h1>
                            <div class="flex items-center">
                                <div class="w-1.5 h-6 bg-[#FC9E49] rounded-full mr-3"></div>
                                <p class="text-lg text-gray-700 leading-relaxed">
                                    {{ $feature->description ?? 'Deskripsi tidak tersedia' }}
                                </p>
                            </div>
                        </div>
                        <div class="hidden lg:flex items-center space-x-2">
                            <div class="w-2 h-2 bg-[#FC9E49] rounded-full animate-pulse"></div>
                            <span class="text-sm text-gray-500">Active</span>
                        </div>
                    </div>
                </div>

                <!-- Progress Indicator -->
                <div class="pt-2">
                    <div class="flex items-center text-xs text-gray-500 space-x-4">
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-[#FC9E49] rounded-full mr-2"></div>
                            <span class="text-[#FC9E49] font-medium">{{ $module->name }}</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-gray-300 rounded-full mr-2"></div>
                            <span>{{ $feature->name }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Include Sidebar Mobile -->
            @include('knowledge-base.mobile.[partials].sidebar')

            <!-- Konten Utama -->
            <div class="lg:w-3/4">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    
                    <!-- Fitur Utama -->
                    <section id="fitur-utama" class="p-8 border-b border-gray-100">
                        <div class="flex items-center mb-6">
                            <div class="w-1.5 h-8 bg-[#FC9E49] rounded-full mr-4"></div>
                            <h2 class="text-2xl font-bold text-[#FC9E49]">Fitur Utama</h2>
                        </div>
                        <div class="prose max-w-none text-gray-700">
                            @hasSection('fitur-utama')
                                @yield('fitur-utama')
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    Konten fitur utama belum tersedia
                                </div>
                            @endif
                        </div>
                    </section>

                    <!-- Panduan Langkah -->
                    <section id="panduan-langkah" class="p-8 border-b border-gray-100 bg-gray-50/50">
                        <div class="flex items-center mb-6">
                            <div class="w-1.5 h-8 bg-[#FC9E49] rounded-full mr-4"></div>
                            <h2 class="text-2xl font-bold text-[#FC9E49]">Panduan Langkah</h2>
                        </div>
                        <div class="prose max-w-none text-gray-700">
                            @hasSection('panduan-langkah')
                                @yield('panduan-langkah')
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    Panduan langkah belum tersedia
                                </div>
                            @endif
                        </div>
                    </section>

                    <!-- Contoh Tampilan -->
                    <section id="contoh-tampilan" class="p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-1.5 h-8 bg-[#FC9E49] rounded-full mr-4"></div>
                            <h2 class="text-2xl font-bold text-[#FC9E49]">Contoh Tampilan</h2>
                        </div>
                        <div class="prose max-w-none text-gray-700">
                            @hasSection('contoh-tampilan')
                                @yield('contoh-tampilan')
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    Contoh tampilan belum tersedia
                                </div>
                            @endif
                        </div>
                    </section>

                </div>

                <!-- Tip Box -->
                @hasSection('tip-box')
                    <div class="mt-6 p-5 bg-[#FC9E49]/5 border border-[#FC9E49]/20 rounded-xl">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-5 h-5 bg-[#FC9E49] text-white rounded-full flex items-center justify-center text-xs mr-3 mt-0.5">
                                💡
                            </div>
                            <div>
                                <p class="text-sm text-[#FC9E49] font-medium">
                                    @yield('tip-box')
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Navigasi Halaman -->
                <div class="mt-8 flex justify-between items-center">
                    <div>
                        @if($previousFeature)
                            <a href="{{ route('kb.mobile.feature.detail', [$moduleSlug, $previousFeature['slug']]) }}" 
                               class="group inline-flex items-center px-6 py-3 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-[#FC9E49] hover:text-white hover:border-[#FC9E49] transition-all duration-200 shadow-sm">
                                <svg class="mr-3 h-4 w-4 text-gray-400 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                                <div class="text-left">
                                    <div class="text-xs text-gray-500 group-hover:text-white/80 transition-colors">Sebelumnya</div>
                                    <div class="font-semibold">{{ $previousFeature['name'] }}</div>
                                </div>
                            </a>
                        @endif
                    </div>
                    <div>
                        @if($nextFeature)
                            <a href="{{ route('kb.mobile.feature.detail', [$moduleSlug, $nextFeature['slug']]) }}" 
                               class="group inline-flex items-center px-6 py-3 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-[#FC9E49] hover:text-white hover:border-[#FC9E49] transition-all duration-200 shadow-sm">
                                <div class="text-right">
                                    <div class="text-xs text-gray-500 group-hover:text-white/80 transition-colors">Selanjutnya</div>
                                    <div class="font-semibold">{{ $nextFeature['name'] }}</div>
                                </div>
                                <svg class="ml-3 h-4 w-4 text-gray-400 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
<!-- resources\views\knowledge-base\mobile\feature-base.blade.php -->
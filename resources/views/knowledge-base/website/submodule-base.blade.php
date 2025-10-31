@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-4 sm:py-6">
                <!-- Breadcrumb -->
                <nav class="flex mb-3 sm:mb-4" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-1 sm:space-x-2 text-xs sm:text-sm overflow-x-auto">
                        <li class="flex-shrink-0">
                            <a href="{{ route('kb.website.index') }}" 
                               class="text-gray-500 hover:text-[#045257] transition-colors duration-200 whitespace-nowrap flex items-center">
                                <!-- Logo Website -->
                                <div class="w-4 h-4 sm:w-5 sm:h-5 bg-gradient-to-br from-[#045257] to-[#067A7A] rounded flex items-center justify-center mr-2 flex-shrink-0">
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <span>Website</span>
                            </a>
                        </li>
                        <li class="flex items-center flex-shrink-0">
                            <svg class="h-3 w-3 sm:h-4 sm:w-4 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <a href="{{ route('kb.website.module.detail', $moduleSlug) }}" 
                               class="ml-1 sm:ml-2 text-gray-500 hover:text-[#045257] transition-colors duration-200 whitespace-nowrap">
                                <span class="hidden sm:inline">{{ \Illuminate\Support\Str::limit($module->name, 20) }}</span>
                                <span class="sm:hidden">{{ \Illuminate\Support\Str::limit($module->name, 12) }}</span>
                            </a>
                        </li>
                        <li class="flex items-center flex-shrink-0">
                            <svg class="h-3 w-3 sm:h-4 sm:w-4 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="ml-1 sm:ml-2 text-[#045257] font-semibold whitespace-nowrap">
                                <span class="hidden sm:inline">{{ \Illuminate\Support\Str::limit($feature->name, 25) }}</span>
                                <span class="sm:hidden">{{ \Illuminate\Support\Str::limit($feature->name, 15) }}</span>
                            </span>
                        </li>
                    </ol>
                </nav>

                <!-- Judul dan Deskripsi -->
                <div class="mb-3 sm:mb-4">
                    <div class="flex items-start justify-between">
                        <div class="flex-1 min-w-0">
                            <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-[#045257] mb-2 sm:mb-3 tracking-tight break-words">
                                {{ $feature->name }}
                            </h1>
                            <div class="flex items-start">
                                <p class="text-sm sm:text-base lg:text-lg text-gray-700 leading-relaxed break-words flex-1">
                                    {{ $feature->description ?? 'Deskripsi tidak tersedia' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-8 py-4 sm:py-6 lg:py-8">
        <div class="flex flex-col lg:flex-row gap-4 sm:gap-6 lg:gap-8">
            <!-- Include Sidebar -->
            @include('knowledge-base.website.[partials].sidebar')

            <!-- Konten Utama -->
            <div class="lg:w-3/4">
                <div class="bg-white rounded-lg sm:rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <!-- Fitur Utama -->
                    <section id="fitur-utama" class="p-4 sm:p-6 lg:p-8 border-b border-gray-100">
                        <div class="flex items-center mb-4 sm:mb-6">
                            <div class="w-1.5 h-6 sm:h-8 bg-[#045257] rounded-full mr-3 sm:mr-4 flex-shrink-0"></div>
                            <h2 class="text-lg sm:text-xl lg:text-2xl font-bold text-[#045257] break-words">Fitur Utama</h2>
                        </div>
                        <div class="prose prose-sm sm:prose-base max-w-none text-gray-700">
                            @hasSection('fitur-utama')
                                @yield('fitur-utama')
                            @else
                                <div class="text-center py-6 sm:py-8 text-gray-500 text-sm sm:text-base">
                                    Konten fitur utama belum tersedia
                                </div>
                            @endif
                        </div>
                    </section>

                    <!-- Panduan Langkah -->
                    <section id="panduan-langkah" class="p-4 sm:p-6 lg:p-8 border-b border-gray-100 bg-gray-50/50">
                        <div class="flex items-center mb-4 sm:mb-6">
                            <div class="w-1.5 h-6 sm:h-8 bg-[#045257] rounded-full mr-3 sm:mr-4 flex-shrink-0"></div>
                            <h2 class="text-lg sm:text-xl lg:text-2xl font-bold text-[#045257] break-words">Panduan Langkah</h2>
                        </div>
                        <div class="prose prose-sm sm:prose-base max-w-none text-gray-700">
                            @hasSection('panduan-langkah')
                                @yield('panduan-langkah')
                            @else
                                <div class="text-center py-6 sm:py-8 text-gray-500 text-sm sm:text-base">
                                    Panduan langkah belum tersedia
                                </div>
                            @endif
                        </div>
                    </section>

                    <!-- Contoh Tampilan -->
                    <section id="contoh-tampilan" class="p-4 sm:p-6 lg:p-8">
                        <div class="flex items-center mb-4 sm:mb-6">
                            <div class="w-1.5 h-6 sm:h-8 bg-[#045257] rounded-full mr-3 sm:mr-4 flex-shrink-0"></div>
                            <h2 class="text-lg sm:text-xl lg:text-2xl font-bold text-[#045257] break-words">Contoh Tampilan</h2>
                        </div>
                        <div class="prose prose-sm sm:prose-base max-w-none text-gray-700">
                            @hasSection('contoh-tampilan')
                                @yield('contoh-tampilan')
                            @else
                                <div class="text-center py-6 sm:py-8 text-gray-500 text-sm sm:text-base">
                                    Contoh tampilan belum tersedia
                                </div>
                            @endif
                        </div>
                    </section>
                </div>

                <!-- Tip Box -->
                @hasSection('tip-box')
                    <div class="mt-4 sm:mt-6 p-3 sm:p-4 lg:p-5 bg-[#045257]/5 border border-[#045257]/20 rounded-lg sm:rounded-xl">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-4 h-4 sm:w-5 sm:h-5 bg-[#045257] text-white rounded-full flex items-center justify-center text-xs mr-2 sm:mr-3 mt-0.5">
                                💡
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs sm:text-sm text-[#045257] font-medium leading-relaxed break-words">
                                    @yield('tip-box')
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Navigasi Halaman -->
                <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-3 sm:gap-4">
                    <div class="w-full sm:w-auto">
                        @if($previousFeature)
                            <a href="{{ route('kb.website.feature.detail', [$moduleSlug, $previousFeature['slug']]) }}" 
                               class="group inline-flex items-center w-full sm:w-auto px-4 py-2 sm:px-6 sm:py-3 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-[#045257] hover:text-white hover:border-[#045257] transition-all duration-200 shadow-sm">
                                <svg class="mr-2 sm:mr-3 h-4 w-4 text-gray-400 group-hover:text-white transition-colors flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                                <div class="text-left min-w-0 flex-1">
                                    <div class="text-xs text-gray-500 group-hover:text-white/80 transition-colors">Sebelumnya</div>
                                    <div class="font-semibold text-sm truncate">{{ $previousFeature['name'] }}</div>
                                </div>
                            </a>
                        @endif
                    </div>
                    <div class="w-full sm:w-auto">
                        @if($nextFeature)
                            <a href="{{ route('kb.website.feature.detail', [$moduleSlug, $nextFeature['slug']]) }}" 
                               class="group inline-flex items-center w-full sm:w-auto px-4 py-2 sm:px-6 sm:py-3 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-[#045257] hover:text-white hover:border-[#045257] transition-all duration-200 shadow-sm">
                                <div class="text-right min-w-0 flex-1">
                                    <div class="text-xs text-gray-500 group-hover:text-white/80 transition-colors">Selanjutnya</div>
                                    <div class="font-semibold text-sm truncate">{{ $nextFeature['name'] }}</div>
                                </div>
                                <svg class="ml-2 sm:ml-3 h-4 w-4 text-gray-400 group-hover:text-white transition-colors flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
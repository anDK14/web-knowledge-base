@extends('layouts.app')

@section('title', 'FAQ - Pertanyaan Umum')

@section('content')
<div class="container py-4">
    <!-- Header Section dengan Background Gradient -->
    <section class="text-center mb-8 pb-6">
        <div class="text-center mb-12 border-b border-gray-200 bg-gradient-to-r from-[#FC9E49]/10 to-[#045257]/10 rounded-3xl p-4 md:p-8">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 md:mb-6 pb-1 leading-snug bg-gradient-to-r from-[#045257] to-[#FC9E49] bg-clip-text text-transparent inline-block">
                    Frequently Asked Questions
                </h1>

                <p class="text-base md:text-lg text-gray-600 max-w-2xl mx-auto mb-6 md:mb-8 leading-relaxed">
                    Temukan jawaban untuk pertanyaan-pertanyaan umum seputar penggunaan 
                    <span class="font-semibold text-[#045257]">KelolaHR Website</span> dan 
                    <span class="font-semibold text-[#FC9E49]">Aplikasi Mobile</span>.
                </p>

                {{-- Search Bar --}}
                <form method="GET" action="{{ route('knowledge-base.faq.index') }}" class="mt-6 md:mt-8 mb-4 max-w-4xl mx-auto relative">
                    <div class="relative">
                        <input 
                            type="text" 
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari pertanyaan FAQ..."
                            class="w-full px-4 md:px-6 py-3 md:py-4 pl-12 md:pl-14 pr-12 md:pr-14 bg-white border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#045257] focus:border-[#045257] focus:outline-none focus:shadow transition-all text-base md:text-lg"
                            id="faqSearchInput"
                        >
                        <div class="absolute inset-y-0 left-0 pl-3 md:pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 md:h-6 md:w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        @if(request('search'))
                        <a href="{{ route('knowledge-base.faq.index') }}" 
                           class="absolute inset-y-0 right-0 pr-3 md:pr-4 flex items-center transition-opacity"
                           id="closeFaqSearch">
                            <svg class="h-5 w-5 md:h-6 md:w-6 text-gray-400 hover:text-gray-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </a>
                        @endif
                    </div>
                </form>

                <!-- Hasil Pencarian Info -->
                @if(request('search'))
                <div class="mt-4 text-center px-4">
                    <p class="text-sm md:text-base text-gray-600">
                        Menampilkan hasil pencarian untuk: 
                        <span class="font-semibold text-[#045257]">"{{ request('search') }}"</span>
                        <a href="{{ route('knowledge-base.faq.index') }}" class="ml-2 text-[#FC9E49] hover:text-[#045257] transition-colors text-sm md:text-base">
                            (Hapus pencarian)
                        </a>
                    </p>
                    <p class="text-xs md:text-sm text-gray-500 mt-1">
                        Ditemukan {{ $faqs->count() }} hasil
                    </p>
                </div>
                @endif

                <!-- Tab Navigation -->
                <div class="mt-6 md:mt-8 px-2">
                    <div class="border-b border-gray-200">
                        <nav class="-mb-px flex flex-col sm:flex-row justify-center space-y-2 sm:space-y-0 sm:space-x-4 md:space-x-8">
                            <!-- All Tab -->
                            <button 
                                class="tab-button py-3 md:py-4 px-3 border-b-2 font-medium text-xs md:text-sm border-[#6B7280] text-[#6B7280] w-full sm:w-auto text-center"
                                data-tab="all"
                            >
                                <div class="flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    Semua FAQ
                                    <span class="bg-[#6B7280] text-white text-xs rounded-full px-2 py-1 min-w-6">
                                        {{ $allFaqCount }}
                                    </span>
                                </div>
                            </button>

                            <!-- Website Tab -->
                            <button 
                                class="tab-button py-3 md:py-4 px-3 border-b-2 font-medium text-xs md:text-sm {{ $websiteFaqCount > 0 ? 'border-[#045257] text-[#045257]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} w-full sm:w-auto text-center"
                                data-tab="website"
                                {{ $websiteFaqCount == 0 ? 'disabled' : '' }}
                            >
                                <div class="flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    Website FAQ
                                    @if($websiteFaqCount > 0)
                                        <span class="bg-[#045257] text-white text-xs rounded-full px-2 py-1 min-w-6">
                                            {{ $websiteFaqCount }}
                                        </span>
                                    @endif
                                </div>
                            </button>

                            <!-- Mobile Tab -->
                            <button 
                                class="tab-button py-3 md:py-4 px-3 border-b-2 font-medium text-xs md:text-sm {{ $mobileFaqCount > 0 ? 'border-[#FC9E49] text-[#FC9E49]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} w-full sm:w-auto text-center"
                                data-tab="mobile"
                                {{ $mobileFaqCount == 0 ? 'disabled' : '' }}
                            >
                                <div class="flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    Mobile FAQ
                                    @if($mobileFaqCount > 0)
                                        <span class="bg-[#FC9E49] text-white text-xs rounded-full px-2 py-1 min-w-6">
                                            {{ $mobileFaqCount }}
                                        </span>
                                    @endif
                                </div>
                            </button>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Content -->
    <div class="row">
        <div class="col-12">
            @if($faqs->count() > 0)
                <!-- Tab Content -->
                <div class="tab-content">
                    <!-- Website FAQ Section -->
                    @if($websiteFaqCount > 0)
                    <div class="tab-pane active" id="website-tab">
                        <div class="bg-white rounded-xl shadow-lg md:shadow-lg border border-gray-100">
                            @php
                                $allWebsiteFaqs = collect();
                                foreach($groupedFaqs['website'] as $featureFaqs) {
                                    $allWebsiteFaqs = $allWebsiteFaqs->merge($featureFaqs);
                                }
                            @endphp
                            @foreach($allWebsiteFaqs as $index => $faq)
                            <div class="faq-item {{ $index < $allWebsiteFaqs->count() - 1 ? 'border-b border-gray-200' : '' }}">
                                <button class="faq-question w-full text-left p-4 md:p-6 lg:p-8 flex items-start hover:bg-gray-50 transition">
                                    <!-- Logo Q -->
                                    <div class="flex-shrink-0 mr-4 mt-1">
                                        <div class="w-10 h-10 bg-[#045257] text-white rounded-full flex items-center justify-center font-bold text-lg">
                                            Q
                                        </div>
                                    </div>
                                    <div class="flex-1 flex justify-between items-start">
                                        <span class="font-semibold text-lg md:text-xl text-gray-800 pr-4">
                                            {{ $faq->question }}
                                        </span>
                                        <svg class="faq-arrow w-5 h-5 md:w-6 md:h-6 text-gray-500 transition-transform flex-shrink-0 mt-1" 
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </button>
                                <div class="faq-answer hidden px-4 md:px-6 lg:px-8 pb-4 md:pb-6 lg:pb-8">
                                    <div class="flex items-start">
                                        <!-- Logo A -->
                                        <div class="flex-shrink-0 mr-4 mt-1">
                                            <div class="w-10 h-10 bg-[#045257] text-white rounded-full flex items-center justify-center font-bold text-lg">
                                                A
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-gray-700 text-base md:text-lg leading-relaxed">
                                                {{ $faq->answer }}
                                                @if($faq->hasRelatedPage())
                                                <a href="{{ $faq->getRelatedPageUrl() }}" 
                                                   class="text-[#045257] hover:text-[#FC9E49] border-b border-current hover:border-b-2 transition-colors ml-1 whitespace-nowrap">
                                                    Halaman yang terkait
                                                </a>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Mobile FAQ Section -->
                    @if($mobileFaqCount > 0)
                    <div class="tab-pane hidden" id="mobile-tab">
                        <div class="bg-white rounded-xl shadow-lg md:shadow-lg border border-gray-100">
                            @php
                                $allMobileFaqs = collect();
                                foreach($groupedFaqs['mobile'] as $featureFaqs) {
                                    $allMobileFaqs = $allMobileFaqs->merge($featureFaqs);
                                }
                            @endphp
                            @foreach($allMobileFaqs as $index => $faq)
                            <div class="faq-item {{ $index < $allMobileFaqs->count() - 1 ? 'border-b border-gray-200' : '' }}">
                                <button class="faq-question w-full text-left p-4 md:p-6 lg:p-8 flex items-start hover:bg-gray-50 transition">
                                    <!-- Logo Q -->
                                    <div class="flex-shrink-0 mr-4 mt-1">
                                        <div class="w-10 h-10 bg-[#FC9E49] text-white rounded-full flex items-center justify-center font-bold text-lg">
                                            Q
                                        </div>
                                    </div>
                                    <div class="flex-1 flex justify-between items-start">
                                        <span class="font-semibold text-lg md:text-xl text-gray-800 pr-4">
                                            {{ $faq->question }}
                                        </span>
                                        <svg class="faq-arrow w-5 h-5 md:w-6 md:h-6 text-gray-500 transition-transform flex-shrink-0 mt-1" 
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </button>
                                <div class="faq-answer hidden px-4 md:px-6 lg:px-8 pb-4 md:pb-6 lg:pb-8">
                                    <div class="flex items-start">
                                        <!-- Logo A -->
                                        <div class="flex-shrink-0 mr-4 mt-1">
                                            <div class="w-10 h-10 bg-[#FC9E49] text-white rounded-full flex items-center justify-center font-bold text-lg">
                                                A
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-gray-700 text-base md:text-lg leading-relaxed">
                                                {{ $faq->answer }}
                                                @if($faq->hasRelatedPage())
                                                <a href="{{ $faq->getRelatedPageUrl() }}" 
                                                   class="text-[#FC9E49] hover:text-[#045257] border-b border-current hover:border-b-2 transition-colors ml-1 whitespace-nowrap">
                                                    Halaman yang terkait
                                                </a>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- All FAQ Section -->
                    <div class="tab-pane hidden" id="all-tab">
                        <div class="bg-white rounded-xl shadow-lg md:shadow-lg border border-gray-100">
                            @php
                                // Pisahkan FAQ website dan mobile
                                $websiteFaqs = $faqs->where('type', 'website')->values();
                                $mobileFaqs = $faqs->where('type', 'mobile')->values();
                                
                                // Gabungkan dengan pola bergantian
                                $mixedFaqs = collect();
                                $maxCount = max($websiteFaqs->count(), $mobileFaqs->count());
                                
                                for ($i = 0; $i < $maxCount; $i++) {
                                    if ($i < $websiteFaqs->count()) {
                                        $mixedFaqs->push($websiteFaqs[$i]);
                                    }
                                    if ($i < $mobileFaqs->count()) {
                                        $mixedFaqs->push($mobileFaqs[$i]);
                                    }
                                }
                            @endphp
                            
                            @foreach($mixedFaqs as $index => $faq)
                            <div class="faq-item {{ $index < $mixedFaqs->count() - 1 ? 'border-b border-gray-200' : '' }}">
                                <button class="faq-question w-full text-left p-4 md:p-6 lg:p-8 flex items-start hover:bg-gray-50 transition">
                                    <!-- Logo Q -->
                                    <div class="flex-shrink-0 mr-4 mt-1">
                                        <div class="w-10 h-10 {{ $faq->type === 'website' ? 'bg-[#045257]' : 'bg-[#FC9E49]' }} text-white rounded-full flex items-center justify-center font-bold text-lg">
                                            Q
                                        </div>
                                    </div>
                                    <div class="flex-1 flex justify-between items-start">
                                        <span class="font-semibold text-lg md:text-xl text-gray-800 pr-4">
                                            {{ $faq->question }}
                                        </span>
                                        <svg class="faq-arrow w-5 h-5 md:w-6 md:h-6 text-gray-500 transition-transform flex-shrink-0 mt-1" 
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </button>
                                <div class="faq-answer hidden px-4 md:px-6 lg:px-8 pb-4 md:pb-6 lg:pb-8">
                                    <div class="flex items-start">
                                        <!-- Logo A -->
                                        <div class="flex-shrink-0 mr-4 mt-1">
                                            <div class="w-10 h-10 {{ $faq->type === 'website' ? 'bg-[#045257]' : 'bg-[#FC9E49]' }} text-white rounded-full flex items-center justify-center font-bold text-lg">
                                                A
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-gray-700 text-base md:text-lg leading-relaxed">
                                                {{ $faq->answer }}
                                                @if($faq->hasRelatedPage())
                                                <a href="{{ $faq->getRelatedPageUrl() }}" 
                                                   class="{{ $faq->type === 'website' ? 'text-[#045257] hover:text-[#FC9E49]' : 'text-[#FC9E49] hover:text-[#045257]' }} border-b border-current hover:border-b-2 transition-colors ml-1 whitespace-nowrap">
                                                    Halaman yang terkait
                                                </a>
                                                @endif
                                            </p>
                                            
                                            {{-- Info tambahan untuk All FAQ --}}
                                            @if($faq->relatedFeature)
                                            <div class="mt-4 pt-4 border-t border-gray-200">
                                                <small class="text-gray-600 text-sm md:text-base">
                                                    <span class="font-semibold {{ $faq->type === 'website' ? 'text-[#045257]' : 'text-[#FC9E49]' }}">{{ $faq->relatedFeature->name }}</span> 
                                                    <span class="inline-block ml-2 px-2 py-1 rounded-full text-xs font-medium {{ $faq->type === 'website' ? 'bg-[#045257]/10 text-[#045257] border border-[#045257]/20' : 'bg-[#FC9E49]/10 text-[#FC9E49] border border-[#FC9E49]/20' }}">
                                                        {{ $faq->type === 'website' ? 'Website' : 'Mobile' }}
                                                    </span>
                                                </small>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            @else
                <!-- Empty State -->
                <div class="text-center py-12 md:py-16 px-4">
                    <div class="mb-4 md:mb-6">
                        <i class="fas fa-search text-4xl md:text-5xl lg:text-6xl text-gray-400 mb-4"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-semibold text-gray-600 mb-4">
                        @if(request('search'))
                            Tidak ditemukan hasil untuk "{{ request('search') }}"
                        @else
                            Belum ada FAQ
                        @endif
                    </h3>
                    <p class="text-gray-500 text-base md:text-lg mb-6 max-w-md mx-auto">
                        @if(request('search'))
                            Coba dengan kata kunci yang berbeda atau <a href="{{ route('knowledge-base.faq.index') }}" class="text-[#FC9E49] hover:text-[#045257] transition-colors font-semibold">lihat semua FAQ</a>.
                        @else
                            FAQ akan segera tersedia. Silakan kembali lagi nanti.
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/faq-accordion.js') }}"></script>
    <script src="{{ asset('js/faq-tabs.js') }}"></script>
    <script src="{{ asset('js/faq-pagination.js') }}"></script>
    
    <script>
        // Auto submit form ketika mengetik (dengan debounce)
        let searchTimeout;
        document.getElementById('faqSearchInput').addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                e.target.form.submit();
            }, 500);
        });

        // Custom event untuk trigger pagination ketika tab berubah
        document.addEventListener('DOMContentLoaded', function() {
            // Trigger custom event ketika tab berubah
            const tabButtons = document.querySelectorAll('.tab-button');
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Dispatch custom event untuk pagination
                    setTimeout(() => {
                        document.dispatchEvent(new CustomEvent('tabChanged'));
                    }, 300);
                });
            });
        });
    </script>
@endpush
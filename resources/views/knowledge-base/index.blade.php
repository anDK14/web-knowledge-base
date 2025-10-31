@extends('layouts.app')

@section('content')
    {{-- Highlight Section --}}
    <section class="text-center mb-8 pb-6">
        <div class="text-center mb-8 md:mb-16 pb-8 md:pb-12 border-b border-gray-200 bg-gradient-to-r from-[#FC9E49]/10 to-[#045257]/10 rounded-3xl p-6 md:p-12">
            <div class="max-w-4xl mx-auto">
                {{-- Heading Responsive --}}
                <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4 md:mb-6 pb-1 leading-tight md:leading-snug bg-gradient-to-r from-[#045257] to-[#FC9E49] bg-clip-text text-transparent inline-block">
                    Selamat Datang di <br class="hidden sm:block">Knowledge Base KelolaHR
                </h1>

                {{-- Description Responsive --}}
                <p class="text-base sm:text-lg text-gray-600 max-w-2xl mx-auto mb-6 md:mb-8 leading-relaxed px-4 sm:px-0">
                    Pusat informasi resmi untuk memahami fitur dan panduan penggunaan KelolaHR,
                    baik untuk <span class="font-semibold text-[#045257]">Admin (Website)</span> maupun 
                    <span class="font-semibold text-[#FC9E49]">Karyawan (Aplikasi Mobile)</span>.
                </p>

                {{-- Search Bar dengan Dropdown Results --}}
                <div class="mt-6 md:mt-8 mb-6 md:mb-8 max-w-4xl mx-auto px-4 sm:px-0 relative">
                    <div class="relative">
                        <input 
                            type="text" 
                            placeholder="Cari fitur atau modul..."
                            class="w-full px-4 sm:px-6 py-3 sm:py-4 pl-12 sm:pl-14 pr-12 sm:pr-14 bg-white border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#045257] focus:border-[#045257] focus:outline-none focus:shadow transition-all text-base sm:text-lg"
                            id="searchInput"
                        >
                        <div class="absolute inset-y-0 left-0 pl-3 sm:pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 sm:h-6 sm:w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <button 
                            class="absolute inset-y-0 right-0 pr-3 sm:pr-4 flex items-center opacity-0 pointer-events-none transition-opacity"
                            id="closeSearch"
                        >
                            <svg class="h-5 w-5 sm:h-6 sm:w-6 text-gray-400 hover:text-gray-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    {{-- Dropdown Search Results --}}
                    <div id="searchResults" class="hidden absolute top-full left-0 right-0 mt-2 bg-white border border-gray-200 rounded-xl shadow-xl z-50 max-h-96 overflow-y-auto"></div>
                </div>

                {{-- Platform Cards Grid Responsive --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 max-w-4xl mx-auto mt-6 md:mt-8 px-4 sm:px-0">
                    {{-- Website Card --}}
                    <a href="{{ url('/website') }}" 
                       class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl border border-gray-200 hover:border-[#045257]/30 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden">
                        <div class="p-4 sm:p-6 md:p-8">
                            <div class="flex items-center gap-3 sm:gap-4 mb-4 sm:mb-6">
                                <div class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 bg-gradient-to-br from-[#045257] to-[#067A7A] rounded-2xl flex items-center justify-center shadow-lg">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-800">Website Admin</h3>
                                    <p class="text-[#045257] font-semibold text-xs sm:text-sm">HR Management System</p>
                                </div>
                            </div>
                            
                            <div class="space-y-2 sm:space-y-3 mb-4 sm:mb-6">
                                <div class="flex items-center gap-2 text-xs sm:text-sm text-gray-600">
                                    <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-[#045257] rounded-full"></div>
                                    <span>Manajemen Karyawan & Jabatan</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs sm:text-sm text-gray-600">
                                    <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-[#045257] rounded-full"></div>
                                    <span>Payroll & Laporan Kehadiran</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs sm:text-sm text-gray-600">
                                    <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-[#045257] rounded-full"></div>
                                    <span>Penilaian 360° & Kompetensi</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between pt-3 sm:pt-4 border-t border-gray-100">
                                <span class="text-[#045257] font-semibold text-xs sm:text-sm">46+ Fitur Tersedia</span>
                                <div class="flex items-center gap-1 text-[#045257]">
                                    <span class="text-xs sm:text-sm font-medium">Jelajahi</span>
                                    <svg class="w-3 h-3 sm:w-4 sm:h-4 transform group-hover:translate-x-1 transition-transform" 
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>

                    {{-- Mobile Card --}}
                    <a href="{{ url('/mobile') }}" 
                       class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl border border-gray-200 hover:border-[#FC9E49]/30 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden">
                        <div class="p-4 sm:p-6 md:p-8">
                            <div class="flex items-center gap-3 sm:gap-4 mb-4 sm:mb-6">
                                <div class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 bg-gradient-to-br from-[#FC9E49] to-[#FFB76B] rounded-2xl flex items-center justify-center shadow-lg">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-800">Mobile Karyawan</h3>
                                    <p class="text-[#FC9E49] font-semibold text-xs sm:text-sm">Employee Self-Service</p>
                                </div>
                            </div>
                            
                            <div class="space-y-2 sm:space-y-3 mb-4 sm:mb-6">
                                <div class="flex items-center gap-2 text-xs sm:text-sm text-gray-600">
                                    <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-[#FC9E49] rounded-full"></div>
                                    <span>Check-in & Check-out</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs sm:text-sm text-gray-600">
                                    <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-[#FC9E49] rounded-full"></div>
                                    <span>Pengajuan Perizinan & Lembur</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs sm:text-sm text-gray-600">
                                    <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-[#FC9E49] rounded-full"></div>
                                    <span>Slip Gaji & Reimbursement</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between pt-3 sm:pt-4 border-t border-gray-100">
                                <span class="text-[#FC9E49] font-semibold text-xs sm:text-sm">20+ Fitur Tersedia</span>
                                <div class="flex items-center gap-1 text-[#FC9E49]">
                                    <span class="text-xs sm:text-sm font-medium">Jelajahi</span>
                                    <svg class="w-3 h-3 sm:w-4 sm:h-4 transform group-hover:translate-x-1 transition-transform" 
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Quick Access Section --}}
    <section class="mb-12 md:mb-16 pb-8 md:pb-12 border-b border-gray-200 px-4 sm:px-6">
        <div class="text-center mb-4">
            <span class="inline-block bg-[#045257]/0 text-[#045257] font-bold text-xs px-2 py-1 rounded-lg border border-[#045257]/20">
                Quick Access
            </span>
        </div>

        <h2 class="text-xl sm:text-2xl md:text-3xl font-bold mb-3 md:mb-4 text-center">Akses Cepat Menu KelolaHR</h2>
        <p class="text-gray-600 max-w-2xl mx-auto text-center mb-8 md:mb-12 text-sm sm:text-base px-4">
            Temukan fitur penting KelolaHR dengan lebih efisien. Quick Access membantu Anda berpindah antar modul secara instan untuk mempercepat pengelolaan data SDM.
        </p>
        
        {{-- Grid Layout Responsive --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 max-w-7xl mx-auto">
            @foreach($allItems as $item)
                @if($item['type'] === 'website')
                    {{-- Website Feature Card --}}
                    <a href="{{ url("/website/{$item['module_slug']}/{$item['feature_slug']}") }}"
                       class="bg-white p-4 sm:p-6 rounded-xl shadow hover:shadow-lg transition border-l-4 border-[#045257] group h-full flex flex-col">
                        <div class="flex justify-between items-start mb-3 sm:mb-4">
                            <div>
                                <span class="inline-block bg-[#045257]/0 text-[#045257] font-bold text-xs px-2 py-1 rounded-lg border border-[#045257]/20">
                                    Website Admin
                                </span>
                            </div>
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                {{ $item['view_count'] }}
                            </span>
                        </div>
                        
                        <h3 class="text-base sm:text-lg font-bold text-gray-800 group-hover:text-[#045257] transition-colors mb-2 sm:mb-3 flex-grow">
                            {{ $item['feature']->name }}
                        </h3>
                        
                        <div class="mb-3 sm:mb-4">
                            <span class="inline-block bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded border border-gray-300">
                                {{ str_replace('Modul ', '', $item['module']->name) }}
                            </span>
                        </div>
                        
                        <p class="text-xs sm:text-sm text-gray-600 mb-4 sm:mb-6 leading-relaxed flex-grow">
                            {{ Str::limit($item['feature']->description, 70) }}
                        </p>
                        
                        <div class="flex items-center text-[#045257] text-xs sm:text-sm font-medium">
                            <span>Buka panduan</span>
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 ml-1 transform group-hover:translate-x-1 transition-transform" 
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </a>
                @else
                    {{-- Mobile Feature Card --}}
                    <a href="{{ url("/mobile/{$item['module_slug']}/{$item['feature_slug']}") }}"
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
                                {{ $item['view_count'] }}
                            </span>
                        </div>
                        
                        <h3 class="text-base sm:text-lg font-bold text-gray-800 group-hover:text-[#FC9E49] transition-colors mb-2 sm:mb-3 flex-grow">
                            {{ $item['feature']->name }}
                        </h3>
                        
                        <div class="mb-3 sm:mb-4">
                            <span class="inline-block bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded border border-gray-300">
                                {{ $item['module']->name }}
                            </span>
                        </div>
                        
                        <p class="text-xs sm:text-sm text-gray-600 mb-4 sm:mb-6 leading-relaxed flex-grow">
                            {{ Str::limit($item['feature']->description ?? 'Panduan penggunaan fitur mobile', 70) }}
                        </p>
                        
                        <div class="flex items-center text-[#FC9E49] text-xs sm:text-sm font-medium">
                            <span>Buka panduan</span>
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 ml-1 transform group-hover:translate-x-1 transition-transform" 
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </a>
                @endif
            @endforeach

            {{-- Fallback message --}}
            @if($allItems->isEmpty())
                <div class="col-span-3 text-center py-8 sm:py-12">
                    <p class="text-gray-500 text-base sm:text-lg">Tidak ada konten yang tersedia saat ini.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- FAQ Section --}}
    <section class="max-w-4xl mx-auto pb-8 px-4 sm:px-6">
        <div class="text-center mb-4">
            <span class="inline-block bg-[#045257]/0 text-[#045257] font-bold text-xs px-2 py-1 rounded-lg border border-[#045257]/20">
                Frequently Asked Questions
            </span>
        </div>

        <h2 class="text-xl sm:text-2xl md:text-3xl font-bold mb-3 md:mb-4 text-center">Sumber Informasi dan Panduan<br class="hidden sm:inline"> Lengkap Pengelolaan Sistem</h2>
        <p class="text-gray-600 max-w-2xl mx-auto text-center mb-8 md:mb-12 text-sm sm:text-base">
            Optimalkan kinerja dan efisiensi operasional HR Anda bersama KelolaHR by Vascomm. Pelajari berbagai modul dan fitur yang tersedia melalui panduan terstruktur dan mudah diikuti, sehingga tim Anda dapat bekerja lebih efektif dari hari ke hari.
        </p>
        
        <div class="bg-white rounded-xl shadow mb-6 md:mb-8">
            @forelse($faqs as $index => $faq)
                <div class="faq-item {{ $index < $faqs->count() - 1 ? 'border-b border-gray-200' : '' }}">
                    <button class="faq-question w-full text-left p-4 md:p-6 lg:p-8 flex items-center hover:bg-gray-50 transition group">
                        <!-- Logo Q -->
                        <div class="flex-shrink-0 mr-4">
                            <div class="w-10 h-10 {{ $faq->type === 'website' ? 'bg-[#045257]' : 'bg-[#FC9E49]' }} text-white rounded-full flex items-center justify-center font-bold text-lg">
                                Q
                            </div>
                        </div>
                        <div class="flex-1 flex justify-between items-center min-h-[40px]">
                            <span class="font-semibold text-lg md:text-xl text-gray-800 pr-4 leading-relaxed">
                                {{ $faq->question }}
                            </span>
                            <svg class="faq-arrow w-5 h-5 md:w-6 md:h-6 text-gray-500 transition-transform flex-shrink-0" 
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
                            <div class="flex-1 pt-1">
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
            @empty
                <div class="p-6 text-center text-gray-500 text-sm sm:text-base">
                    Tidak ada FAQ tersedia saat ini.
                </div>
            @endforelse
        </div>

        {{-- Button untuk halaman FAQ lengkap --}}
        <div class="text-center">
            <a href="{{ route('knowledge-base.faq.index') }}" 
               class="inline-flex items-center gap-2 bg-gradient-to-r from-[#045257] to-[#067A7A] hover:from-[#034148] hover:to-[#056767] text-white font-semibold px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 text-sm sm:text-base">
                <span>Lihat Semua FAQ</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/faq-accordion.js') }}"></script>
    <script src="{{ asset('js/search-handler.js') }}"></script>
@endpush
@extends('layouts.app')

@section('content')
    {{-- Highlight Section --}}
    <section class="text-center mb-8 pb-6">
        <div class="text-center mb-16 pb-12 border-b border-gray-200 bg-gradient-to-r from-[#FC9E49]/10 to-[#045257]/10 rounded-3xl p-12">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-4xl md:text-5xl font-bold mb-6 bg-gradient-to-r from-[#045257] to-[#FC9E49] bg-clip-text text-transparent">
                    Selamat Datang di <br>Knowledge Base KelolaHR
                </h1>
                
                <p class="text-lg text-gray-600 max-w-2xl mx-auto mb-8 leading-relaxed">
                    Pusat informasi resmi untuk memahami fitur dan panduan penggunaan KelolaHR,
                    baik untuk <span class="font-semibold text-[#045257]">Admin (Website)</span> maupun 
                    <span class="font-semibold text-[#FC9E49]">Karyawan (Aplikasi Mobile)</span>.
                </p>

                {{-- Search Bar dengan Dropdown Results --}}
                <div class="mt-8 mb-8 max-w-4xl mx-auto relative">
                    <div class="relative">
                        <input 
                            type="text" 
                            placeholder="Cari sub-modul..."
                            class="w-full px-6 py-4 pl-14 pr-14 bg-white border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#045257] focus:border-[#045257] focus:outline-none focus:shadow transition-all text-lg"
                            id="searchInput"
                        >
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <button 
                            class="absolute inset-y-0 right-0 pr-4 flex items-center opacity-0 pointer-events-none transition-opacity"
                            id="closeSearch"
                        >
                            <svg class="h-6 w-6 text-gray-400 hover:text-gray-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    {{-- Dropdown Search Results --}}
                    <div id="searchResults" class="hidden absolute top-full left-0 right-0 mt-2 bg-white border border-gray-200 rounded-xl shadow-xl z-50 max-h-96 overflow-y-auto"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto mt-8">
                    {{-- Website Card --}}
                    <a href="{{ url('/website') }}" 
                       class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl border border-gray-200 hover:border-[#045257]/30 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden">
                        <div class="p-8">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="w-16 h-16 bg-gradient-to-br from-[#045257] to-[#067A7A] rounded-2xl flex items-center justify-center shadow-lg">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-800">Website Admin</h3>
                                    <p class="text-[#045257] font-semibold text-sm">HR Management System</p>
                                </div>
                            </div>
                            
                            <div class="space-y-3 mb-6">
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <div class="w-2 h-2 bg-[#045257] rounded-full"></div>
                                    <span>Manajemen Karyawan & Jabatan</span>
                                </div>
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <div class="w-2 h-2 bg-[#045257] rounded-full"></div>
                                    <span>Payroll & Laporan Kehadiran</span>
                                </div>
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <div class="w-2 h-2 bg-[#045257] rounded-full"></div>
                                    <span>Penilaian 360° & Kompetensi</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <span class="text-[#045257] font-semibold text-sm">46+ Fitur Tersedia</span>
                                <div class="flex items-center gap-1 text-[#045257]">
                                    <span class="text-sm font-medium">Jelajahi</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" 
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
                        <div class="p-8">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="w-16 h-16 bg-gradient-to-br from-[#FC9E49] to-[#FFB76B] rounded-2xl flex items-center justify-center shadow-lg">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-800">Mobile App</h3>
                                    <p class="text-[#FC9E49] font-semibold text-sm">Employee Self-Service</p>
                                </div>
                            </div>
                            
                            <div class="space-y-3 mb-6">
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <div class="w-2 h-2 bg-[#FC9E49] rounded-full"></div>
                                    <span>Check-in & Check-out</span>
                                </div>
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <div class="w-2 h-2 bg-[#FC9E49] rounded-full"></div>
                                    <span>Pengajuan Perizinan & Lembur</span>
                                </div>
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <div class="w-2 h-2 bg-[#FC9E49] rounded-full"></div>
                                    <span>Slip Gaji & Reimbursement</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <span class="text-[#FC9E49] font-semibold text-sm">20+ Fitur Tersedia</span>
                                <div class="flex items-center gap-1 text-[#FC9E49]">
                                    <span class="text-sm font-medium">Jelajahi</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" 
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
    <section class="mb-16 pb-12 border-b border-gray-200">
        <div class="text-center mb-4">
            <span class="inline-block bg-[#045257]/0 text-[#045257] font-bold text-xs px-2 py-1 rounded-lg border border-[#045257]/20">
                Quick Access
            </span>
        </div>

        <h2 class="text-3xl font-bold mb-4 text-center">Akses Cepat Menu KelolaHR</h2>
        <p class="text-gray-600 max-w-2xl mx-auto text-center mb-12">
            Temukan fitur penting KelolaHR dengan lebih efisien. Quick Access membantu Anda berpindah antar modul secara instan untuk mempercepat pengelolaan data SDM.
        </p>
        
        {{-- Grid Layout --}}
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($allItems as $item)
                @if($item['type'] === 'website')
                    {{-- Website Submodule Card --}}
                    <a href="{{ url("/website/{$item['module_slug']}/{$item['submodule_slug']}") }}"
                       class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition border-l-4 border-[#045257] group h-full flex flex-col">
                        <div class="flex justify-between items-start mb-4">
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
                        
                        <h3 class="text-lg font-bold text-gray-800 group-hover:text-[#045257] transition-colors mb-3 flex-grow">
                            {{ $item['submodule']->name }}
                        </h3>
                        
                        <div class="mb-4">
                            <span class="inline-block bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded border border-gray-300">
                                {{ str_replace('Modul ', '', $item['module']->name) }}
                            </span>
                        </div>
                        
                        <p class="text-sm text-gray-600 mb-6 leading-relaxed flex-grow">
                            {{ Str::limit($item['submodule']->description, 70) }}
                        </p>
                        
                        <div class="flex items-center text-[#045257] text-sm font-medium">
                            <span>Buka panduan</span>
                            <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" 
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </a>
                @else
                    {{-- Mobile Feature Card --}}
                    <a href="{{ url("/mobile/{$item['module_slug']}/{$item['feature_slug']}") }}"
                       class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition border-l-4 border-[#FC9E49] group h-full flex flex-col">
                        <div class="flex justify-between items-start mb-4">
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
                        
                        <h3 class="text-lg font-bold text-gray-800 group-hover:text-[#FC9E49] transition-colors mb-3 flex-grow">
                            {{ $item['feature']->name }}
                        </h3>
                        
                        <div class="mb-4">
                            <span class="inline-block bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded border border-gray-300">
                                {{ $item['module']->name }}
                            </span>
                        </div>
                        
                        <p class="text-sm text-gray-600 mb-6 leading-relaxed flex-grow">
                            {{ Str::limit($item['feature']->description ?? 'Panduan penggunaan fitur mobile', 70) }}
                        </p>
                        
                        <div class="flex items-center text-[#FC9E49] text-sm font-medium">
                            <span>Buka panduan</span>
                            <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" 
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </a>
                @endif
            @endforeach

            {{-- Fallback message --}}
            @if($allItems->isEmpty())
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500 text-lg">Tidak ada konten yang tersedia saat ini.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- FAQ Section --}}
<section class="max-w-4xl mx-auto pb-8">
    <div class="text-center mb-4">
        <span class="inline-block bg-[#045257]/0 text-[#045257] font-bold text-xs px-2 py-1 rounded-lg border border-[#045257]/20">
            Frequently Asked Questions
        </span>
    </div>

    <h2 class="text-3xl font-bold mb-4 text-center">Sumber Informasi dan Panduan Lengkap Pengelolaan Sistem</h2>
    <p class="text-gray-600 max-w-2xl mx-auto text-center mb-12">
        Optimalkan kinerja dan efisiensi operasional HR Anda bersama KelolaHR by Vascomm. Pelajari berbagai modul dan fitur yang tersedia melalui panduan terstruktur dan mudah diikuti, sehingga tim Anda dapat bekerja lebih efektif dari hari ke hari.
    </p>
    
    <div class="bg-white rounded-xl shadow">
        @forelse($faqs as $index => $faq)
            <div class="faq-item {{ $index < count($faqs) - 1 ? 'border-b border-gray-200' : '' }}">
                <button class="faq-question w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition">
                    <span class="font-medium text-lg">{{ $faq->question }}</span>
                    <svg class="faq-arrow w-5 h-5 text-gray-500 transition-transform" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-answer hidden px-6 pb-6">
                    <p class="text-gray-600">{{ $faq->answer }}</p>
                </div>
            </div>
        @empty
            <div class="p-6 text-center text-gray-500">
                Tidak ada FAQ tersedia saat ini.
            </div>
        @endforelse
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/faq-accordion.js') }}"></script>
    <script src="{{ asset('js/search-handler.js') }}"></script>
@endpush
<!-- resources\views\knowledge-base\index.blade.php -->
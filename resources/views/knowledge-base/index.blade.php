@extends('layouts.app')

@section('content')
    {{-- Highlight Section --}}
    <section class="text-center mb-12">
        <h1 class="text-3xl font-bold mb-4">Selamat Datang di Knowledge Base KelolaHR</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Pusat informasi resmi untuk memahami fitur dan panduan penggunaan KelolaHR,
            baik untuk Admin (Website) maupun Karyawan (Aplikasi Mobile).
        </p>

        {{-- Search Bar dengan Dropdown Results --}}
        <div class="mt-8 max-w-2xl mx-auto relative">
            <div class="relative">
                <input 
                    type="text" 
                    placeholder="Cari sub-modul..."
                    class="w-full px-4 py-3 pl-12 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#045257] focus:border-[#045257] focus:outline-none focus:shadow transition-all"
                    id="searchInput"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <button 
                    class="absolute inset-y-0 right-0 pr-3 flex items-center opacity-0 pointer-events-none transition-opacity"
                    id="closeSearch"
                >
                    <svg class="h-5 w-5 text-gray-400 hover:text-gray-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            {{-- Dropdown Search Results --}}
            <div id="searchResults" class="hidden absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-50 max-h-80 overflow-y-auto">
                <!-- Results will be populated here -->
            </div>
        </div>

        <div class="mt-6 space-x-4">
            <a href="{{ url('/website') }}"
               class="bg-[#045257] text-white px-5 py-3 rounded-lg shadow hover:bg-[#034149] transition-colors">
                Panduan Website (Admin/HR)
            </a>
            <a href="{{ url('/mobile') }}" 
               class="bg-[#045257] text-white px-5 py-3 rounded-lg shadow hover:bg-[#034149] transition-colors">
                Panduan Aplikasi Mobile (Karyawan)
            </a>
        </div>
    </section>

    {{-- Quick Access Section --}}
    <section class="mb-12">
        <h2 class="text-2xl font-semibold mb-6 text-center">Quick Access</h2>
        
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($processedSubmodules as $item)
                @php
                    $submodule = $item['submodule'];
                    $module = $item['module'];
                @endphp
                
                <a href="{{ url("/website/{$item['module_slug']}/{$item['submodule_slug']}") }}"
                   class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition border-l-4 border-[#045257] group">
                    <div class="flex justify-between items-start mb-2">
                        <div class="mt-2">
                            <span class="inline-block bg-[#045257]/0 text-[#045257] font-bold text-xs px-2 py-1 rounded-lg border border-[#045257]/20">
                                KelolaHR
                            </span>
                        </div>
                        <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">
                            {{ $submodule->view_count }}
                        </span>
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-[#045257] transition-colors">
                        {{ $submodule->name }}
                    </h3>
                    
                    <div class="mt-2">
                        <span class="inline-block bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded border border-gray-300">
                            {{ str_replace('Modul ', '', $module->name) }}
                        </span>
                    </div>
                    
                    <p class="text-sm text-gray-600 mt-3 leading-relaxed">
                        {{ Str::limit($submodule->description, 70) }}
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

            {{-- Fallback message --}}
            @if($processedSubmodules->isEmpty())
                <div class="col-span-3 text-center py-8">
                    <p class="text-gray-500 text-lg">Tidak ada submodule yang tersedia saat ini.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- FAQ Section --}}
    <section class="max-w-4xl mx-auto">
        <h2 class="text-2xl font-semibold mb-8 text-center">Pertanyaan Umum (FAQ)</h2>
        
        <div class="bg-white rounded-xl shadow">
            @foreach([
                [
                    'question' => 'Bagaimana cara reset password akun KelolaHR?',
                    'answer' => 'Untuk reset password, silakan klik "Lupa Password" pada halaman login. Sistem akan mengirimkan link reset password ke email terdaftar Anda. Jika tidak menerima email, hubungi admin HR.'
                ],
                [
                    'question' => 'Apa yang harus dilakukan jika lupa melakukan absen?',
                    'answer' => 'Anda dapat mengajukan koreksi absensi melalui menu "Koreksi Kehadiran" di aplikasi mobile. Isi form dengan tanggal dan alasan, kemudian tunggu persetujuan dari atasan langsung.'
                ],
                [
                    'question' => 'Bagaimana cara mengajukan cuti tahunan?',
                    'answer' => 'Akses menu "Pengajuan Cuti" di aplikasi mobile, pilih jenis cuti "Tahunan", isi tanggal cuti, dan upload dokumen pendukung jika diperlukan. Pengajuan akan diproses setelah disetujui atasan.'
                ],
                [
                    'question' => 'Kapan slip gaji biasanya tersedia?',
                    'answer' => 'Slip gaji digital tersedia maksimal tanggal 5 setiap bulannya. Anda dapat mengaksesnya melalui menu "Payroll & Benefit" di aplikasi mobile atau website.'
                ],
                [
                    'question' => 'Bagaimana prosedur pengajuan reimbursement?',
                    'answer' => 'Ajukan reimbursement melalui menu "Reimbursement" dengan melampirkan bukti-bukti pengeluaran. Pastikan semua dokumen lengkap dan sesuai dengan kebijakan perusahaan. Proses approval membutuhkan waktu 3-5 hari kerja.'
                ]
            ] as $index => $faq)
                <div class="faq-item {{ $index < 4 ? 'border-b border-gray-200' : '' }}">
                    <button class="faq-question w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition">
                        <span class="font-medium text-lg">{{ $faq['question'] }}</span>
                        <svg class="faq-arrow w-5 h-5 text-gray-500 transition-transform" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-answer hidden px-6 pb-6">
                        <p class="text-gray-600">{{ $faq['answer'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/faq-accordion.js') }}"></script>
    <script src="{{ asset('js/search-handler.js') }}"></script>
@endpush
<!-- resources\views\knowledge-base\index.blade.php -->
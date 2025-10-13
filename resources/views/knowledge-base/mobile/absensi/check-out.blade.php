@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative overflow-hidden mb-12">
        <div class="absolute inset-0 bg-gradient-to-br from-red-500 to-red-700"></div>
        <div class="relative max-w-4xl mx-auto px-4 py-12 text-center">
            <div class="bg-white/10 backdrop-blur-sm w-16 h-16 rounded-2xl mx-auto flex items-center justify-center border border-white/20 mb-6">
                <i class="fas fa-sign-out-alt text-white text-2xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-white mb-4">Check Out</h1>
            <p class="text-xl text-white/80">Panduan lengkap untuk melakukan check out melalui aplikasi mobile</p>
        </div>
    </section>

    <div class="max-w-4xl mx-auto px-4">
        <!-- Steps Section -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">Langkah-langkah Check Out</h2>
            <div class="space-y-6">
                @foreach([
                    ['step' => 1, 'icon' => 'fa-mobile-alt', 'title' => 'Buka Aplikasi KelolaHR', 'desc' => 'Pastikan aplikasi masih terbuka atau buka kembali aplikasi'],
                    ['step' => 2, 'icon' => 'fa-check-circle', 'title' => 'Pastikan Sudah Check In', 'desc' => 'Anda harus sudah melakukan check in sebelumnya untuk bisa check out'],
                    ['step' => 3, 'icon' => 'fa-sign-out-alt', 'title' => 'Cari Tombol Check Out', 'desc' => 'Tombol check out biasanya berada di halaman utama atau menu kehadiran'],
                    ['step' => 4, 'icon' => 'fa-sticky-note', 'title' => 'Isi Catatan Pekerjaan', 'desc' => 'Isi ringkasan pekerjaan yang telah diselesaikan hari ini (opsional)'],
                    ['step' => 5, 'icon' => 'fa-check-double', 'title' => 'Tekan Tombol Check Out', 'desc' => 'Konfirmasi check out dengan menekan tombol yang tersedia'],
                    ['step' => 6, 'icon' => 'fa-bell', 'title' => 'Verifikasi Berhasil', 'desc' => 'Tunggu notifikasi check out berhasil muncul']
                ] as $item)
                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-red-500 transform hover:-translate-y-1 transition-all duration-300">
                    <div class="flex items-start">
                        <div class="bg-red-100 text-red-600 w-10 h-10 rounded-full flex items-center justify-center font-bold text-lg mr-4">
                            {{ $item['step'] }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <i class="fas {{ $item['icon'] }} text-red-500 mr-3"></i>
                                <h3 class="text-lg font-semibold text-gray-800">{{ $item['title'] }}</h3>
                            </div>
                            <p class="text-gray-600">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <!-- Navigation -->
        <div class="flex justify-between items-center">
            <a href="{{ route('kb.mobile.checkin') }}" 
               class="inline-flex items-center text-red-600 hover:text-red-700 font-semibold transition-colors">
                <i class="fas fa-arrow-left mr-3"></i>
                Panduan Check In
            </a>
            <a href="{{ route('kb.mobile.index') }}" 
               class="inline-flex items-center bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-colors font-semibold">
                Kembali ke Menu Utama
                <i class="fas fa-home ml-3"></i>
            </a>
        </div>
    </div>
@endsection
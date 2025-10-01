@extends('layouts.app')

@section('content')
    {{-- Highlight Section --}}
    <section class="text-center mb-12">
        <h1 class="text-3xl font-bold mb-4">Selamat Datang di Knowledge Base KelolaHR</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Pusat informasi resmi untuk memahami fitur dan panduan penggunaan KelolaHR,
            baik untuk Admin (Website) maupun Karyawan (Aplikasi Mobile).
        </p>

        <div class="mt-6 space-x-4">
            <a href="{{ url('/website') }}" {{-- PERUBAHAN: Menjadi /website --}}
               class="bg-blue-600 text-white px-5 py-3 rounded-lg shadow hover:bg-blue-700">
               Panduan Website (Admin/HR)
            </a>
            <a href="{{ url('/mobile') }}" 
               class="bg-green-600 text-white px-5 py-3 rounded-lg shadow hover:bg-green-700">
               Panduan Aplikasi Mobile (Karyawan)
            </a>
        </div>
    </section>

    {{-- Kategori Utama --}}
    <section>
        <h2 class="text-2xl font-semibold mb-6 text-center">Jelajahi Berdasarkan Modul</h2>
        
        <div class="grid md:grid-cols-3 gap-6">
            {{-- Modul Master Data --}}
            <a href="{{ url('/website/master-data') }}" {{-- Tetap ke master data --}}
               class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <div class="text-blue-600 text-3xl mb-4">📊</div>
                <h3 class="text-lg font-bold">Master Data</h3>
                <p class="text-sm text-gray-600">Manajemen lokasi, cabang, divisi, jabatan, dan karyawan.</p>
            </a>

            {{-- Modul Kehadiran --}}
            <a href="{{ url('/website/kehadiran') }}" 
               class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <div class="text-green-600 text-3xl mb-4">⏰</div>
                <h3 class="text-lg font-bold">Kehadiran</h3>
                <p class="text-sm text-gray-600">Jadwal kerja, absensi, cuti, lembur, dan laporan kehadiran.</p>
            </a>

            {{-- Modul Payroll --}}
            <a href="{{ url('/website/payroll') }}" 
               class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <div class="text-yellow-600 text-3xl mb-4">💰</div>
                <h3 class="text-lg font-bold">Payroll</h3>
                <p class="text-sm text-gray-600">Reimbursement, bonus, THR, kategori bonus, dan laporan payroll.</p>
            </a>
        </div>
    </section>
@endsection
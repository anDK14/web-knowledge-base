@extends('layouts.app')

@section('content')
    <section class="text-center mb-12">
        <h1 class="text-3xl font-bold mb-4">📋 Panduan Website KelolaHR</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Panduan lengkap untuk Admin dan HR dalam mengelola sistem KelolaHR melalui website.
        </p>
    </section>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($modules as $module)
        @php
            // Mapping nama modul ke URL
            $urlMap = [
                'Modul Master Data' => 'master-data',
                'Modul Kehadiran' => 'kehadiran',
                'Modul Pemberitahuan' => 'pemberitahuan',
                'Modul Payroll' => 'payroll',
                'Modul Inventory' => 'inventory',
                'Modul Surat' => 'surat',
                'Modul Manpower' => 'manpower',
                'Modul Pelanggaran' => 'pelanggaran',
                'Modul Task' => 'task',
                'Modul Logbook' => 'logbook',
                'Modul Penilaian 360' => 'penilaian-360',
                'Modul Pengaturan' => 'pengaturan'
            ];
            
            // Mapping nama modul ke icon
            $iconMap = [
                'Modul Master Data' => '📊',
                'Modul Kehadiran' => '⏰',
                'Modul Pemberitahuan' => '🔔',
                'Modul Payroll' => '💰',
                'Modul Inventory' => '📦',
                'Modul Surat' => '📄',
                'Modul Manpower' => '👥',
                'Modul Pelanggaran' => '⚠️',
                'Modul Task' => '✅',
                'Modul Logbook' => '📝',
                'Modul Penilaian 360' => '🔄',
                'Modul Pengaturan' => '⚙️'
            ];
            
            // Mapping nama modul ke warna
            $colorMap = [
                'Modul Master Data' => 'blue',
                'Modul Kehadiran' => 'green',
                'Modul Pemberitahuan' => 'purple',
                'Modul Payroll' => 'yellow',
                'Modul Inventory' => 'indigo',
                'Modul Surat' => 'red',
                'Modul Manpower' => 'orange',
                'Modul Pelanggaran' => 'pink',
                'Modul Task' => 'teal',
                'Modul Logbook' => 'cyan',
                'Modul Penilaian 360' => 'lime',
                'Modul Pengaturan' => 'gray'
            ];
            
            $url = '/website/' . ($urlMap[$module->name] ?? strtolower(str_replace(['Modul ', ' '], ['', '-'], $module->name)));
            $icon = $iconMap[$module->name] ?? '📊';
            $color = $colorMap[$module->name] ?? 'blue';
        @endphp
        
        <a href="{{ url($url) }}" 
           class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <div class="text-{{ $color }}-600 text-3xl mb-4">{{ $icon }}</div>
            <h3 class="text-lg font-bold">{{ str_replace('Modul ', '', $module->name) }}</h3>
            <p class="text-sm text-gray-600">{{ $module->description }}</p>
        </a>
        @endforeach
    </div>

    <div class="mt-10">
        <a href="{{ url('/') }}" class="text-blue-600 hover:underline">← Kembali ke Beranda</a>
    </div>
@endsection
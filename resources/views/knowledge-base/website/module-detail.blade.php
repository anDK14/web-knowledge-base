{{-- resources/views/knowledge-base/website/module-detail.blade.php --}}
@extends('layouts.app')

@section('content')
    @php
        // Mapping icon untuk setiap modul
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

        // Mapping warna untuk setiap modul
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

        $icon = $iconMap[$module->name] ?? '📊';
        $color = $colorMap[$module->name] ?? 'blue';
    @endphp

    <h1 class="text-2xl font-bold mb-6">{{ $icon }} {{ str_replace('Modul ', '', $module->name) }}</h1>
    <p class="text-gray-600 mb-8">
        {{ $module->description }}
    </p>

    <div class="grid md:grid-cols-2 gap-6">
        @forelse($submodules as $submodule)
        @php
            // Mapping icon untuk submodul
            $submoduleIcons = [
                // Master Data
                'Manajemen Lokasi' => '🏢',
                'Manajemen Cabang' => '🏬',
                'Manajemen Divisi' => '📂',
                'Manajemen Karyawan' => '👨‍💼',
                'Manajemen Jabatan' => '🎯',
                
                // Kehadiran
                'Hari Kerja Bulanan' => '📅',
                'Manajemen Jadwal' => '⏰',
                'Assignment Jadwal' => '📋',
                'Manajemen Koreksi Kehadiran' => '✏️',
                'Manajemen Cuti Alasan Penting' => '🏥',
                'Manajemen Leave' => '🌴',
                'Manajemen Lembur' => '💼',
                'Laporan Kehadiran' => '📊',
                'Perjalanan Dinas' => '✈️'
            ];

            $submoduleIcon = $submoduleIcons[$submodule->name] ?? '📄';
            $moduleSlug = strtolower(str_replace(['Modul ', ' '], ['', '-'], $module->name));
            $submoduleSlug = strtolower(str_replace(' ', '-', $submodule->name));
        @endphp
        
        <a href="{{ url("/website/{$moduleSlug}/{$submoduleSlug}") }}" 
           class="block bg-white p-6 rounded-xl shadow hover:shadow-lg transition border-l-4 border-{{ $color }}-500">
            <h2 class="text-lg font-bold">{{ $submoduleIcon }} {{ $submodule->name }}</h2>
            <p class="text-sm text-gray-600 mt-2">{{ $submodule->description }}</p>
        </a>
        @empty
        <div class="col-span-2 text-center py-8">
            <p class="text-gray-500">Tidak ada submodul tersedia.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-10">
        <a href="{{ url('/website') }}" class="text-blue-600 hover:underline">← Kembali ke Knowledge Base</a>
    </div>
@endsection
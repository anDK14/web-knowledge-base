@extends('layouts.app')

@section('content')
    @if(!isset($module))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <p>Module tidak ditemukan.</p>
        </div>
    @else
        <h1 class="text-2xl font-bold mb-6">📊 {{ str_replace('Modul ', '', $module->name) }}</h1>
        <p class="text-gray-600 mb-8">
            {{ $module->description }}
        </p>

        <div class="grid md:grid-cols-2 gap-6">
            @forelse($submodules as $submodule)
            @php
                // Mapping nama submodul ke URL
                $urlMap = [
                    'Manajemen Lokasi' => 'manajemen-lokasi',
                    'Manajemen Cabang' => 'manajemen-cabang',
                    'Manajemen Divisi' => 'manajemen-divisi',
                    'Manajemen Karyawan' => 'manajemen-karyawan',
                    'Manajemen Jabatan' => 'manajemen-jabatan'
                ];
                
                // Mapping nama submodul ke icon
                $iconMap = [
                    'Manajemen Lokasi' => '🏢',
                    'Manajemen Cabang' => '🏬',
                    'Manajemen Divisi' => '📂',
                    'Manajemen Karyawan' => '👨‍💼',
                    'Manajemen Jabatan' => '🎯'
                ];
                
                $url = '/website/master-data/' . ($urlMap[$submodule->name] ?? strtolower(str_replace(' ', '-', $submodule->name)));
                $icon = $iconMap[$submodule->name] ?? '📊';
            @endphp
            
            <a href="{{ url($url) }}" 
               class="block bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h2 class="text-lg font-bold">{{ $icon }} {{ $submodule->name }}</h2>
                <p class="text-sm text-gray-600 mt-2">{{ $submodule->description }}</p>
            </a>
            @empty
            <div class="col-span-2 text-center py-8">
                <p class="text-gray-500">Tidak ada submodul tersedia.</p>
            </div>
            @endforelse
        </div>
    @endif

    <div class="mt-10">
        <a href="{{ url('/website') }}" class="text-blue-600 hover:underline">← Kembali ke Knowledge Base</a>
    </div>
@endsection
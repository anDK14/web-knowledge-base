@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Judul Halaman -->
        <h1 class="text-3xl font-bold mb-4">🎯 Manajemen Jabatan</h1>
        <p class="text-gray-600 mb-6">
            Modul ini digunakan untuk mengelola struktur jabatan atau posisi dalam perusahaan. 
            Admin dapat mendefinisikan jabatan, level, wewenang, serta mengatur tunjangan dan benefit untuk setiap jabatan.
        </p>

        <!-- Highlight Section -->
        <div class="bg-red-50 p-6 rounded-lg border border-red-200 mb-8">
            <h2 class="text-xl font-semibold text-red-700 mb-2">✨ Fitur Utama</h2>
            <ul class="list-disc list-inside text-gray-700 space-y-1">
                <li>Buat struktur jabatan dengan level yang jelas</li>
                <li>Edit informasi jabatan (nama, level, deskripsi)</li>
                <li>Atur wewenang dan akses sistem untuk setiap jabatan</li>
                <li>Hapus jabatan yang sudah tidak digunakan</li>
                <li>Integrasi dengan modul <strong>Karyawan</strong> dan <strong>Payroll</strong></li>
                <li>Atur tunjangan jabatan dan benefit lainnya</li>
            </ul>
        </div>

        <!-- Panduan Langkah -->
        <h2 class="text-2xl font-bold mb-4">📖 Panduan Penggunaan</h2>
        <ol class="list-decimal list-inside space-y-2 text-gray-700 mb-8">
            <li>Masuk ke menu <strong>Master Data > Manajemen Jabatan</strong>.</li>
            <li>Klik tombol <strong>Tambah Jabatan</strong> untuk membuat jabatan baru.</li>
            <li>Isi detail jabatan (nama, kode, level, deskripsi tugas).</li>
            <li>Atur wewenang akses modul sistem untuk jabatan tersebut.</li>
            <li>Tentukan tunjangan dan benefit yang melekat pada jabatan.</li>
            <li>Simpan perubahan untuk menyimpan data ke sistem.</li>
            <li>Gunakan fitur drag & drop untuk mengatur hierarki jabatan.</li>
        </ol>

        <!-- Informasi Level Jabatan -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8">
            <h3 class="font-semibold text-blue-800 mb-2">🏢 Struktur Level Jabatan</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                <div class="text-center">
                    <div class="font-bold">Level 1</div>
                    <div class="text-blue-600">Direktur</div>
                </div>
                <div class="text-center">
                    <div class="font-bold">Level 2</div>
                    <div class="text-green-600">Manager</div>
                </div>
                <div class="text-center">
                    <div class="font-bold">Level 3</div>
                    <div class="text-yellow-600">Supervisor</div>
                </div>
                <div class="text-center">
                    <div class="font-bold">Level 4</div>
                    <div class="text-gray-600">Staff</div>
                </div>
            </div>
        </div>

        <!-- Contoh Tampilan -->
        <h2 class="text-2xl font-bold mb-4">🖼️ Contoh Tampilan</h2>
        <div class="bg-white border rounded-lg shadow p-6 mb-8">
            <img src="https://via.placeholder.com/800x400?text=Screenshot+Manajemen+Jabatan" 
                 alt="Contoh Manajemen Jabatan" 
                 class="rounded-lg border">
            <p class="text-sm text-gray-500 mt-3">Contoh tampilan struktur jabatan dalam sistem KelolaHR.</p>
        </div>

        <!-- Navigasi Bawah -->
        <div class="flex justify-between items-center">
            <a href="{{ url('/website/master-data') }}" 
               class="text-blue-600 hover:underline">← Kembali ke Master Data</a>
            
            <a href="{{ url('/website/master-data/manajemen-lokasi') }}" 
               class="text-blue-600 hover:underline">Kembali ke: Manajemen Lokasi →</a>
        </div>
    </div>
@endsection
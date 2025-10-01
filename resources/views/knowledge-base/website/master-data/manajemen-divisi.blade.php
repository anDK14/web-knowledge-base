@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Judul Halaman -->
        <h1 class="text-3xl font-bold mb-4">📂 Manajemen Divisi</h1>
        <p class="text-gray-600 mb-6">
            Modul ini digunakan untuk mengelola struktur divisi dalam perusahaan. Admin dapat membuat, 
            mengedit, atau menghapus divisi serta mengatur hierarki dan hubungan antar divisi.
        </p>

        <!-- Highlight Section -->
        <div class="bg-purple-50 p-6 rounded-lg border border-purple-200 mb-8">
            <h2 class="text-xl font-semibold text-purple-700 mb-2">✨ Fitur Utama</h2>
            <ul class="list-disc list-inside text-gray-700 space-y-1">
                <li>Buat struktur divisi dengan hierarki yang jelas</li>
                <li>Edit informasi divisi (nama, deskripsi, parent divisi)</li>
                <li>Hapus divisi yang sudah tidak digunakan</li>
                <li>Atur kepala divisi dari data karyawan</li>
                <li>Integrasi dengan modul <strong>Cabang</strong> dan <strong>Karyawan</strong></li>
            </ul>
        </div>

        <!-- Panduan Langkah -->
        <h2 class="text-2xl font-bold mb-4">📖 Panduan Penggunaan</h2>
        <ol class="list-decimal list-inside space-y-2 text-gray-700 mb-8">
            <li>Masuk ke menu <strong>Master Data > Manajemen Divisi</strong>.</li>
            <li>Klik tombol <strong>Tambah Divisi</strong> untuk membuat data baru.</li>
            <li>Isi detail divisi (nama, kode, deskripsi, divisi induk).</li>
            <li>Pilih kepala divisi dari daftar karyawan yang tersedia.</li>
            <li>Tentukan cabang tempat divisi tersebut berada.</li>
            <li>Simpan perubahan untuk menyimpan data ke sistem.</li>
            <li>Gunakan drag & drop untuk mengatur hierarki divisi.</li>
        </ol>

        <!-- Contoh Tampilan -->
        <h2 class="text-2xl font-bold mb-4">🖼️ Contoh Tampilan</h2>
        <div class="bg-white border rounded-lg shadow p-6 mb-8">
            <img src="https://via.placeholder.com/800x400?text=Screenshot+Manajemen+Divisi" 
                 alt="Contoh Manajemen Divisi" 
                 class="rounded-lg border">
            <p class="text-sm text-gray-500 mt-3">Contoh tampilan struktur divisi dalam sistem KelolaHR.</p>
        </div>

        <!-- Navigasi Bawah -->
        <div class="flex justify-between items-center">
            <a href="{{ url('/website/master-data') }}" 
               class="text-blue-600 hover:underline">← Kembali ke Master Data</a>
            
            <a href="{{ url('/website/master-data/manajemen-karyawan') }}" 
               class="text-blue-600 hover:underline">Lanjut ke: Manajemen Karyawan →</a>
        </div>
    </div>
@endsection
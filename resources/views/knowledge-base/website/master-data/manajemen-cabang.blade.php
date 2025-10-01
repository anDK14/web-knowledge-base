@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Judul Halaman -->
        <h1 class="text-3xl font-bold mb-4">🏬 Manajemen Cabang</h1>
        <p class="text-gray-600 mb-6">
            Modul ini digunakan untuk mengelola data cabang perusahaan. Admin dapat menambahkan, mengedit, 
            atau menghapus cabang serta mengatur hubungannya dengan lokasi dan divisi.
        </p>

        <!-- Highlight Section -->
        <div class="bg-green-50 p-6 rounded-lg border border-green-200 mb-8">
            <h2 class="text-xl font-semibold text-green-700 mb-2">✨ Fitur Utama</h2>
            <ul class="list-disc list-inside text-gray-700 space-y-1">
                <li>Tambah cabang baru dengan detail lengkap</li>
                <li>Edit informasi cabang (nama, alamat, telepon, email)</li>
                <li>Hapus cabang yang sudah tidak aktif</li>
                <li>Integrasi dengan modul <strong>Lokasi</strong> dan <strong>Divisi</strong></li>
                <li>Atur manager cabang dari data karyawan</li>
            </ul>
        </div>

        <!-- Panduan Langkah -->
        <h2 class="text-2xl font-bold mb-4">📖 Panduan Penggunaan</h2>
        <ol class="list-decimal list-inside space-y-2 text-gray-700 mb-8">
            <li>Masuk ke menu <strong>Master Data > Manajemen Cabang</strong>.</li>
            <li>Klik tombol <strong>Tambah Cabang</strong> untuk membuat data baru.</li>
            <li>Isi detail cabang (nama, alamat, telepon, email, lokasi).</li>
            <li>Pilih manager cabang dari daftar karyawan yang tersedia.</li>
            <li>Simpan perubahan untuk menyimpan data ke sistem.</li>
            <li>Gunakan ikon <strong>Edit</strong> untuk mengubah data cabang.</li>
            <li>Gunakan ikon <strong>Hapus</strong> jika cabang sudah tidak aktif.</li>
        </ol>

        <!-- Contoh Tampilan -->
        <h2 class="text-2xl font-bold mb-4">🖼️ Contoh Tampilan</h2>
        <div class="bg-white border rounded-lg shadow p-6 mb-8">
            <img src="https://via.placeholder.com/800x400?text=Screenshot+Manajemen+Cabang" 
                 alt="Contoh Manajemen Cabang" 
                 class="rounded-lg border">
            <p class="text-sm text-gray-500 mt-3">Contoh tampilan daftar cabang dalam sistem KelolaHR.</p>
        </div>

        <!-- Navigasi Bawah -->
        <div class="flex justify-between items-center">
            <a href="{{ url('/website/master-data') }}" 
               class="text-blue-600 hover:underline">← Kembali ke Master Data</a>
            
            <a href="{{ url('/website/master-data/manajemen-divisi') }}" 
               class="text-blue-600 hover:underline">Lanjut ke: Manajemen Divisi →</a>
        </div>
    </div>
@endsection
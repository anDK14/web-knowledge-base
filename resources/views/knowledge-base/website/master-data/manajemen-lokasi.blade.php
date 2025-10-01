@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Judul Halaman -->
        <h1 class="text-3xl font-bold mb-4">🏢 Manajemen Lokasi</h1>
        <p class="text-gray-600 mb-6">
            Modul ini digunakan untuk mengatur lokasi kantor atau unit kerja perusahaan. 
            Dengan fitur ini, Admin dapat menambahkan, mengedit, atau menghapus data lokasi yang akan digunakan 
            sebagai referensi dalam pengelolaan cabang, divisi, maupun karyawan.
        </p>

        <!-- Highlight Section -->
        <div class="bg-blue-50 p-6 rounded-lg border border-blue-200 mb-8">
            <h2 class="text-xl font-semibold text-blue-700 mb-2">✨ Fitur Utama</h2>
            <ul class="list-disc list-inside text-gray-700 space-y-1">
                <li>Tambah lokasi baru (misal: Kantor Pusat, Cabang Jakarta, Gudang Surabaya)</li>
                <li>Edit informasi lokasi (nama, alamat, deskripsi)</li>
                <li>Hapus lokasi yang sudah tidak digunakan</li>
                <li>Integrasi dengan modul <strong>Cabang</strong> dan <strong>Karyawan</strong></li>
            </ul>
        </div>

        <!-- Panduan Langkah -->
        <h2 class="text-2xl font-bold mb-4">📖 Panduan Penggunaan</h2>
        <ol class="list-decimal list-inside space-y-2 text-gray-700 mb-8">
            <li>Masuk ke menu <strong>Master Data > Manajemen Lokasi</strong>.</li>
            <li>Klik tombol <strong>Tambah Lokasi</strong> untuk membuat data baru.</li>
            <li>Isi detail lokasi (nama, alamat, deskripsi, koordinat bila perlu).</li>
            <li>Simpan perubahan untuk menyimpan data ke sistem.</li>
            <li>Gunakan ikon <strong>Edit</strong> untuk mengubah data lokasi yang ada.</li>
            <li>Gunakan ikon <strong>Hapus</strong> jika lokasi sudah tidak digunakan.</li>
        </ol>

        <!-- Contoh Tampilan -->
        <h2 class="text-2xl font-bold mb-4">🖼️ Contoh Tampilan</h2>
        <div class="bg-white border rounded-lg shadow p-6 mb-8">
            <img src="https://via.placeholder.com/800x400?text=Screenshot+Manajemen+Lokasi" 
                 alt="Contoh Manajemen Lokasi" 
                 class="rounded-lg border">
            <p class="text-sm text-gray-500 mt-3">Contoh tampilan daftar lokasi dalam sistem KelolaHR.</p>
        </div>

        <!-- Navigasi Bawah -->
        <div class="flex justify-between items-center">
            <a href="{{ url('/website/master-data') }}" 
               class="text-blue-600 hover:underline">← Kembali ke Master Data</a>
            
            <a href="{{ url('/website/master-data/manajemen-cabang') }}" 
               class="text-blue-600 hover:underline">Lanjut ke: Manajemen Cabang →</a>
        </div>
    </div>
@endsection
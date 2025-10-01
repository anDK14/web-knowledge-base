@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Judul Halaman -->
        <h1 class="text-3xl font-bold mb-4">👨‍💼 Manajemen Karyawan</h1>
        <p class="text-gray-600 mb-6">
            Modul ini digunakan untuk mengelola data karyawan perusahaan secara lengkap. Mulai dari data personal, 
            kontak, hingga informasi pekerjaan seperti divisi, jabatan, dan status karyawan.
        </p>

        <!-- Highlight Section -->
        <div class="bg-orange-50 p-6 rounded-lg border border-orange-200 mb-8">
            <h2 class="text-xl font-semibold text-orange-700 mb-2">✨ Fitur Utama</h2>
            <ul class="list-disc list-inside text-gray-700 space-y-1">
                <li>Tambah data karyawan baru dengan informasi lengkap</li>
                <li>Edit profil karyawan (data personal, kontak, pekerjaan)</li>
                <li>Non-aktifkan karyawan yang sudah resign</li>
                <li>Upload foto profil dan dokumen pendukung</li>
                <li>Integrasi dengan semua modul sistem KelolaHR</li>
                <li>Ekspor data karyawan untuk keperluan laporan</li>
            </ul>
        </div>

        <!-- Panduan Langkah -->
        <h2 class="text-2xl font-bold mb-4">📖 Panduan Penggunaan</h2>
        <ol class="list-decimal list-inside space-y-2 text-gray-700 mb-8">
            <li>Masuk ke menu <strong>Master Data > Manajemen Karyawan</strong>.</li>
            <li>Klik tombol <strong>Tambah Karyawan</strong> untuk merekrut karyawan baru.</li>
            <li>Isi data personal (NIK, nama, tempat/tanggal lahir, alamat).</li>
            <li>Isi data kontak (email, telepon, emergency contact).</li>
            <li>Pilih divisi, jabatan, cabang, dan atasan langsung.</li>
            <li>Upload foto profil dan dokumen yang diperlukan.</li>
            <li>Simpan data untuk menyelesaikan proses input.</li>
        </ol>

        <!-- Informasi Penting -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-8">
            <h3 class="font-semibold text-yellow-800 mb-2">💡 Informasi Penting</h3>
            <ul class="list-disc list-inside text-yellow-700 space-y-1">
                <li>NIK (Nomor Induk Karyawan) bersifat unik dan tidak boleh duplikat</li>
                <li>Email digunakan untuk login ke sistem KelolaHR</li>
                <li>Pastikan data atasan langsung sudah terdaftar di sistem</li>
                <li>Karyawan yang dinon-aktifkan tidak dapat mengakses sistem</li>
            </ul>
        </div>

        <!-- Contoh Tampilan -->
        <h2 class="text-2xl font-bold mb-4">🖼️ Contoh Tampilan</h2>
        <div class="bg-white border rounded-lg shadow p-6 mb-8">
            <img src="https://via.placeholder.com/800x400?text=Screenshot+Manajemen+Karyawan" 
                 alt="Contoh Manajemen Karyawan" 
                 class="rounded-lg border">
            <p class="text-sm text-gray-500 mt-3">Contoh tampilan daftar karyawan dalam sistem KelolaHR.</p>
        </div>

        <!-- Navigasi Bawah -->
        <div class="flex justify-between items-center">
            <a href="{{ url('/website/master-data') }}" 
               class="text-blue-600 hover:underline">← Kembali ke Master Data</a>
            
            <a href="{{ url('/website/master-data/manajemen-jabatan') }}" 
               class="text-blue-600 hover:underline">Lanjut ke: Manajemen Jabatan →</a>
        </div>
    </div>
@endsection
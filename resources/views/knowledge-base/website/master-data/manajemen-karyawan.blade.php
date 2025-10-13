@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <h3>Fitur yang Tersedia</h3>
    <ul>
        <li><strong>Tambah Data Karyawan</strong>: Menambahkan karyawan baru ke dalam sistem</li>
        <li><strong>Edit Data Karyawan</strong>: Memperbarui informasi karyawan yang sudah ada</li>
        <li><strong>Nonaktifkan Karyawan</strong>: Menonaktifkan akun karyawan yang sudah tidak aktif</li>
        <li><strong>Import Data Karyawan</strong>: Mengimpor data karyawan dalam format Excel</li>
        <li><strong>Export Data Karyawan</strong>: Mengekspor data karyawan untuk keperluan backup</li>
    </ul>
@endsection

@section('panduan-langkah')
    <h3>Langkah-langkah Penggunaan</h3>
    
    <h4>1. Menambah Karyawan Baru</h4>
    <ol>
        <li>Klik tombol "Tambah Karyawan" di pojok kanan atas</li>
        <li>Isi form data karyawan dengan lengkap</li>
        <li>Upload foto profil (opsional)</li>
        <li>Klik "Simpan" untuk menyimpan data</li>
    </ol>

    <h4>2. Mengedit Data Karyawan</h4>
    <ol>
        <li>Cari karyawan yang ingin diedit menggunakan fitur pencarian</li>
        <li>Klik ikon edit pada baris data karyawan</li>
        <li>Perbaharui data yang diperlukan</li>
        <li>Klik "Update" untuk menyimpan perubahan</li>
    </ol>

    <h4>3. Import Data Karyawan</h4>
    <ol>
        <li>Download template Excel yang disediakan</li>
        <li>Isi template dengan data karyawan</li>
        <li>Klik "Import Data" dan pilih file Excel</li>
        <li>Sistem akan memvalidasi dan mengimpor data</li>
    </ol>
@endsection

@section('contoh-tampilan')
    <h3>Contoh Tampilan Antarmuka</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
        <div>
            <h4 class="font-semibold mb-2">Daftar Karyawan</h4>
            <div class="bg-gray-100 p-4 rounded-lg border">
                <p class="text-sm text-gray-600 text-center">
                    [Gambar: Tampilan daftar karyawan dengan kolom Nama, NIK, Jabatan, Divisi]
                </p>
            </div>
        </div>
        <div>
            <h4 class="font-semibold mb-2">Form Tambah Karyawan</h4>
            <div class="bg-gray-100 p-4 rounded-lg border">
                <p class="text-sm text-gray-600 text-center">
                    [Gambar: Form input data karyawan dengan field lengkap]
                </p>
            </div>
        </div>
    </div>

    <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
        <p class="text-sm text-yellow-800">
            <strong>Tip:</strong> Pastikan semua data karyawan diisi dengan lengkap dan valid untuk menghindari kesalahan dalam proses payroll dan absensi.
        </p>
    </div>
@endsection
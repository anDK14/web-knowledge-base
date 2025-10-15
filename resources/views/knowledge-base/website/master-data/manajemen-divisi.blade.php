@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Tambah Divisi Baru',
                'description' => 'Membuat divisi baru beserta sub divisi dalam struktur organisasi'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Kelola Sub Divisi',
                'description' => 'Menambah dan mengelola sub divisi dalam setiap divisi'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Edit Data Divisi',
                'description' => 'Memperbarui informasi divisi dan sub divisi yang sudah ada'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Aktif/Nonaktif Divisi',
                'description' => 'Mengubah status aktif atau nonaktif divisi'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Detail Sub Divisi',
                'description' => 'Melihat rincian lengkap sub divisi dalam setiap departemen'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Akses Menu -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Divisi',
            'steps' => [
                'Pada tampilan Home Page, klik tombol ☰ di sebelah kiri atas platform',
                'Klik kotak pencarian dan ketik keyword "Manajemen Divisi"',
                'Klik hasil pencarian yang ditemukan untuk masuk ke dashboard Manajemen Divisi'
            ]
        ])

        <!-- Menambah Divisi Baru -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Menambah Divisi Baru',
            'steps' => [
                'Klik tombol "Tambah Divisi" di pojok kanan atas',
                'Input nama divisi utama pada kotak "Nama Divisi"',
                'Tambahkan sub divisi pada kotak "Subdivisi"',
                'Klik tombol "Simpan" untuk menyimpan data divisi',
                'Tampilan akan kembali ke halaman Data Divisi dengan data baru tersimpan'
            ]
        ])

        <!-- Mengelola Sub Divisi -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Mengelola Sub Divisi',
            'steps' => [
                'Klik tombol ⋮ pada kolom divisi yang ingin dikelola',
                'Pilih "Detail" untuk melihat sub divisi',
                'Pada halaman Detail Subdivisi, klik tombol "Tambah" untuk menambah sub divisi baru',
                'Klik ikon edit ✎ untuk mengubah nama sub divisi',
                'Atur susunan sub divisi sesuai kebutuhan struktur organisasi'
            ]
        ])

        <!-- Menggunakan Fitur Pencarian dan Filter -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Menggunakan Fitur Pencarian dan Filter',
            'steps' => [
                'Gunakan kotak "Search" untuk mencari divisi dengan keyword tertentu',
                'Gunakan "Tools Show" di kiri atas untuk mengatur jumlah data yang ditampilkan',
                'Pilih tampilan data: 10, 25, 50, atau All sesuai kebutuhan'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Manajemen Divisi',
                'imageSrc' => 'images/kb/manajemen-divisi/dashboard-divisi.png',
                'imageAlt' => 'Dashboard Manajemen Divisi',
                'description' => 'Tampilan daftar divisi dengan fitur pencarian dan pengaturan tampilan data'
            ])
            
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Divisi',
                'imageSrc' => 'images/kb/manajemen-divisi/form-tambah-divisi.png',
                'imageAlt' => 'Form Tambah Divisi',
                'description' => 'Form untuk menambah divisi baru beserta sub divisi'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Detail Sub Divisi',
                'imageSrc' => 'images/kb/manajemen-divisi/detail-subdivisi.png',
                'imageAlt' => 'Detail Sub Divisi',
                'description' => 'Halaman detail untuk mengelola sub divisi dalam suatu divisi'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Menu Aksi Divisi',
                'imageSrc' => 'images/kb/manajemen-divisi/menu-aksi.png',
                'imageAlt' => 'Menu Aksi Divisi',
                'description' => 'Tombol aksi untuk mengedit, menonaktifkan, dan melihat detail divisi'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penting:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Pastikan struktur divisi dan sub divisi sesuai dengan organisasi perusahaan</li>
            <li>• Gunakan nama divisi yang jelas dan mudah dipahami</li>
            <li>• Nonaktifkan divisi yang sudah tidak digunakan daripada menghapusnya</li>
            <li>• Manfaatkan fitur search untuk menemukan divisi dengan cepat</li>
            <li>• Update data divisi secara berkala mengikuti perubahan struktur organisasi</li>
        </ul>
    </div>
@endsection
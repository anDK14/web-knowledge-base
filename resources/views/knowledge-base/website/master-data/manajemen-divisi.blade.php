@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Tambah Divisi Baru',
                'description' => 'Menambahkan data divisi baru beserta rincian subdivisi yang dimiliki oleh masing-masing divisi.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Edit Data Divisi',
                'description' => 'Mengubah atau memperbarui informasi divisi atau subdivisi yang sudah ada.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Hapus Data Divisi',
                'description' => 'Menghapus data divisi dari sistem.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Aktif/Nonaktif Divisi',
                'description' => 'Mengubah status aktif atau nonaktif pada divisi tertentu.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Kelola Subdivisi',
                'description' => 'Menambahkan, mengedit, atau menghapus subdivisi yang berada di bawah divisi utama.'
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
                'Pada halaman utama (Home Page), klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian dan ketik: “Manajemen Divisi”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke Dashboard Manajemen Divisi.'
            ]
        ])

        <!-- Tampilan Dashboard Divisi -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Divisi',
            'steps' => [
                'Show Entries: menentukan jumlah data yang ingin ditampilkan (10, 25, 50, All).',
                'Search: fitur pencarian untuk menemukan data divisi atau subdivisi berdasarkan kata kunci tertentu.',
                'Tabel Data Divisi: menampilkan daftar divisi beserta subdivisi yang telah diinput.',
                'Tombol Aksi: setiap baris data memiliki tombol untuk Detail, Edit, Delete, dan Active/Deactive.'
            ]
        ])

        <!-- Menambahkan Data Divisi Baru -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambahkan Data Divisi Baru',
            'steps' => [
                'Klik tombol Tambah ( + ) untuk menambah data divisi baru.',
                'Akan muncul halaman Tambah Divisi dengan form input data.',
                [
                    'main' => 'Isi kolom data sesuai kebutuhan:',
                    'sub' => [
                        'Nama Divisi: masukkan nama divisi utama.',
                        'Subdivisi: input beberapa subdivisi dalam satu divisi jika diperlukan.'
                    ]
                ],
                'Setelah seluruh data terisi dengan benar, klik tombol Simpan.',
                'Sistem akan mengarahkan kembali ke halaman utama, dan data baru otomatis muncul di tabel.'
            ]
        ])

        <!-- Melihat dan Mengelola Detail Subdivisi -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Melihat dan Mengelola Detail Subdivisi',
            'steps' => [
                'Klik tombol Detail pada salah satu divisi untuk melihat daftar subdivisi di dalamnya.',
                [
                    'main' => 'Pada halaman Detail Subdivisi, Anda dapat:',
                    'sub' => [
                        'Klik tombol Tambah (+) untuk menambahkan subdivisi baru.',
                        'Klik tombol Edit (✎) untuk mengubah nama subdivisi yang sudah ada.'
                    ]
                ]
            ]
        ])

        <!-- Aksi Pengelolaan Data Divisi -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 5,
            'title' => 'Aksi Pengelolaan Data Divisi',
            'steps' => [
                'Edit: mengubah atau memperbarui informasi nama divisi atau subdivisi.',
                'Delete: menghapus data divisi dari sistem.',
                'Active/Deactive: mengubah status aktif divisi (misalnya jika divisi sudah tidak beroperasi).'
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
                'description' => 'Menampilkan daftar divisi dan subdivisi lengkap dengan fitur Show Entries, Search, dan tombol aksi.'
            ])
            
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Divisi',
                'imageSrc' => 'images/kb/manajemen-divisi/form-tambah-divisi.png',
                'imageAlt' => 'Form Tambah Divisi',
                'description' => 'Halaman input data divisi dan subdivisi baru.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Detail Subdivisi',
                'imageSrc' => 'images/kb/manajemen-divisi/detail-subdivisi.png',
                'imageAlt' => 'Detail Subdivisi',
                'description' => 'Menampilkan rincian subdivisi dalam satu divisi dan menyediakan tombol untuk menambah atau mengedit subdivisi.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan fitur Search untuk mempercepat pencarian divisi atau subdivisi tertentu.</li>
            <li>• Pastikan semua kolom wajib diisi saat menambahkan data divisi baru.</li>
            <li>• Cek kembali data sebelum mengedit atau menghapus agar tidak terjadi kesalahan.</li>
            <li>• Pastikan Anda memiliki hak akses yang sesuai untuk menambah, mengedit, atau menonaktifkan divisi.</li>
        </ul>
        
        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kendala dalam penggunaan fitur Manajemen Divisi, silakan hubungi tim IT atau admin sistem perusahaan Anda.
            </p>
        </div>
    </div>
@endsection

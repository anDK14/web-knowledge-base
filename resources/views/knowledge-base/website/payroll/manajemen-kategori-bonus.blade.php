@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Pengelolaan Jenis Bonus',
                'description' => 'Mengatur dan mendefinisikan seluruh kategori bonus yang digunakan dalam sistem perusahaan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Kustomisasi Sesuai Kebijakan',
                'description' => 'Memungkinkan perusahaan membuat, mengedit, atau menonaktifkan kategori bonus sesuai kebijakan yang berlaku.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Integrasi dengan Modul Bonus',
                'description' => 'Setiap kategori bonus yang dibuat otomatis dapat digunakan dalam Manajemen Bonus untuk pengaturan dan distribusi bonus karyawan.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Kategori Bonus',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen Kategori Bonus”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke Dashboard Manajemen Kategori Bonus.',
                'Alternatif lain, buka menu Modul Payroll, lalu pilih Manajemen Kategori Bonus dari daftar menu yang tersedia.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Manajemen Kategori Bonus',
            'steps' => [
                'Dashboard ini menampilkan daftar seluruh kategori bonus yang telah terdaftar di sistem perusahaan.',
                [
                    'main' => 'Fitur yang tersedia pada dashboard:',
                    'sub' => [
                        'Show Entries: Menentukan jumlah data yang ditampilkan (10/25/50/All).',
                        'Search: Mencari data kategori bonus berdasarkan nama atau keterangan tertentu.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambahkan Kategori Bonus Baru',
            'steps' => [
                'Klik tombol Tambah (+) pada halaman Manajemen Kategori Bonus.',
                'Muncul halaman Tambah Kategori Bonus.',
                [
                    'main' => 'Isi kolom berikut sesuai ketentuan perusahaan:',
                    'sub' => [
                        'Nama Bonus: Masukkan nama kategori bonus, misalnya Bonus Kinerja, Bonus Tahunan, atau Bonus Prestasi Proyek.'
                    ]
                ],
                'Klik tombol Simpan untuk menyimpan kategori bonus yang telah dibuat.',
                'Setelah tersimpan, sistem akan otomatis kembali ke halaman Dashboard Manajemen Kategori Bonus, dan data kategori baru akan muncul dalam tabel daftar.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Mengelola Data Kategori Bonus',
            'steps' => [
                'Pada tabel Data Kategori Bonus, terdapat tombol Aksi (⋮) di sebelah kanan setiap baris data.',
                [
                    'main' => 'Berikut fungsi dari masing-masing tombol:',
                    'sub' => [
                        'Edit: Untuk memperbarui atau mengubah nama kategori bonus yang telah dibuat sebelumnya.',
                        'Active/Deactive: Untuk mengaktifkan atau menonaktifkan kategori bonus yang sudah tidak digunakan tanpa menghapus data.',
                        'Delete: Untuk menghapus kategori bonus secara permanen dari sistem.'
                    ]
                ]
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Manajemen Kategori Bonus',
                'imageSrc' => 'images/kb/manajemen-kategori-bonus/dashboard-kategori-bonus.png',
                'imageAlt' => 'Dashboard Manajemen Kategori Bonus',
                'description' => 'Menampilkan daftar semua kategori bonus beserta status aktif atau tidak aktifnya.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Kategori Bonus',
                'imageSrc' => 'images/kb/manajemen-kategori-bonus/form-tambah-kategori-bonus.png',
                'imageAlt' => 'Form Tambah Kategori Bonus',
                'description' => 'Berisi kolom input untuk nama bonus sesuai kebutuhan perusahaan.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan penamaan kategori bonus yang konsisten agar memudahkan proses pencarian dan pelaporan.</li>
            <li>• Nonaktifkan kategori bonus yang sudah tidak digunakan agar data tetap rapi tanpa kehilangan riwayat.</li>
            <li>• Pastikan kategori bonus sudah dibuat terlebih dahulu sebelum melakukan input data pada Manajemen Bonus.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Apabila Anda mengalami kendala dalam penggunaan Dashboard Manajemen Kategori Bonus, silakan hubungi administrator HR atau tim payroll perusahaan Anda.
            </p>
        </div>
    </div>
@endsection

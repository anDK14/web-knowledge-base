@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Klasifikasi Inventaris yang Terstruktur',
                'description' => 'Menyediakan basis data utama untuk mengelompokkan seluruh jenis inventaris yang dimiliki perusahaan secara rapi dan terorganisir.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Kemudahan Pengelolaan Data',
                'description' => 'Memungkinkan admin untuk menambah, mengedit, menonaktifkan, atau menghapus jenis inventaris sesuai kebutuhan operasional.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Integrasi dengan Modul Inventori Lainnya',
                'description' => 'Setiap data jenis inventaris yang terdaftar akan otomatis terhubung dengan modul inventori lainnya seperti Manajemen Inventori Barang dan Handover Inventori.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">

        {{-- Langkah 1 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Master Jenis Inventori',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
                'Klik kolom pencarian, lalu ketik: “Master Jenis Inventori”.',
                'Pilih hasil pencarian yang muncul untuk membuka Dashboard Master Jenis Inventori.',
                'Alternatif lainnya, buka menu Modul Inventori, lalu pilih Master Jenis Inventori dari daftar menu yang tersedia.'
            ]
        ])

        {{-- Langkah 2 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Master Jenis Inventori',
            'steps' => [
                'Dashboard ini menampilkan daftar seluruh jenis inventaris yang telah terdaftar di sistem perusahaan.',
                [
                    'main' => 'Fitur utama pada tampilan dashboard:',
                    'sub' => [
                        'Show Entries: Mengatur jumlah data yang ingin ditampilkan (10/25/50/All).',
                        'Search: Memudahkan pencarian jenis inventori berdasarkan nama atau kata kunci tertentu.'
                    ]
                ]
            ]
        ])

        {{-- Langkah 3 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambah Jenis Inventori Baru',
            'steps' => [
                'Untuk menambahkan informasi baru pada daftar jenis inventaris:',
                'Klik tombol Tambah (+) pada halaman Dashboard Master Jenis Inventori.',
                'Akan muncul Form Tambah Jenis Inventori.',
                [
                    'main' => 'Isi kolom berikut:',
                    'sub' => [
                        'Nama Jenis Inventori: Masukkan nama jenis inventaris yang ingin ditambahkan (misalnya: Elektronik, Peralatan Kantor, Kendaraan, dan lain-lain).'
                    ]
                ],
                'Klik tombol Simpan (Save) untuk menyimpan data baru.',
                'Setelah disimpan, data akan otomatis muncul pada tabel Data Jenis Inventori di dashboard utama.'
            ]
        ])

        {{-- Langkah 4 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Mengelola Data Jenis Inventori',
            'steps' => [
                [
                    'main' => 'Pada tabel Data Jenis Inventori, klik tombol Aksi (⋮) di sisi kanan tabel untuk menampilkan pilihan berikut:',
                    'sub' => [
                        'Edit: Mengubah detail informasi jenis inventori yang telah terdaftar sebelumnya.',
                        'Deactive/Active: Menonaktifkan atau mengaktifkan data jenis inventori sesuai kebutuhan.',
                        'Hapus (Delete): Menghapus data jenis inventori yang sudah tidak relevan.'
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
                'title' => 'Dashboard Master Jenis Inventori',
                'imageSrc' => 'images/kb/inventori/dashboard-jenis-inventori.png',
                'imageAlt' => 'Dashboard Master Jenis Inventori',
                'description' => 'Menampilkan daftar jenis inventaris yang sudah terdaftar di sistem dengan kolom nama jenis, status, dan opsi tindakan.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Jenis Inventori',
                'imageSrc' => 'images/kb/inventori/form-tambah-jenis.png',
                'imageAlt' => 'Form Tambah Jenis Inventori',
                'description' => 'Berisi kolom input sederhana untuk menambahkan jenis inventaris baru beserta tombol Simpan untuk menyimpan data.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Pastikan setiap jenis inventaris memiliki nama yang unik agar tidak terjadi duplikasi.</li>
            <li>• Gunakan fitur Deactive untuk menonaktifkan data sementara tanpa perlu menghapusnya.</li>
            <li>• Jenis inventaris yang sudah dibuat akan digunakan sebagai referensi dalam modul lain, seperti saat menambah data inventaris baru atau melakukan handover aset.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kesulitan dalam penggunaan fitur Master Jenis Inventori, silakan hubungi Tim Inventori atau Administrator Sistem untuk bantuan lebih lanjut.
            </p>
        </div>
    </div>
@endsection

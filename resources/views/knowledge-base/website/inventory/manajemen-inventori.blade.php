@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">

            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Pengelolaan Inventaris Secara Terpadu',
                'description' => 'Dashboard ini digunakan untuk mencatat, mengelola, dan memantau seluruh aset atau inventaris perusahaan yang berkaitan langsung dengan karyawan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Pemantauan Detail Aset',
                'description' => 'Menampilkan informasi lengkap mengenai setiap inventaris, termasuk rincian barang, kuantitas, harga, dan riwayat penggunaan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Fitur Sub Inventori & Import Data',
                'description' => 'Memungkinkan pengguna untuk menambahkan inventaris turunan (sub item) atau melakukan import data inventori secara massal untuk efisiensi waktu.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">

        {{-- Langkah 1 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Inventori',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen Inventori”.',
                'Pilih hasil pencarian yang ditemukan untuk membuka Dashboard Manajemen Inventori.',
                'Alternatif lainnya, buka Modul Inventori, lalu klik Manajemen Inventori dari daftar menu yang tersedia.'
            ]
        ])

        {{-- Langkah 2 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Manajemen Inventori',
            'steps' => [
                'Dashboard ini menampilkan daftar inventaris yang dimiliki perusahaan dan telah didaftarkan ke dalam sistem.',
                [
                    'main' => 'Fitur utama pada tampilan dashboard:',
                    'sub' => [
                        'Show Entries: Mengatur jumlah data yang ingin ditampilkan (10/25/50/All).',
                        'Search: Memudahkan pencarian inventaris berdasarkan nama, kode item, atau kata kunci tertentu.'
                    ]
                ]
            ]
        ])

        {{-- Langkah 3 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambah Data Inventori Baru',
            'steps' => [
                'Klik tombol Tambah (+) pada halaman Dashboard Manajemen Inventori.',
                'Akan muncul Form Tambah Inventori.',
                [
                    'main' => 'Isi data inventori sesuai informasi berikut:',
                    'sub' => [
                        'Tanggal Pembelian: Masukkan tanggal pembelian inventori dengan format BB/HH/YYYY.',
                        'Kode Item: Input kode unik item, misalnya LAPTOP/0001/Jenis Laptop.',
                        'Nama Item: Isi nama inventaris beserta mereknya.',
                        'Jenis Item: Pilih jenis inventaris melalui dropdown (data diambil dari Master Jenis Inventori).',
                        'Kuantitas: Masukkan jumlah barang yang dimiliki.',
                        'Harga Satuan: Masukkan harga per unit inventaris.',
                        'Keterangan: Isi catatan tambahan (jika diperlukan).',
                        'Gambar: Unggah foto inventaris terkait.'
                    ]
                ],
                'Klik tombol Simpan (Save) untuk menyimpan data.',
                'Setelah disimpan, data akan otomatis muncul pada tabel Data Inventori di dashboard utama.'
            ]
        ])

        {{-- Langkah 4 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Mengelola Data Inventori',
            'steps' => [
                [
                    'main' => 'Pada tabel Data Inventori, klik tombol Aksi (⋮) di sisi kanan tabel untuk menampilkan pilihan berikut:',
                    'sub' => [
                        'Detail: Menampilkan detail informasi inventaris, termasuk list sub inventori dan riwayat handover inventori.',
                        'Edit: Mengubah data inventaris yang sudah terdaftar.',
                        'Delete: Menghapus data inventaris yang dipilih.'
                    ]
                ]
            ]
        ])

        {{-- Langkah 5 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 5,
            'title' => 'Menambah Sub Inventori Baru',
            'steps' => [
                'Klik tombol Tambah Sub Inventori (+) pada halaman detail inventori.',
                'Akan muncul Form Tambah Sub Inventori.',
                'Isi data sesuai ketentuan seperti saat menambahkan inventori utama (tanggal pembelian, kode item, kuantitas, harga, dan keterangan).',
                'Klik tombol Simpan (Save) untuk menyimpan data sub inventori.',
                'Data sub inventori yang telah disimpan akan tampil pada tabel Data Sub Inventori di bawah inventaris terkait.',
                [
                    'main' => 'Pada tabel Sub Inventori, klik tombol Aksi (⋮) untuk mengakses:',
                    'sub' => [
                        'Detail: Melihat detail informasi sub inventori.',
                        'Edit: Mengubah data sub inventori yang sudah terdaftar.',
                        'Delete: Menghapus sub inventori tertentu.'
                    ]
                ]
            ]
        ])

        {{-- Langkah 6 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 6,
            'title' => 'Import Data Sub Inventori (Bulk Import)',
            'steps' => [
                'Klik tombol Import Data pada halaman Manajemen Inventori.',
                'Akan muncul halaman Import Bulk Sub Inventori.',
                'Klik tombol Download Template Import untuk mengunduh format template Excel.',
                'Isi template dengan data sub inventori yang ingin diimport.',
                'Klik Choose File untuk mengunggah file yang telah diisi.',
                'Klik tombol Simpan (Save) untuk memproses import data.',
                'Data yang berhasil diimport akan otomatis ditampilkan pada tabel Sub Inventori sesuai dengan kategori inventarisnya.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Manajemen Inventori',
                'imageSrc' => 'images/kb/inventori/dashboard-manajemen-inventori.png',
                'imageAlt' => 'Dashboard Manajemen Inventori',
                'description' => 'Menampilkan seluruh daftar inventaris perusahaan beserta kolom kode item, nama barang, jenis inventori, dan status penggunaan.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Inventori',
                'imageSrc' => 'images/kb/inventori/form-tambah-inventori.png',
                'imageAlt' => 'Form Tambah Inventori',
                'description' => 'Digunakan untuk menambahkan data inventaris baru dengan detail seperti kode item, jenis, kuantitas, dan gambar.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Sub Inventori',
                'imageSrc' => 'images/kb/inventori/form-sub-inventori.png',
                'imageAlt' => 'Form Sub Inventori',
                'description' => 'Tampilan form untuk menambah sub item inventaris turunan yang berkaitan dengan item utama.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Import Bulk Sub Inventori',
                'imageSrc' => 'images/kb/inventori/import-sub-inventori.png',
                'imageAlt' => 'Import Bulk Sub Inventori',
                'description' => 'Halaman untuk mengunggah data sub inventori secara massal menggunakan file Excel template.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan format kode item yang konsisten untuk memudahkan pelacakan.</li>
            <li>• Tambahkan gambar inventaris agar identifikasi barang lebih mudah dilakukan.</li>
            <li>• Lakukan import massal untuk efisiensi saat memasukkan banyak data inventaris sekaligus.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kendala dalam penggunaan Manajemen Inventori, silakan hubungi Tim Inventori atau Administrator Sistem untuk mendapatkan bantuan lebih lanjut.
            </p>
        </div>
    </div>
@endsection

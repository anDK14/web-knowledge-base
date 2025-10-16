@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Pengelolaan Serah Terima Aset Terpusat',
                'description' => 'Memudahkan perusahaan dalam mencatat dan memantau proses serah terima inventaris antar karyawan secara sistematis.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Transparansi dan Akuntabilitas',
                'description' => 'Setiap proses handover tercatat dengan detail, termasuk pemberi, penerima, tanggal, dan kondisi inventaris.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Dokumentasi Otomatis',
                'description' => 'Setiap transaksi disertai berita acara dan dokumentasi foto inventaris untuk menjaga keakuratan data.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Handover Inventori',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen Handover Inventori”.',
                'Pilih hasil pencarian yang muncul untuk membuka Dashboard Manajemen Handover Inventori.',
                'Alternatif lainnya, buka menu Modul Inventori, lalu pilih Manajemen Handover Inventori dari daftar menu yang tersedia.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Handover Inventori',
            'steps' => [
                'Dashboard ini menampilkan daftar seluruh aktivitas serah terima inventaris yang tercatat dalam sistem.',
                [
                    'main' => 'Fitur utama yang tersedia:',
                    'sub' => [
                        'Show Entries: Mengatur jumlah data yang ditampilkan (10/25/50/All).',
                        'Search: Memudahkan pencarian informasi berdasarkan cabang, karyawan, atau item inventaris.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambah Data Handover Inventori',
            'steps' => [
                'Untuk menambahkan informasi serah terima inventaris baru:',
                'Klik tombol Tambah (+) pada halaman List Handover Inventori.',
                'Akan muncul halaman Tambah Handover Inventori.',
                [
                    'main' => 'Lengkapi data sesuai dengan ketentuan berikut:',
                    'sub' => [
                        'Item Inventori: Klik dropdown dan pilih item inventaris yang telah didaftarkan sebelumnya.',
                        'Nomor Berita Acara: Masukkan nomor berita acara sesuai format perusahaan.',
                        'Pemberi: Pilih nama karyawan yang menyerahkan inventaris.',
                        'Penerima: Pilih nama karyawan yang menerima inventaris.',
                        'Tanggal Serah Terima: Pilih tanggal serah terima dengan format (BB/HH/TTTT).',
                        'Gambar Terakhir: Unggah foto kondisi terakhir inventaris sebagai dokumentasi.',
                        'Keterangan: Isi dengan catatan tambahan (jika ada).'
                    ]
                ],
                'Setelah semua data terisi, klik tombol Simpan (Save) untuk menyimpan informasi handover.',
                'Setelah berhasil disimpan, data akan otomatis muncul pada tabel Data Handover Inventori di dashboard utama.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Mengelola Data Handover Inventori',
            'steps' => [
                [
                    'main' => 'Pada tabel Data Handover Inventori, klik tombol Aksi (⋮) di sisi kanan tabel untuk menampilkan opsi berikut:',
                    'sub' => [
                        'Detail: Melihat informasi lengkap mengenai proses handover inventaris, termasuk pemberi, penerima, dan dokumentasi foto.',
                        'Edit: Melakukan perubahan data jika terdapat kesalahan input pada informasi handover sebelumnya.',
                        'Delete: Menghapus data handover inventori yang tidak lagi diperlukan atau keliru.'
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
                'title' => 'Dashboard Handover Inventori',
                'imageSrc' => 'images/kb/inventori/dashboard-handover.png',
                'imageAlt' => 'Dashboard Handover Inventori',
                'description' => 'Menampilkan daftar aktivitas serah terima inventaris dengan kolom informasi seperti nama item, pemberi, penerima, dan tanggal serah terima.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Handover Inventori',
                'imageSrc' => 'images/kb/inventori/form-handover.png',
                'imageAlt' => 'Form Tambah Handover Inventori',
                'description' => 'Berisi form pengisian lengkap data serah terima inventaris, termasuk berita acara, foto dokumentasi, dan catatan tambahan.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <h4 class="font-semibold text-green-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-green-700 space-y-1 text-sm">
            <li>• Pastikan item inventaris sudah terdaftar di sistem sebelum melakukan proses handover.</li>
            <li>• Lengkapi kolom Gambar Terakhir untuk mempermudah verifikasi kondisi barang saat serah terima.</li>
            <li>• Gunakan nomor berita acara unik agar setiap transaksi tercatat dengan mudah saat dilakukan audit.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-green-200">
            <h4 class="font-semibold text-green-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-green-700 text-sm">
                Jika mengalami kendala dalam penggunaan fitur Manajemen Handover Inventori, silakan hubungi Tim Inventori atau HR Administrator perusahaan Anda untuk dukungan lebih lanjut.
            </p>
        </div>
    </div>
@endsection

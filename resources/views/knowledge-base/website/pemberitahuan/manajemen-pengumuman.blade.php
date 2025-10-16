@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Pembuatan Pengumuman',
                'description' => 'Membuat dan membagikan informasi penting kepada seluruh karyawan atau kelompok tertentu dalam perusahaan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Template Pengumuman',
                'description' => 'Menyimpan format pengumuman agar dapat digunakan kembali untuk pengumuman dengan struktur serupa.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Manajemen dan Distribusi',
                'description' => 'Mengatur target penerima informasi berdasarkan divisi, jabatan, atau karyawan tertentu.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Kontrol Publikasi',
                'description' => 'Mengaktifkan, menonaktifkan, atau menghapus pengumuman sesuai kebutuhan perusahaan.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Pengumuman',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen Pengumuman”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke Dashboard Manajemen Pengumuman.',
                'Alternatif lain, buka menu Modul Pemberitahuan, lalu pilih Manajemen Pengumuman dari daftar menu yang tersedia.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Manajemen Pengumuman',
            'steps' => [
                'Dashboard ini menampilkan daftar seluruh pengumuman yang telah dibuat dan dipublikasikan.',
                [
                    'main' => 'Fitur yang tersedia pada dashboard:',
                    'sub' => [
                        'Show Entries: Menentukan jumlah data yang ditampilkan (10/25/50/All).',
                        'Search: Mencari data pengumuman berdasarkan judul, cabang, atau kata kunci lainnya.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Membuat Template Pengumuman',
            'steps' => [
                'Klik tombol Tambah Template (+) untuk membuat template baru.',
                'Muncul halaman Tambah Template Pengumuman.',
                'Isi data template pengumuman yang ingin digunakan berulang kali, seperti struktur teks atau format standar.',
                'Klik tombol Simpan untuk menyimpan template yang telah dibuat.',
                'Template akan tersimpan dan dapat digunakan kembali pada pengumuman berikutnya.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Membuat Pengumuman Baru',
            'steps' => [
                'Klik tombol Tambah (+) untuk menambahkan pengumuman baru.',
                'Muncul halaman Tambah Pengumuman.',
                [
                    'main' => 'Isi kolom informasi berikut sesuai kebutuhan:',
                    'sub' => [
                        'Judul Pengumuman: Masukkan judul pengumuman (misalnya: Pengumuman Libur Nasional, Cuti Bersama, Informasi Internal Perusahaan).',
                        'Konten Pengumuman: Tulis isi atau inti dari pengumuman yang ingin disampaikan kepada karyawan.',
                        'Banner: Unggah gambar pendukung pengumuman (opsional).',
                        'Link: Tambahkan tautan eksternal atau dokumen terkait (opsional).',
                        'Wording Sebelum Link Ditampilkan: Isi teks pengantar sebelum link (jika diperlukan).',
                        'Target: Pilih sasaran penerima pengumuman (seluruh karyawan / divisi / subdivisi / jabatan / individu tertentu).'
                    ]
                ],
                'Setelah semua data terisi, klik tombol Simpan untuk mempublikasikan pengumuman.',
                'Sistem akan kembali ke Dashboard Daftar Pengumuman, dan data pengumuman baru akan tampil di tabel.'
            ]
        ])

        <!-- Langkah 5 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 5,
            'title' => 'Mengelola Data Pengumuman',
            'steps' => [
                'Pada tabel Data Pengumuman, tersedia tombol Aksi (⋮) di sebelah kanan setiap baris data.',
                [
                    'main' => 'Berikut fungsi dari masing-masing tombol:',
                    'sub' => [
                        'Detail: Melihat detail informasi pengumuman, termasuk isi pengumuman dan daftar penerima.',
                        'Edit: Mengubah atau memperbarui informasi pengumuman yang telah dibuat sebelumnya.',
                        'Delete: Menghapus pengumuman dari daftar yang tidak lagi diperlukan.',
                        'Aktifkan / Nonaktifkan: Mengatur status pengumuman — aktif untuk ditampilkan ke karyawan, atau nonaktif untuk disembunyikan dari tampilan publik.'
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
                'title' => 'Dashboard Daftar Pengumuman',
                'imageSrc' => 'images/kb/manajemen-pengumuman/dashboard-pengumuman.png',
                'imageAlt' => 'Dashboard Daftar Pengumuman',
                'description' => 'Menampilkan seluruh daftar pengumuman yang telah dipublikasikan beserta status aktif/nonaktifnya.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Pengumuman',
                'imageSrc' => 'images/kb/manajemen-pengumuman/form-tambah-pengumuman.png',
                'imageAlt' => 'Form Tambah Pengumuman',
                'description' => 'Berisi kolom input untuk judul, konten, banner, link, dan target penerima pengumuman.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Detail Pengumuman',
                'imageSrc' => 'images/kb/manajemen-pengumuman/detail-pengumuman.png',
                'imageAlt' => 'Detail Pengumuman',
                'description' => 'Menampilkan isi lengkap pengumuman beserta list penerima dan informasi tambahan yang relevan.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan Template Pengumuman untuk menghemat waktu pembuatan pengumuman dengan format serupa.</li>
            <li>• Pastikan target penerima informasi telah dipilih dengan benar agar pengumuman hanya diterima oleh pihak yang relevan.</li>
            <li>• Gunakan fitur Banner dan Link untuk memperkaya tampilan pengumuman serta mempermudah akses informasi tambahan.</li>
            <li>• Nonaktifkan pengumuman yang sudah tidak relevan agar tampilan dashboard tetap rapi dan terkini.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika mengalami kendala dalam penggunaan fitur Manajemen Pengumuman, silakan hubungi tim HR atau administrator sistem perusahaan Anda.
            </p>
        </div>
    </div>
@endsection

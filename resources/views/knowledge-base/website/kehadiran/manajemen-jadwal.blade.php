@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Pengaturan Jadwal Kerja',
                'description' => 'Mengelola hari dan jam kerja karyawan, baik untuk jadwal reguler maupun sistem shift.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Integrasi Otomatis dengan Absensi',
                'description' => 'Jadwal yang telah dibuat akan otomatis terhubung ke sistem absensi (check-in/check-out).'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Penyesuaian Fleksibel',
                'description' => 'Memungkinkan pengaturan jam kerja, toleransi keterlambatan, serta waktu istirahat (breaktime).'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Monitoring Jadwal',
                'description' => 'Menampilkan jadwal aktif dan status masing-masing divisi atau karyawan.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Akses Edit & Manajemen Status',
                'description' => 'Admin dapat mengedit, menonaktifkan, atau menghapus jadwal dengan mudah sesuai kebutuhan operasional.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Jadwal',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen Jadwal”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke Dashboard Manajemen Jadwal.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Manajemen Jadwal',
            'steps' => [
                'Dashboard ini menampilkan daftar seluruh jadwal kerja yang telah dibuat dalam sistem.',
                [
                    'main' => 'Beberapa fitur utama yang tersedia:',
                    'sub' => [
                        'Show Entries: Menentukan jumlah data yang ingin ditampilkan (10/25/50/All).',
                        'Search: Memudahkan pencarian data jadwal berdasarkan nama atau divisi.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambahkan Jadwal Baru',
            'steps' => [
                'Klik tombol Tambah (+) untuk membuat jadwal kerja baru.',
                'Muncul halaman Tambah Jadwal.',
                [
                    'main' => 'Lengkapi data sesuai dengan kebutuhan:',
                    'sub' => [
                        'Pengaturan Hari Kerja — Geser tombol pilihan Hari untuk menentukan hari kerja yang aktif.',
                        'Pengaturan Absensi — Waktu Mulai, Toleransi Masuk, Waktu Selesai, dan Toleransi Pulang diisi sesuai kebijakan perusahaan.',
                        'Pengaturan Breaktime — Klik tombol Breaktime untuk menambahkan waktu istirahat (maksimal 60 menit).'
                    ]
                ],
                'Ulangi langkah di atas untuk setiap hari kerja yang akan diatur.',
                'Catatan: Pastikan total jam kerja tidak lebih dari 40 jam/minggu agar data dapat tersimpan dengan benar.',
                'Klik tombol Simpan untuk menyimpan jadwal yang telah dibuat.',
                'Setelah tersimpan, sistem akan kembali ke halaman Daftar Jadwal dan data akan otomatis masuk ke tabel.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Melihat & Mengelola Data Jadwal',
            'steps' => [
                'Pada tabel Data Jadwal, terdapat kolom Aksi (⋮) di sisi kanan yang berisi beberapa opsi:',
                [
                    'main' => 'Detail:',
                    'sub' => [
                        'Menampilkan informasi lengkap terkait jadwal, termasuk hari kerja, jam masuk/selesai, dan daftar karyawan yang menggunakan jadwal tersebut.'
                    ]
                ],
                'Edit: Digunakan untuk mengubah data jadwal yang sudah ada (misalnya jam kerja atau hari kerja).',
                'Delete: Menghapus jadwal dari daftar.',
                'Deactive/Active: Mengubah status jadwal menjadi aktif atau nonaktif sesuai kebutuhan perusahaan.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Manajemen Jadwal',
                'imageSrc' => 'images/kb/manajemen-jadwal/dashboard-manajemen-jadwal.png',
                'imageAlt' => 'Dashboard Manajemen Jadwal',
                'description' => 'Menampilkan daftar jadwal kerja dengan kolom nama jadwal, hari kerja, jam masuk & selesai, serta status aktif.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Jadwal',
                'imageSrc' => 'images/kb/manajemen-jadwal/form-tambah-jadwal.png',
                'imageAlt' => 'Form Tambah Jadwal',
                'description' => 'Berisi kolom pengaturan hari kerja, waktu absensi, dan waktu istirahat (breaktime).'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Detail Jadwal',
                'imageSrc' => 'images/kb/manajemen-jadwal/detail-jadwal.png',
                'imageAlt' => 'Detail Jadwal',
                'description' => 'Menampilkan informasi rinci mengenai struktur jadwal kerja dan karyawan yang terhubung dengan jadwal tersebut.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan penamaan jadwal yang jelas, misalnya “Shift Pagi” atau “Reguler Kantor Pusat”.</li>
            <li>• Pastikan total jam kerja mingguan tidak melebihi batas 40 jam untuk mencegah error saat penyimpanan.</li>
            <li>• Manfaatkan fitur Breaktime untuk menjaga akurasi jam kerja harian.</li>
            <li>• Gunakan tombol Deactive untuk menonaktifkan jadwal sementara tanpa menghapusnya.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kendala dalam penggunaan fitur Manajemen Jadwal, silakan hubungi tim HR atau admin sistem perusahaan Anda.
            </p>
        </div>
    </div>
@endsection

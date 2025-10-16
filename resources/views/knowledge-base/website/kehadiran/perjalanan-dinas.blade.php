@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Pengajuan Perjalanan Dinas',
                'description' => 'Mengajukan perjalanan dinas karyawan, baik untuk dalam maupun luar negeri, dengan detail tujuan, durasi, dan transportasi yang digunakan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Monitoring & Persetujuan',
                'description' => 'Memantau status pengajuan perjalanan dinas secara real-time serta melakukan approval atau penolakan oleh admin.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Manajemen Lumpsum & Reimbursement',
                'description' => 'Mengelola pengajuan biaya lumpsum dan reimbursement terkait perjalanan dinas yang telah dilakukan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Edit & Pembaruan Data',
                'description' => 'Memungkinkan pembaruan informasi perjalanan maupun data biaya yang telah diajukan.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Perjalanan Dinas',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian, lalu ketik: “Perjalanan Dinas”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke Dashboard Perjalanan Dinas.',
                'Alternatif lain, Anda dapat membuka menu Modul Kehadiran, kemudian pilih Perjalanan Dinas dari daftar menu yang tersedia.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Perjalanan Dinas',
            'steps' => [
                'Dashboard ini menampilkan seluruh data pengajuan perjalanan dinas yang telah dibuat.',
                [
                    'main' => 'Fitur yang tersedia pada dashboard:',
                    'sub' => [
                        'Show Entries: Menentukan jumlah data yang ditampilkan (10/25/50/All).',
                        'Search: Mencari data perjalanan berdasarkan nama karyawan, cabang, atau kata kunci lainnya.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Membuat Pengajuan Perjalanan Dinas',
            'steps' => [
                'Klik tombol Tambah (+) untuk melakukan pengajuan perjalanan dinas baru.',
                'Muncul halaman Tambah Perjalanan Dinas.',
                [
                    'main' => 'Isi data sesuai instruksi pada kolom berikut:',
                    'sub' => [
                        'Karyawan: Pilih nama karyawan yang akan melakukan perjalanan dinas.',
                        'Tanggal Mulai: Pilih tanggal mulai perjalanan (format: HH/BB/TTTT).',
                        'Tanggal Berakhir: Pilih tanggal berakhir perjalanan (format: HH/BB/TTTT).',
                        'Deskripsi: Jelaskan tujuan perjalanan dinas, lokasi tujuan, dan jenis transportasi yang digunakan.'
                    ]
                ],
                'Klik tombol Simpan untuk menyimpan data perjalanan dinas.',
                'Sistem akan kembali ke Dashboard Perjalanan Dinas, dan pengajuan akan tampil pada tabel daftar perjalanan dinas dengan status menunggu approval admin.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Mengelola Pengajuan Perjalanan Dinas',
            'steps' => [
                'Pada tabel data perjalanan dinas, klik tombol Aksi (⋮) di sebelah kanan kolom.',
                [
                    'main' => 'Tersedia beberapa opsi sebagai berikut:',
                    'sub' => [
                        'Detail: Melihat detail informasi perjalanan dinas, termasuk tanggal, deskripsi, dan status pengajuan.',
                        'Dalam halaman detail terdapat dua bagian utama:',
                        'List Lumpsum: Data pengajuan biaya tetap (lumpsum) yang diajukan karyawan.',
                        'List Reimbursement: Data pengajuan penggantian biaya (reimbursement) selama perjalanan dinas.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 5 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 5,
            'title' => 'Menambahkan Data Lumpsum',
            'steps' => [
                'Klik tombol Tambah (+) pada bagian List Lumpsum.',
                'Muncul tab Tambah Lumpsum.',
                'Input data sesuai instruksi pada form yang tersedia, seperti tanggal, jumlah biaya, dan keterangan penggunaan.',
                'Klik tombol Simpan untuk menyimpan data lumpsum.',
                'Setelah disimpan, data akan kembali ke dashboard dan masuk ke dalam List Lumpsum, menunggu approval dari admin.',
                'Edit: Mengubah informasi lumpsum yang telah diinput sebelumnya.'
            ]
        ])

        <!-- Langkah 6 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 6,
            'title' => 'Mengelola Data Reimbursement',
            'steps' => [
                'Klik tombol Reimbursement untuk melihat daftar bukti pengeluaran yang telah diunggah.',
                'Klik tombol Tambah (+) untuk menambahkan data reimbursement baru, seperti unggahan struk atau nota pengeluaran.',
                'Klik tombol Edit untuk memperbarui data reimbursement yang sudah ada.',
                'Klik tombol Approval / Reject untuk menyetujui atau menolak pengajuan reimbursement dari karyawan.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Perjalanan Dinas',
                'imageSrc' => 'images/kb/perjalanan-dinas/dashboard-perjalanan-dinas.png',
                'imageAlt' => 'Dashboard Perjalanan Dinas',
                'description' => 'Menampilkan daftar pengajuan perjalanan dinas dengan kolom nama karyawan, tanggal, deskripsi, dan status approval.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Perjalanan Dinas',
                'imageSrc' => 'images/kb/perjalanan-dinas/form-tambah-perjalanan-dinas.png',
                'imageAlt' => 'Form Tambah Perjalanan Dinas',
                'description' => 'Berisi kolom input karyawan, tanggal mulai dan berakhir, serta deskripsi perjalanan.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Detail Perjalanan Dinas',
                'imageSrc' => 'images/kb/perjalanan-dinas/detail-perjalanan-dinas.png',
                'imageAlt' => 'Detail Perjalanan Dinas',
                'description' => 'Menampilkan rincian perjalanan, daftar lumpsum, dan daftar reimbursement yang terkait dengan pengajuan tersebut.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Pastikan semua kolom wajib terisi sebelum menyimpan pengajuan perjalanan dinas.</li>
            <li>• Sertakan deskripsi perjalanan dengan lengkap agar admin dapat melakukan approval dengan cepat.</li>
            <li>• Gunakan fitur List Lumpsum dan Reimbursement untuk mencatat seluruh biaya perjalanan secara transparan.</li>
            <li>• Gunakan fitur Search untuk menemukan pengajuan perjalanan dengan cepat berdasarkan nama atau tanggal.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika mengalami kendala dalam penggunaan fitur Perjalanan Dinas, silakan hubungi tim HR atau administrator sistem perusahaan Anda.
            </p>
        </div>
    </div>
@endsection

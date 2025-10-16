@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Pengajuan Lembur Karyawan',
                'description' => 'Memungkinkan karyawan untuk melakukan permohonan lembur dengan detail aktivitas, waktu, dan bukti pendukung.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Persetujuan Lembur',
                'description' => 'Admin atau atasan dapat meninjau, menyetujui, atau menolak pengajuan lembur secara langsung melalui dashboard.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Monitoring Jam Lembur',
                'description' => 'Menyajikan data jam lembur karyawan secara akurat dan real-time berdasarkan periode tertentu.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Filter dan Pencarian Data',
                'description' => 'Dapat memfilter data lembur berdasarkan nama karyawan, tanggal lembur, status pengajuan, dan status pencairan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Dokumentasi Aktivitas Lembur',
                'description' => 'Setiap pengajuan lembur dilengkapi bukti foto dan deskripsi aktivitas untuk verifikasi data yang lebih valid.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Lembur',
            'steps' => [
                'Pada halaman utama (Home Page), klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen Lembur”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke halaman Dashboard Manajemen Lembur.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Manajemen Lembur',
            'steps' => [
                'Dashboard menampilkan daftar seluruh pengajuan lembur karyawan beserta statusnya.',
                [
                    'main' => 'Fitur utama yang tersedia meliputi:',
                    'sub' => [
                        'Show Entries: Mengatur jumlah data yang ingin ditampilkan (10, 25, 50, All).',
                        'Search: Memudahkan pencarian data berdasarkan NIP, nama, atau cabang karyawan.',
                        'Filter NIP Karyawan: Menampilkan data lembur berdasarkan karyawan tertentu.',
                        'Filter Periode Tanggal Lembur: Menentukan rentang tanggal lembur yang ingin ditampilkan.',
                        'Filter Status Pengajuan: Menampilkan data berdasarkan status (Pending, Approved, Rejected).',
                        'Filter Status Pencairan: Menyaring data berdasarkan status pencairan lembur.',
                        'Klik tombol Filter untuk menampilkan data sesuai kriteria yang telah diinput.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Membuat Request Lembur Karyawan',
            'steps' => [
                'Klik tombol Tambah (+) untuk membuat Request Lembur Karyawan baru.',
                'Akan muncul halaman Request Overtime.',
                [
                    'main' => 'Lengkapi data berikut:',
                    'sub' => [
                        'Judul: Isi dengan judul pengajuan lembur (misalnya “Lembur Penyelesaian Laporan Mingguan”).',
                        'NIP: Klik kolom NIP, lalu pilih nama karyawan yang akan mengajukan lembur.',
                        'Tanggal Lembur: Isi dengan tanggal lembur yang akan dilakukan.',
                        'Mulai Lembur & Akhir Lembur: Tentukan jam mulai dan selesai lembur.',
                        'Jenis Hari Lembur: Pilih apakah lembur dilakukan pada Hari Kerja atau Hari Libur.',
                        'Image Overtime: Klik Browse untuk mengunggah bukti foto aktivitas lembur.',
                        'Alasan Lembur: Isi dengan alasan karyawan melakukan lembur.',
                        'Detail Aktivitas: Jelaskan aktivitas yang dilakukan selama lembur.'
                    ]
                ],
                'Setelah semua data diisi, klik tombol Simpan untuk menyimpan permohonan lembur.',
                'Data akan otomatis muncul di tabel List Overtime pada dashboard utama.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Melihat Detail Pengajuan Lembur',
            'steps' => [
                'Pada tabel List Overtime, geser ke kanan hingga menemukan kolom Aksi (⋮).',
                'Klik tombol tersebut, lalu pilih Detail.',
                [
                    'main' => 'Halaman Detail Overtime menampilkan:',
                    'sub' => [
                        'Nama dan NIP karyawan.',
                        'Tanggal dan jam lembur.',
                        'Jenis hari lembur (Hari Kerja / Hari Libur).',
                        'Alasan lembur.',
                        'Bukti foto aktivitas lembur.',
                        'Status pengajuan (Pending, Approved, Rejected).'
                    ]
                ]
            ]
        ])

        <!-- Langkah 5 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 5,
            'title' => 'Melakukan Filter Data Overtime',
            'steps' => [
                'Klik dropdown NIP Karyawan untuk memilih karyawan tertentu.',
                'Tentukan Periode Tanggal Lembur sesuai waktu yang ingin dilihat.',
                'Pilih Status Pengajuan (Pending / Approved / Rejected).',
                'Pilih Status Pencairan (Belum Cair / Sudah Cair).',
                'Klik tombol Filter untuk menampilkan data sesuai dengan kriteria tersebut.',
                'Data lembur akan muncul di tabel sesuai filter yang diterapkan.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Manajemen Lembur',
                'imageSrc' => 'images/kb/manajemen-lembur/dashboard-manajemen-lembur.png',
                'imageAlt' => 'Dashboard Manajemen Lembur',
                'description' => 'Menampilkan daftar pengajuan lembur lengkap dengan kolom tanggal, jam, status, dan karyawan.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Request Overtime',
                'imageSrc' => 'images/kb/manajemen-lembur/form-request-overtime.png',
                'imageAlt' => 'Form Request Overtime',
                'description' => 'Berisi kolom input data lembur seperti NIP, tanggal lembur, jam lembur, alasan, dan bukti foto.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Detail Overtime Page',
                'imageSrc' => 'images/kb/manajemen-lembur/detail-overtime.png',
                'imageAlt' => 'Detail Overtime Page',
                'description' => 'Menampilkan detail lengkap pengajuan lembur, termasuk foto bukti dan status approval.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Pastikan semua kolom wajib diisi untuk menghindari error saat penyimpanan.</li>
            <li>• Gunakan bukti foto aktivitas lembur agar mempermudah proses verifikasi.</li>
            <li>• Lakukan pengecekan status pengajuan dan pencairan secara berkala.</li>
            <li>• Gunakan fitur filter untuk mempercepat pencarian data lembur karyawan tertentu.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Apabila Anda mengalami kendala dalam penggunaan fitur Manajemen Lembur, silakan hubungi admin HR atau tim sistem internal perusahaan untuk bantuan lebih lanjut.
            </p>
        </div>
    </div>
@endsection

@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Lihat Pengajuan Koreksi Kehadiran',
                'description' => 'Menampilkan daftar pengajuan koreksi kehadiran yang diajukan oleh karyawan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Filter Berdasarkan Status Pengajuan',
                'description' => 'Memudahkan pencarian data koreksi berdasarkan status, seperti Pending, Approved, atau Rejected.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Detail Koreksi Kehadiran',
                'description' => 'Melihat informasi lengkap terkait koreksi yang diajukan, termasuk waktu check-in dan check-out serta alasan koreksi.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Approval / Reject Pengajuan Koreksi',
                'description' => 'Memberikan persetujuan atau penolakan terhadap pengajuan koreksi kehadiran karyawan secara langsung dari dashboard.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Pembaruan Status Otomatis',
                'description' => 'Setelah proses approval atau reject dilakukan, status pengajuan otomatis berubah sesuai keputusan admin atau atasan yang berwenang.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Koreksi Kehadiran',
            'steps' => [
                'Pada halaman utama (Home Page), klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen Koreksi Kehadiran”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke halaman List Koreksi Kehadiran.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard List Koreksi Kehadiran',
            'steps' => [
                'Dashboard ini menampilkan seluruh pengajuan koreksi kehadiran karyawan yang masuk ke sistem.',
                [
                    'main' => 'Elemen pada dashboard meliputi:',
                    'sub' => [
                        'Show Entries: menentukan jumlah data yang ingin ditampilkan (10, 25, 50, All).',
                        'Search: memudahkan pencarian data koreksi berdasarkan nama karyawan, tanggal, atau kata kunci tertentu.',
                        'Filter Status: gunakan dropdown Status untuk menampilkan pengajuan berdasarkan kategori (Pending, Approved, Rejected).',
                        'Setelah memilih status, klik tombol Tampilkan untuk memfilter data sesuai pilihan Anda.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Melihat Detail Koreksi Kehadiran',
            'steps' => [
                'Pada tabel List Koreksi Kehadiran, klik tombol Aksi (⋮) di sisi kanan setiap baris data.',
                'Pilih tombol Detail untuk membuka informasi lengkap pengajuan koreksi karyawan.',
                [
                    'main' => 'Halaman Detail Koreksi Kehadiran akan menampilkan:',
                    'sub' => [
                        'Data karyawan (nama, divisi, jabatan, dan ID karyawan).',
                        'Informasi absensi lama dan absensi baru yang dikoreksi.',
                        'Waktu check-in dan check-out.',
                        'Alasan pengajuan koreksi serta bukti pendukung (jika ada).'
                    ]
                ]
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Proses Approval atau Penolakan',
            'steps' => [
                'Setelah meninjau detail pengajuan, lakukan salah satu tindakan berikut:',
                [
                    'main' => '• Klik tombol Approve untuk menyetujui koreksi kehadiran karyawan.',
                    'sub' => [
                        '• Klik tombol Reject untuk menolak pengajuan koreksi.'
                    ]
                ],
                'Setelah tindakan dilakukan, sistem otomatis akan memperbarui status pengajuan menjadi Approved atau Rejected sesuai keputusan Anda.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard List Koreksi Kehadiran',
                'imageSrc' => 'images/kb/manajemen-koreksi-kehadiran/dashboard-list-koreksi.png',
                'imageAlt' => 'Dashboard List Koreksi Kehadiran',
                'description' => 'Menampilkan daftar pengajuan koreksi lengkap dengan kolom status, tanggal, dan tombol aksi.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Detail Koreksi Kehadiran',
                'imageSrc' => 'images/kb/manajemen-koreksi-kehadiran/detail-koreksi-kehadiran.png',
                'imageAlt' => 'Form Detail Koreksi Kehadiran',
                'description' => 'Memuat informasi detail karyawan, jam kehadiran, dan alasan pengajuan koreksi.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Menu Aksi Koreksi',
                'imageSrc' => 'images/kb/manajemen-koreksi-kehadiran/menu-aksi-koreksi.png',
                'imageAlt' => 'Menu Aksi Koreksi',
                'description' => 'Tersedia tombol untuk Approve atau Reject pengajuan koreksi langsung dari halaman detail.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan fitur Search dan Filter Status untuk mempercepat pencarian data pengajuan koreksi.</li>
            <li>• Pastikan Anda membaca alasan dan bukti pendukung sebelum melakukan approval atau penolakan.</li>
            <li>• Hanya pengguna dengan hak akses tertentu (misalnya HRD atau atasan langsung) yang dapat melakukan proses Approve atau Reject.</li>
            <li>• Setelah status berubah, sistem otomatis memperbarui data absensi karyawan sesuai hasil koreksi.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kendala dalam penggunaan fitur Manajemen Koreksi Kehadiran, silakan hubungi tim HR atau admin sistem perusahaan Anda.
            </p>
        </div>
    </div>
@endsection

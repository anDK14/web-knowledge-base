@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Pengelolaan Bonus Karyawan',
                'description' => 'Mengatur seluruh proses pemberian bonus kepada karyawan, mulai dari pengajuan, penentuan nominal, hingga pencairan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Kategori Bonus yang Fleksibel',
                'description' => 'Mendukung berbagai jenis bonus seperti bonus kinerja, bonus prestasi, hingga bonus tahunan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Penentuan Penerima Bonus',
                'description' => 'Menetapkan penerima bonus berdasarkan divisi, jabatan, atau individu tertentu.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Proses Transparan dan Terstruktur',
                'description' => 'Menjamin seluruh proses pemberian bonus sesuai kebijakan perusahaan dan mudah dilacak.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Bonus',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen Bonus”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke Dashboard Manajemen Bonus.',
                'Alternatif lain, buka menu Modul Payroll, lalu pilih Manajemen Bonus dari daftar menu yang tersedia.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Manajemen Bonus',
            'steps' => [
                'Dashboard ini menampilkan daftar seluruh bonus yang telah dibuat dan status pencairannya.',
                [
                    'main' => 'Fitur yang tersedia pada dashboard:',
                    'sub' => [
                        'Show Entries: Menentukan jumlah data yang ditampilkan (10/25/50/All).',
                        'Search: Mencari data bonus berdasarkan cabang, kategori, atau nama karyawan.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambahkan Data Bonus Baru',
            'steps' => [
                'Klik tombol Tambah (+) pada halaman List Bonus.',
                'Muncul halaman Tambah Bonus.',
                [
                    'main' => 'Isi kolom informasi berikut sesuai ketentuan:',
                    'sub' => [
                        'Nama Bonus: Masukkan nama pemberian bonus, misalnya Bonus Kinerja Bulan Oktober atau Bonus Akhir Tahun.',
                        'Kategori Bonus: Pilih kategori bonus (misalnya Bonus Prestasi, Bonus Kinerja, dll).',
                        'Periode Bonus: Pilih periode bonus sesuai format tanggal (HH/BB/TTTT).',
                        'Assign Bonus: Tentukan penerima bonus dengan dua opsi:',
                        '→ Semua Karyawan: Bonus berlaku untuk seluruh karyawan.',
                        '→ Pilih Karyawan: Tentukan karyawan secara individual.'
                    ]
                ],
                'Jika memilih opsi Pilih Karyawan, akan muncul tabel daftar karyawan untuk diinput:',
                [
                    'main' => 'Langkah-langkah tambahan:',
                    'sub' => [
                        'Klik Pilih Karyawan untuk menampilkan daftar divisi dan jabatan.',
                        'Masukkan nominal bonus yang diberikan kepada masing-masing karyawan.',
                        'Pada kolom PPh 21, pilih salah satu:',
                        '→ Belum Termasuk: Pajak belum dipotong dari nominal bonus.',
                        '→ Sudah Termasuk: Pajak sudah dipotong dari nominal bonus.',
                        'Klik tanda (+) untuk menambahkan data karyawan penerima bonus lainnya.'
                    ]
                ],
                'Ulangi hingga semua penerima bonus terdaftar.',
                'Klik tombol Simpan untuk menyimpan data bonus.',
                'Sistem akan kembali ke halaman List Bonus, dan data bonus baru akan muncul di tabel daftar.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Mengelola Data Bonus',
            'steps' => [
                'Pada tabel List Bonus, terdapat tombol Aksi (⋮) di sebelah kanan setiap baris data.',
                [
                    'main' => 'Jika Status Belum Dicairkan:',
                    'sub' => [
                        'Cairkan Bonus: Untuk melakukan persetujuan atau pencairan bonus. Setelah disetujui, status berubah menjadi Sudah Dicairkan.',
                        'Edit: Untuk memperbarui kategori, nominal, atau penerima bonus yang sudah dibuat.',
                        'Detail: Untuk melihat rincian bonus, termasuk daftar penerima dan nilai masing-masing karyawan.'
                    ]
                ],
                [
                    'main' => 'Jika Status Sudah Dicairkan:',
                    'sub' => [
                        'Detail: Melihat detail informasi bonus yang telah dicairkan.',
                        'Edit: (Opsional) Hanya tersedia jika admin memiliki hak akses memperbarui catatan pasca pencairan.'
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
                'title' => 'Dashboard List Bonus',
                'imageSrc' => 'images/kb/manajemen-bonus/dashboard-list-bonus.png',
                'imageAlt' => 'Dashboard List Bonus',
                'description' => 'Menampilkan daftar bonus yang telah dibuat dengan kolom kategori, periode, status pencairan, dan jumlah penerima.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Bonus',
                'imageSrc' => 'images/kb/manajemen-bonus/form-tambah-bonus.png',
                'imageAlt' => 'Form Tambah Bonus',
                'description' => 'Berisi kolom input untuk nama bonus, kategori, periode, serta daftar penerima bonus.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Detail Bonus',
                'imageSrc' => 'images/kb/manajemen-bonus/detail-bonus.png',
                'imageAlt' => 'Detail Bonus',
                'description' => 'Menampilkan rincian karyawan penerima, nominal bonus, status pajak, serta status pencairan.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan nama bonus yang jelas dan konsisten agar mudah dilacak pada laporan keuangan.</li>
            <li>• Pastikan kategori bonus sesuai kebijakan perusahaan (misalnya: prestasi, tahunan, proyek).</li>
            <li>• Periksa kembali nominal dan pajak (PPh 21) sebelum menyetujui pencairan.</li>
            <li>• Simpan data bonus secara berkala untuk memastikan tidak ada duplikasi data atau kesalahan input.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Apabila Anda mengalami kendala dalam penggunaan Dashboard Manajemen Bonus, silakan hubungi tim HR atau administrator payroll perusahaan Anda.
            </p>
        </div>
    </div>
@endsection

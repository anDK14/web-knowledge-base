@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Pelaporan Komprehensif Penggajian',
                'description' => 'Menyajikan informasi lengkap terkait gaji pokok, tunjangan, potongan, dan komponen penggajian lainnya dalam satu dashboard yang terintegrasi.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Pemrosesan dan Analisis Payroll Otomatis',
                'description' => 'Memungkinkan HR untuk melakukan perhitungan, verifikasi, serta publikasi slip gaji karyawan secara efisien dan transparan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Filter Data dan Pelacakan Status Publish',
                'description' => 'Menyediakan fitur filter berdasarkan periode dan cabang, serta menampilkan status payroll seperti Belum Dipublish, Siap Dipublish, dan Sudah Dipublish.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Laporan Payroll',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian, lalu ketik: “Laporan Payroll”.',
                'Pilih hasil pencarian yang muncul untuk membuka Dashboard Laporan Payroll.',
                'Alternatif lain, buka menu Modul Payroll, lalu pilih Laporan Payroll dari daftar menu yang tersedia.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Laporan Payroll',
            'steps' => [
                'Dashboard ini menampilkan data keseluruhan payroll karyawan, termasuk perhitungan gaji, potongan, tunjangan, serta status publikasi slip gaji.',
                [
                    'main' => 'Fitur utama yang tersedia:',
                    'sub' => [
                        'Show Entries: Mengatur jumlah data yang ditampilkan (10/25/50/All).',
                        'Search: Memudahkan pencarian data berdasarkan nama karyawan, periode, atau cabang.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Generate Payroll Karyawan',
            'steps' => [
                'Untuk melakukan perhitungan atau pemrosesan payroll:',
                [
                    'main' => 'Isi Parameter Payroll:',
                    'sub' => [
                        'Periode Payroll: Tentukan periode penggajian (format: tttt-bb).',
                        'Tgl Mulai Payroll: Tentukan tanggal awal absensi yang dihitung.',
                        'Tgl Akhir Payroll: Tentukan tanggal akhir atau cut-off absensi.',
                        'Payroll Cabang: Pilih cabang perusahaan dari daftar dropdown.'
                    ]
                ],
                'Klik tombol Proses Payroll untuk menjalankan perhitungan berdasarkan periode dan cabang yang dipilih.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Filter dan Tampilkan Data Payroll',
            'steps' => [
                'Untuk menampilkan laporan payroll berdasarkan periode tertentu:',
                'Pilih Periode Payroll menggunakan format tttt-bb.',
                'Pilih Payroll Cabang dari dropdown yang tersedia.',
                'Klik tombol Filter untuk menampilkan data laporan payroll sesuai parameter yang ditentukan.',
                'Data yang difilter akan muncul pada tabel Data Report Payroll.'
            ]
        ])

        <!-- Langkah 5 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 5,
            'title' => 'Pengelolaan Data Payroll Karyawan',
            'steps' => [
                'Pada tabel Data Report Payroll, tersedia tombol Aksi (⋮) yang berisi beberapa fitur pengelolaan sesuai status payroll:',
                [
                    'main' => 'A. Jika Status Belum Dipublish:',
                    'sub' => [
                        'Edit Payroll: Klik tombol Edit Payroll Karyawan untuk menambah atau memperbarui komponen payroll.',
                        'Klik Tambah Komponen untuk menambahkan data baru seperti:',
                        '→ Nama Komponen: Misalnya Tunjangan Transportasi, Uang Makan, atau Potongan Pinjaman.',
                        '→ Jenis Komponen: Pilih kategori Tunjangan, Potongan, atau Lainnya.',
                        '→ Periode: Tentukan durasi berlakunya (Bulanan, Mingguan, dll).',
                        '→ Nominal: Masukkan nilai komponen dalam bentuk angka atau rupiah.',
                        'Klik Simpan untuk menyimpan data baru.',
                        'Klik Edit Nominal untuk memperbarui nilai komponen yang sudah ada.',
                        'Tombol Siap Dipublish: Menandai data payroll yang telah diverifikasi dan siap dipublikasikan.'
                    ]
                ],
                [
                    'main' => 'B. Jika Status Siap Dipublish:',
                    'sub' => [
                        'Tombol Publish: Memublikasikan slip gaji kepada karyawan agar dapat diakses melalui sistem.'
                    ]
                ],
                [
                    'main' => 'C. Jika Status Sudah Dipublish:',
                    'sub' => [
                        'Tombol Batalkan Publish: Membatalkan publikasi slip gaji jika ditemukan kesalahan data.',
                        'Tombol Kirim Ulang Slip: Mengirim ulang slip gaji ke karyawan melalui email atau portal karyawan.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 6 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 6,
            'title' => 'Melihat dan Mengunduh Slip Gaji',
            'steps' => [
                'Klik tombol Slip Gaji pada kolom aksi untuk melihat atau mengunduh slip gaji karyawan.',
                'Slip gaji dapat diunduh dalam format digital dan akan dikirim ke email yang terhubung dengan akun karyawan.'
            ]
        ])

        <!-- Langkah 7 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 7,
            'title' => 'Bulk Publish Payroll',
            'steps' => [
                'Untuk melakukan publikasi massal data payroll beberapa karyawan sekaligus:',
                'Klik tombol Bulk Publish Payroll.',
                [
                    'main' => 'Isi data sesuai form yang tersedia:',
                    'sub' => [
                        'Periode Payroll*: Tentukan bulan dan tahun payroll.',
                        'Dari Status*: Pilih status awal data (Semua, Belum Dipublish, Siap Dipublish, Publish).',
                        'Ubah ke Status*: Pilih status tujuan (Siap Dipublish atau Publish).',
                        'Publish Berdasarkan*: Tentukan dasar pemilahan data (Divisi, Sub Divisi, Jabatan, atau Karyawan).',
                        'Divisi, Sub Divisi, Jabatan, Karyawan: Pilih sesuai kebutuhan.'
                    ]
                ],
                'Klik Simpan untuk memproses publikasi massal.',
                'Sistem akan kembali ke halaman Report Payroll, dan data baru akan muncul otomatis dalam tabel daftar payroll.'
            ]
        ])

        <!-- Langkah 8 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 8,
            'title' => 'Unduh Data Payroll Bulanan',
            'steps' => [
                'Klik tombol Download Payroll Bulanan untuk mengunduh laporan keseluruhan payroll karyawan dalam satu file.',
                'Proses unduh membutuhkan waktu beberapa saat. Pastikan untuk mengecek email terdaftar secara berkala untuk menerima file laporan.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Laporan Payroll',
                'imageSrc' => 'images/kb/laporan-payroll/dashboard-laporan-payroll.png',
                'imageAlt' => 'Dashboard Laporan Payroll',
                'description' => 'Menampilkan daftar laporan payroll lengkap dengan periode, cabang, status publikasi, dan total komponen gaji.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Generate Payroll',
                'imageSrc' => 'images/kb/laporan-payroll/form-generate-payroll.png',
                'imageAlt' => 'Form Generate Payroll',
                'description' => 'Digunakan untuk melakukan pemrosesan payroll berdasarkan periode dan cabang tertentu.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Detail Slip Gaji',
                'imageSrc' => 'images/kb/laporan-payroll/detail-slip-gaji.png',
                'imageAlt' => 'Detail Slip Gaji',
                'description' => 'Menampilkan rincian komponen gaji karyawan termasuk tunjangan, potongan, dan total take home pay.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Pastikan seluruh komponen gaji, potongan, dan tunjangan telah diperiksa sebelum melakukan publish.</li>
            <li>• Gunakan fitur Bulk Publish Payroll untuk efisiensi dalam publikasi slip gaji massal.</li>
            <li>• Lakukan backup data payroll setiap bulan untuk keperluan audit dan arsip.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika mengalami kendala pada proses pengelolaan atau publikasi Laporan Payroll, silakan hubungi tim HR atau Administrator Payroll perusahaan Anda.
            </p>
        </div>
    </div>
@endsection

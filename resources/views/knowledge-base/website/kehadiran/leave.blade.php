@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Kelola Pengajuan Cuti Karyawan',
                'description' => 'Mengatur seluruh proses permohonan cuti tahunan maupun cuti lainnya dari karyawan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Persetujuan & Penolakan Cuti',
                'description' => 'Memudahkan admin atau atasan dalam melakukan approval atau reject terhadap permohonan cuti yang diajukan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Filter Data Cuti',
                'description' => 'Menyediakan filter berdasarkan tanggal, cabang, status, dan tipe cuti untuk memudahkan pencarian data.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Rekap Daftar Cuti',
                'description' => 'Menampilkan daftar pengajuan cuti seluruh karyawan lengkap dengan statusnya (Pending, Approved, Rejected).'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Upload Dokumen Pendukung',
                'description' => 'Karyawan dapat melampirkan dokumen pendukung (seperti surat dokter atau surat izin) pada pengajuan cuti.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Leave',
            'steps' => [
                'Pada halaman utama (Home Page), klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen Leave”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke halaman Dashboard Manajemen Leave.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Manajemen Leave',
            'steps' => [
                'Dashboard ini menampilkan seluruh pengajuan cuti karyawan lengkap dengan status dan detail informasi.',
                [
                    'main' => 'Fitur utama di dalam dashboard meliputi:',
                    'sub' => [
                        'Show Entries: Menentukan jumlah data yang ingin ditampilkan (10, 25, 50, All).',
                        'Search: Memudahkan pencarian data cuti berdasarkan nama karyawan atau kata kunci tertentu.',
                        'Filter Berdasarkan Tanggal Dibuat: Pilih rentang waktu pengajuan cuti yang ingin ditampilkan.',
                        'Filter Cabang: Menampilkan pengajuan cuti berdasarkan cabang perusahaan.',
                        'Filter Status: Menyaring data cuti berdasarkan status pengajuan (Pending, Approved, Rejected).',
                        'Filter Tipe: Menentukan jenis cuti yang ingin dilihat (misalnya Cuti Tahunan, Cuti Melahirkan, Cuti Sakit, dll).'
                    ]
                ]
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambahkan Data Daftar Leave',
            'steps' => [
                'Klik tombol Tambah (+) pada dashboard untuk membuat pengajuan cuti baru.',
                'Akan muncul halaman Tambah Leave dengan form input data.',
                [
                    'main' => 'Isi data sesuai kolom yang tersedia:',
                    'sub' => [
                        'Karyawan: Pilih nama karyawan yang akan mengajukan cuti.',
                        'Kategori: Pilih kategori cuti sesuai jenis pengajuan (Tahunan, Pribadi, Sakit, dll).',
                        'Tanggal Mulai: Masukkan tanggal awal cuti (format: hh/bb/tttt).',
                        'Tanggal Selesai: Masukkan tanggal akhir cuti (format: hh/bb/tttt).',
                        'Foto Dokumen: Unggah dokumen pendukung (jika ada) dengan klik Choose File.',
                        'Alasan: Tulis alasan jelas dan ringkas terkait pengajuan cuti.'
                    ]
                ],
                'Setelah semua data terisi, klik tombol Simpan untuk menyimpan pengajuan cuti.',
                'Data yang telah diinput akan otomatis masuk ke dalam tabel Daftar Leave pada dashboard utama.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Melihat & Menyetujui Pengajuan Leave',
            'steps' => [
                'Pada tabel Daftar Leave, klik tombol Aksi (⋮) di sisi kanan setiap baris data.',
                'Pilih tombol Detail untuk melihat rincian pengajuan cuti.',
                [
                    'main' => 'Halaman Detail Leave akan menampilkan:',
                    'sub' => [
                        'Nama karyawan, divisi, dan jabatan.',
                        'Tanggal cuti dimulai dan berakhir.',
                        'Jenis cuti dan alasan pengajuan.',
                        'Dokumen pendukung (jika dilampirkan).'
                    ]
                ],
                'Setelah meninjau detail, lakukan salah satu tindakan berikut:',
                [
                    'main' => 'Setelah meninjau detail, lakukan salah satu tindakan berikut:',
                    'sub' => [
                        'Klik tombol Approve untuk menyetujui pengajuan cuti.',
                        'Klik tombol Reject untuk menolak pengajuan cuti.'
                    ]
                ],
                'Setelah tindakan dilakukan, status pengajuan akan otomatis diperbarui menjadi Approved atau Rejected.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Manajemen Leave',
                'imageSrc' => 'images/kb/manajemen-leave/dashboard-manajemen-leave.png',
                'imageAlt' => 'Dashboard Manajemen Leave',
                'description' => 'Menampilkan daftar pengajuan cuti lengkap dengan kolom status, cabang, dan tipe cuti.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Leave',
                'imageSrc' => 'images/kb/manajemen-leave/form-tambah-leave.png',
                'imageAlt' => 'Form Tambah Leave',
                'description' => 'Berisi kolom input untuk karyawan, kategori cuti, tanggal cuti, alasan, dan upload dokumen pendukung.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Detail Leave Page',
                'imageSrc' => 'images/kb/manajemen-leave/detail-leave.png',
                'imageAlt' => 'Detail Leave Page',
                'description' => 'Menyajikan rincian lengkap pengajuan cuti dengan tombol Approve dan Reject.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan filter tanggal dan status untuk mempercepat pencarian data pengajuan cuti.</li>
            <li>• Pastikan semua kolom wajib diisi sebelum menyimpan pengajuan baru.</li>
            <li>• Selalu periksa dokumen pendukung (jika ada) sebelum memberikan keputusan Approve atau Reject.</li>
            <li>• Gunakan fitur ini secara berkala untuk memantau keseimbangan cuti tahunan karyawan.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kendala dalam penggunaan fitur Manajemen Leave, silakan hubungi tim HR atau admin sistem perusahaan Anda untuk bantuan lebih lanjut.
            </p>
        </div>
    </div>
@endsection

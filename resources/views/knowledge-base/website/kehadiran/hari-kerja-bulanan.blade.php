@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Input Hari Kerja Bulanan',
                'description' => 'Menentukan jumlah hari kerja resmi perusahaan dalam satu bulan tertentu sesuai kalender kerja internal.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Edit Data Hari Kerja',
                'description' => 'Mengubah jumlah hari kerja yang sudah diinput sebelumnya apabila ada penyesuaian.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Input Hari Libur',
                'description' => 'Menambahkan daftar hari libur nasional, cuti bersama, atau libur perusahaan lainnya dalam bulan berjalan.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Edit & Hapus Hari Libur',
                'description' => 'Melakukan perubahan atau penghapusan pada data hari libur yang telah disimpan.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Assign Karyawan Hari Libur',
                'description' => 'Menetapkan karyawan tertentu yang tetap bekerja pada tanggal hari libur yang telah ditentukan (misalnya shift khusus atau jadwal lembur).'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Hari Kerja Bulanan',
            'steps' => [
                'Pada halaman utama (Home Page), klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian, lalu ketik: “Hari Kerja Bulanan”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke halaman Dashboard Hari Kerja Bulanan.',
                'Alternatifnya, Anda juga dapat membuka menu Modul Kehadiran, kemudian pilih Hari Kerja Bulanan dari daftar tools.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Hari Kerja Bulanan',
            'steps' => [
                'Dashboard menampilkan gambaran umum tentang jumlah hari kerja dan hari libur dalam satu bulan tertentu.',
                'Di halaman ini terdapat kolom Tambah Hari Kerja Bulan Ini serta tabel Data Jumlah Hari Kerja yang berisi informasi data yang telah diinput.'
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambahkan Data Hari Kerja Bulanan',
            'steps' => [
                'Klik tombol Tambah (+) pada bagian Tambah Hari Kerja Bulan Ini.',
                'Isi data jumlah hari kerja sesuai ketentuan perusahaan untuk bulan yang sedang diatur.',
                'Setelah selesai, klik tombol Simpan.',
                'Data yang sudah diinput akan otomatis muncul di tabel Data Jumlah Hari Kerja.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Menambahkan Hari Libur',
            'steps' => [
                'Klik tombol Hari Libur untuk membuka menu input data hari libur.',
                'Akan muncul halaman Tambah Data Hari Libur.',
                [
                    'main' => 'Isi kolom sesuai instruksi berikut:',
                    'sub' => [
                        'Tanggal: Pilih tanggal libur pada kalender sesuai bulan yang sedang dikelola.',
                        'Jenis Libur: Pilih jenis libur (misalnya Libur Nasional atau Cuti Bersama).',
                        'Nama Hari Libur: Masukkan nama atau keterangan hari libur (contoh: Hari Raya Idul Fitri, Tahun Baru Masehi).'
                    ]
                ],
                'Setelah semua kolom terisi, klik tombol Simpan.',
                'Data akan otomatis muncul pada tabel Data Jumlah Hari Libur.'
            ]
        ])

        <!-- Langkah 5 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 5,
            'title' => 'Edit & Hapus Data Hari Kerja / Hari Libur',
            'steps' => [
                'Klik tombol Edit untuk memperbarui data hari kerja atau hari libur yang sudah tersimpan.',
                'Klik tombol Delete untuk menghapus data hari kerja atau libur yang tidak lagi berlaku.'
            ]
        ])

        <!-- Langkah 6 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 6,
            'title' => 'Assign Karyawan pada Hari Libur',
            'steps' => [
                'Pada tabel Daftar Holiday, klik tombol Karyawan di kolom kanan.',
                'Akan muncul dashboard untuk memilih karyawan yang tetap bekerja pada hari libur yang sudah ditentukan.',
                'Pilih karyawan yang diinginkan, lalu klik Simpan untuk menetapkan jadwal kerja pada hari tersebut.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Hari Kerja Bulanan',
                'imageSrc' => 'images/kb/hari-kerja-bulanan/dashboard-hari-kerja.png',
                'imageAlt' => 'Dashboard Hari Kerja Bulanan',
                'description' => 'Menampilkan jumlah hari kerja dan hari libur dalam bulan berjalan, dengan tombol aksi untuk pengelolaan data.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Hari Kerja Bulanan',
                'imageSrc' => 'images/kb/hari-kerja-bulanan/form-tambah-hari-kerja.png',
                'imageAlt' => 'Form Tambah Hari Kerja Bulanan',
                'description' => 'Form input untuk menentukan jumlah hari kerja resmi perusahaan.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Hari Libur',
                'imageSrc' => 'images/kb/hari-kerja-bulanan/form-tambah-hari-libur.png',
                'imageAlt' => 'Form Tambah Hari Libur',
                'description' => 'Form untuk menambahkan data hari libur nasional, cuti bersama, atau libur internal perusahaan.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Daftar Holiday – Assign Karyawan',
                'imageSrc' => 'images/kb/hari-kerja-bulanan/assign-karyawan-hari-libur.png',
                'imageAlt' => 'Daftar Holiday – Assign Karyawan',
                'description' => 'Tampilan daftar karyawan yang dapat ditugaskan bekerja pada hari libur tertentu.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Pastikan data hari kerja dan hari libur selalu diperbarui setiap awal bulan agar sesuai dengan kalender resmi perusahaan.</li>
            <li>• Gunakan fitur Edit untuk menyesuaikan perubahan kalender kerja tanpa harus menghapus data lama.</li>
            <li>• Gunakan fitur Assign Karyawan untuk mengelola jadwal kerja khusus pada tanggal libur.</li>
            <li>• Selalu periksa kembali jumlah hari kerja dan hari libur agar data kehadiran dan perhitungan payroll tetap akurat.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kendala dalam penggunaan fitur Hari Kerja Bulanan, silakan hubungi tim HR atau admin sistem perusahaan Anda.
            </p>
        </div>
    </div>
@endsection

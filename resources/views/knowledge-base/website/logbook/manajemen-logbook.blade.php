@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pencatatan Aktivitas Kerja Karyawan',
            'description' => 'Dashboard ini berfungsi untuk mencatat dan melacak aktivitas atau tugas harian yang dilakukan oleh karyawan secara sistematis.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Pemantauan dan Penilaian Kinerja Harian',
            'description' => 'Memungkinkan atasan langsung untuk melakukan penilaian terhadap hasil kerja dan capaian karyawan berdasarkan periode tertentu.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Monitoring Status Logbook',
            'description' => 'Menyediakan tampilan status logbook yang memudahkan HR dan manajer dalam memonitor perkembangan pekerjaan secara real-time.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Manajemen Logbook',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik kolom pencarian, lalu ketik: “Manajemen Logbook”.',
            'Pilih hasil pencarian untuk membuka Dashboard Manajemen Logbook.',
            'Alternatif lainnya, buka Modul Logbook, lalu pilih Manajemen Logbook dari daftar menu yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard Manajemen Logbook',
        'steps' => [
            [
                'main' => 'Dashboard ini terdiri dari dua tabel utama, yaitu:',
                'sub' => [
                    'Tabel Penilaian Logbook – menampilkan data aktivitas dan penilaian logbook setiap karyawan.',
                    'Tabel Monitor Status Logbook – berfungsi untuk memantau progres dan status logbook seluruh karyawan.'
                ]
            ],
            [
                'main' => 'Fitur pada tampilan dashboard meliputi:',
                'sub' => [
                    'Show Entries: Menentukan jumlah data yang ditampilkan (10/25/50/All).',
                    'Search: Memudahkan pencarian data logbook berdasarkan kata kunci tertentu.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Menambahkan Data Logbook',
        'steps' => [
            'Klik tombol Tambah (+) pada dashboard Data Logbook.',
            'Akan muncul Form Tambah Objek Penilaian.',
            [
                'main' => 'Isi form sesuai dengan ketentuan berikut:',
                'sub' => [
                    'Periode Penilaian Logbook: Pilih bulan dan tahun periode penilaian sesuai kebutuhan.',
                    'Tanggal Mulai: Masukkan tanggal mulai periode penilaian (format HH/BB/TTTT).',
                    'Tanggal Selesai: Masukkan tanggal akhir periode penilaian (format HH/BB/TTTT).'
                ]
            ],
            'Klik tombol Simpan (💾) untuk menyimpan data objek penilaian.',
            'Tampilan akan kembali ke halaman Data Logbook, dan data baru akan otomatis muncul di Tabel Penilaian Logbook.'
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Penilaian Logbook Karyawan',
        'steps' => [
            [
                'main' => 'Setelah periode penilaian dibuat, atasan langsung dapat memberikan nilai terhadap logbook masing-masing karyawan:',
                'sub' => [
                    'Pada tabel Penilaian Logbook, klik tombol Nilai Sekarang (📝).',
                    'Akan muncul tampilan tabel penilaian logbook berdasarkan periode yang sudah ditentukan.',
                    'Isi capaian logbook karyawan sesuai target dan indikator yang berlaku.',
                    'Klik tombol Simpan (💾) untuk menyimpan penilaian.',
                    'Status penilaian logbook akan otomatis berubah pada tabel utama menjadi “Tersimpan” atau “Selesai Dinilai”.'
                ]
            ]
        ]
    ])

    {{-- Langkah 5 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 5,
        'title' => 'Pengelolaan Data Logbook',
        'steps' => [
            [
                'main' =>'Pada tabel Penilaian Logbook, tersedia tombol Aksi (⋮) di sisi kanan setiap baris data dengan beberapa fungsi berikut:',
                'sub' => [
                    'Detail (👁️): Melihat informasi lengkap mengenai penilaian logbook karyawan.',
                    'Delete (🗑️): Menghapus data logbook yang dipilih dari daftar.'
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
            'title' => 'Dashboard Manajemen Logbook',
            'imageSrc' => 'images/kb/logbook/dashboard-logbook.png',
            'imageAlt' => 'Dashboard Manajemen Logbook',
            'description' => 'Menampilkan tabel penilaian logbook dan monitor status logbook seluruh karyawan secara real-time.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Form Tambah Logbook',
            'imageSrc' => 'images/kb/logbook/form-tambah-logbook.png',
            'imageAlt' => 'Form Tambah Logbook',
            'description' => 'Digunakan untuk menentukan periode dan rentang waktu penilaian logbook sebelum dilakukan proses evaluasi.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Pastikan periode logbook dibuat sesuai dengan jadwal evaluasi (harian, mingguan, atau bulanan).</li>
        <li>• Lakukan penilaian secara rutin untuk menjaga konsistensi monitoring kinerja.</li>
        <li>• Gunakan kolom deskripsi capaian dengan jelas agar hasil evaluasi dapat lebih objektif.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Apabila terdapat kendala dalam proses input, penilaian, atau monitoring logbook, silakan hubungi Tim HR Performance / Administrator Modul Logbook untuk bantuan teknis lebih lanjut.
        </p>
    </div>
</div>
@endsection

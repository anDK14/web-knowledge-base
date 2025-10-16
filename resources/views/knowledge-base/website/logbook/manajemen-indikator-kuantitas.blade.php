@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Penetapan Indikator Kuantitatif (KPI)',
            'description' => 'Memungkinkan perusahaan untuk menetapkan dan memantau indikator kinerja karyawan secara numerik dan terukur, seperti jumlah produk, transaksi, atau aktivitas kerja lainnya.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Analisis Kinerja Kuantitatif',
            'description' => 'Dashboard ini menyediakan basis data yang mendukung proses evaluasi kinerja berbasis kuantitas secara objektif dan transparan.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Manajemen Data KPI per Jabatan',
            'description' => 'Setiap jabatan dapat memiliki indikator, bobot, serta frekuensi pengukuran yang berbeda, disesuaikan dengan karakteristik pekerjaannya.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Manajemen Indikator Kuantitas',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik kolom pencarian, lalu ketik: “Manajemen Indikator Kuantitas”.',
            'Pilih hasil pencarian untuk membuka Dashboard Manajemen Indikator Kuantitas.',
            'Alternatif lainnya, buka Modul Logbook, lalu pilih Manajemen Indikator Kuantitas dari daftar menu yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard Manajemen Indikator Kuantitas',
        'steps' => [
            'Dashboard ini menampilkan daftar seluruh indikator kuantitatif yang telah ditetapkan berdasarkan jabatan atau posisi kerja.',
            [
                'main' => 'Fitur yang tersedia pada dashboard:',
                'sub' => [
                    'Show Entries: Mengatur jumlah data yang ingin ditampilkan (10/25/50/All).',
                    'Search: Memudahkan pencarian data indikator berdasarkan kata kunci tertentu.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Menambahkan Data Indikator Kuantitas',
        'steps' => [
            'Klik tombol Tambah (+) pada dashboard Manajemen Indikator Kuantitas.',
            'Akan muncul Form Tambah Indikator Kuantitas.',
            [
                'main' => 'Isi data sesuai ketentuan berikut:',
                'sub' => [
                    'Jabatan: Pilih jabatan atau posisi terkait indikator tersebut.',
                    'Tupoksi: Masukkan tugas pokok dan fungsi pekerjaan.',
                    'KPI (Key Performance Indicator): Masukkan indikator utama yang akan diukur.',
                    'PI (Performance Indicator): Masukkan indikator tambahan (opsional).',
                    'Bobot: Input bobot KPI sesuai ketentuan (total seluruh bobot harus mencapai 100%).',
                    'Frekuensi: Tentukan frekuensi penilaian (misalnya: harian, mingguan, bulanan).'
                ]
            ],
            'Klik tombol Tambah (+) untuk menambahkan KPI tambahan jika diperlukan.',
            'Klik tombol Simpan (💾) untuk menyimpan data indikator kuantitas.',
            'Setelah tersimpan, sistem akan kembali ke dashboard utama, dan data baru akan langsung muncul pada tabel Data Indikator Kuantitas.'
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Pengelolaan Data Indikator Kuantitas',
        'steps' => [
            [
                'main' => 'Pada tabel Data Indikator Kuantitas, tersedia tombol Aksi (⋮) di sisi kanan setiap baris data dengan fungsi sebagai berikut:',
                'sub' => [
                    'Detail Indikator (👁️): Melihat detail lengkap informasi indikator kuantitatif, termasuk jabatan, tupoksi, KPI, bobot, dan frekuensi.',
                    'Edit Indikator (✏️): Melakukan perubahan pada data indikator yang sudah dibuat.',
                    'Deactive / Active (⏸️/▶️): Mengaktifkan atau menonaktifkan indikator yang telah didaftarkan.',
                    'Hapus Indikator (🗑️): Menghapus data indikator kuantitatif yang dipilih dari sistem.'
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
            'title' => 'Dashboard Manajemen Indikator Kuantitas',
            'imageSrc' => 'images/kb/logbook/dashboard-indikator-kuantitas.png',
            'imageAlt' => 'Dashboard Manajemen Indikator Kuantitas',
            'description' => 'Menampilkan daftar indikator kuantitatif berdasarkan jabatan, beserta KPI, bobot, dan status aktifnya.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Form Tambah Indikator Kuantitas',
            'imageSrc' => 'images/kb/logbook/form-tambah-indikator.png',
            'imageAlt' => 'Form Tambah Indikator Kuantitas',
            'description' => 'Digunakan untuk menetapkan indikator kinerja baru dengan detail jabatan, KPI, bobot, dan frekuensi pengukuran.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <h4 class="font-semibold text-yellow-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-yellow-700 space-y-1 text-sm">
        <li>• Pastikan total bobot KPI untuk setiap jabatan mencapai 100% agar perhitungan kinerja berjalan dengan benar.</li>
        <li>• Gunakan frekuensi penilaian sesuai kebutuhan operasional (misal: mingguan untuk tim sales, bulanan untuk tim administrasi).</li>
        <li>• Lakukan pengecekan berkala pada status Active/Deactive untuk memastikan indikator yang digunakan selalu relevan.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-yellow-200">
        <h4 class="font-semibold text-yellow-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-yellow-700 text-sm">
            Jika Anda mengalami kendala dalam menambahkan atau mengelola data indikator kuantitatif, silakan hubungi Administrator Modul Logbook atau Tim HR Performance Management untuk bantuan lebih lanjut.
        </p>
    </div>
</div>
@endsection

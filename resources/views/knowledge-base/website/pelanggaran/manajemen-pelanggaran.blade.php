@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pencatatan Pelanggaran Karyawan',
            'description' => 'Dashboard ini berfungsi untuk mencatat setiap pelanggaran yang dilakukan oleh karyawan secara sistematis dan terdokumentasi dengan baik.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Pemantauan dan Tindak Lanjut',
            'description' => 'Memungkinkan HR dan atasan langsung untuk memantau proses penanganan pelanggaran, mulai dari pelaporan, bukti, hingga tindakan yang diambil.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Integrasi dengan Master Jenis Pelanggaran',
            'description' => 'Setiap pelanggaran dapat dikategorikan sesuai dengan jenis dan tingkat pelanggarannya berdasarkan data yang telah diatur pada dashboard Master Jenis Pelanggaran.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Manajemen Pelanggaran',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik kolom pencarian, lalu ketik: “Manajemen Pelanggaran”.',
            'Pilih hasil pencarian untuk membuka Dashboard List Pelanggaran.',
            'Alternatif lainnya, buka Modul Pelanggaran, lalu pilih Manajemen Pelanggaran dari daftar menu yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard Manajemen Pelanggaran',
        'steps' => [
            'Dashboard ini menampilkan daftar pelanggaran yang sudah tercatat di dalam sistem.',
            [
                'main' => 'Fitur pada tampilan dashboard meliputi:',
                'sub' => [
                    'Show Entries: Menentukan jumlah data yang ditampilkan (10/25/50/All).',
                    'Search: Memudahkan pencarian data pelanggaran berdasarkan kata kunci tertentu.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Menambahkan Data Pelanggaran Baru',
        'steps' => [
            'Klik tombol Tambah (+) pada dashboard List Pelanggaran.',
            'Akan muncul Form Tambah Pelanggaran.',
            [
                'main' => 'Isi form dengan data berikut:',
                'sub' => [
                    'Karyawan: Pilih nama karyawan yang melakukan pelanggaran.',
                    'Jenis Pelanggaran: Pilih jenis pelanggaran berdasarkan kategori yang telah ditentukan pada Master Jenis Pelanggaran.',
                    'Nama Pelanggaran: Masukkan nama atau judul pelanggaran yang dilakukan.',
                    'Tanggal Dilakukan Pelanggaran: Masukkan tanggal kejadian pelanggaran dengan format HH/BB/TTTT.',
                    'Lokasi Dilakukan Pelanggaran: Tuliskan tempat atau lokasi terjadinya pelanggaran.',
                    'Bukti Pelanggaran: Unggah dokumen atau gambar yang menjadi bukti pelanggaran.',
                    'Deskripsi Pelanggaran: Jelaskan secara singkat dan jelas mengenai detail pelanggaran yang dilakukan.'
                ]
            ],
            'Klik tombol Simpan (💾) untuk menyimpan data pelanggaran.',
            'Setelah tersimpan, tampilan akan kembali ke dashboard utama, dan data pelanggaran akan otomatis muncul pada tabel List Pelanggaran.'
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Pengelolaan Data Pelanggaran',
        'steps' => [
            [
                'main' => 'Pada tabel Data Pelanggaran, terdapat tombol Aksi (⋮) di sisi kanan setiap baris data dengan beberapa fungsi berikut:',
                'sub' => [
                    'Detail (👁️): Melihat informasi lengkap mengenai pelanggaran, termasuk bukti dan deskripsi.',
                    'Edit (✏️): Melakukan perubahan atau pembaruan pada informasi pelanggaran yang sudah tercatat.',
                    'Delete (🗑️): Menghapus data pelanggaran yang sudah tidak diperlukan.'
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
            'title' => 'Dashboard Manajemen Pelanggaran',
            'imageSrc' => 'images/kb/pelanggaran/dashboard-manajemen-pelanggaran.png',
            'imageAlt' => 'Dashboard Manajemen Pelanggaran',
            'description' => 'Menampilkan daftar pelanggaran karyawan beserta informasi detail seperti nama pelanggaran, karyawan terkait, tanggal kejadian, dan status penanganannya.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Form Tambah Pelanggaran',
            'imageSrc' => 'images/kb/pelanggaran/form-tambah-pelanggaran.png',
            'imageAlt' => 'Form Tambah Pelanggaran',
            'description' => 'Digunakan untuk mencatat pelanggaran baru lengkap dengan detail kejadian, lokasi, bukti, dan deskripsi pelanggaran.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <h4 class="font-semibold text-yellow-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-yellow-700 space-y-1 text-sm">
        <li>• Pastikan setiap pelanggaran dicatat lengkap dengan bukti pendukung untuk menjaga validitas data.</li>
        <li>• Gunakan kategori pelanggaran yang konsisten sesuai daftar di Master Jenis Pelanggaran agar data pelaporan tetap terstruktur.</li>
        <li>• Lakukan review berkala terhadap pelanggaran yang tercatat untuk mendukung proses evaluasi kinerja dan kedisiplinan karyawan.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-yellow-200">
        <h4 class="font-semibold text-yellow-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-yellow-700 text-sm">
            Apabila terdapat kendala dalam proses pencatatan atau pengelolaan pelanggaran, silakan hubungi Tim HRGA / Compliance atau Administrator Modul Pelanggaran untuk bantuan teknis lebih lanjut.
        </p>
    </div>
</div>
@endsection

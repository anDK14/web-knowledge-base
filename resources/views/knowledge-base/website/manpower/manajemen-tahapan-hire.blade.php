@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pengelolaan Tahapan Rekrutmen yang Terstruktur',
            'description' => 'Dashboard ini berfungsi untuk memantau dan mengatur seluruh tahapan proses rekrutmen calon karyawan, mulai dari penerimaan lamaran hingga tahap penawaran kerja.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Monitoring Progres Rekrutmen',
            'description' => 'Memudahkan HR dalam melacak status setiap kandidat berdasarkan tahapan seleksi yang telah ditentukan.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Efisiensi Proses Perekrutan',
            'description' => 'Dengan tampilan yang ringkas dan fitur edit langsung, HR dapat memperbarui dan menyesuaikan tahapan seleksi secara cepat.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Manajemen Tahapan Hire',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik kolom pencarian, lalu ketik: “Manajemen Tahapan Hire”.',
            'Pilih hasil pencarian yang muncul untuk masuk ke Dashboard List Tahapan Hire.',
            'Alternatif lainnya, buka Modul Manpower, kemudian pilih Manajemen Tahapan Hire dari daftar menu yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard Manajemen Tahapan Hire',
        'steps' => [
            'Dashboard ini menampilkan daftar tahapan proses rekrutmen yang digunakan dalam sistem perusahaan.',
            [
                'main' => 'Fitur utama pada tampilan dashboard:',
                'sub' => [
                    'Show Entries: Menentukan jumlah data yang ingin ditampilkan (10/25/50/All).',
                    'Search: Memudahkan pencarian data berdasarkan cabang atau kata kunci tertentu.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Menambahkan Informasi Tahapan Hire',
        'steps' => [
            'Klik tombol Tambah (+) pada dashboard List Tahapan Hire.',
            'Akan muncul halaman Tambah Tahapan Hire.',
            [
                'main' => 'Isi informasi berikut:',
                'sub' => [
                    'Nama Tahapan Hire: Masukkan nama tahapan rekrutmen sesuai proses yang berlaku di perusahaan (contoh: Screening CV, Interview HR, Interview User, Medical Check-Up, dan sebagainya).'
                ]
            ],
            'Klik tombol Submit (💾) untuk menyimpan data.',
            'Setelah data disimpan, tampilan akan kembali ke dashboard List Tahapan Hire, dan tahapan baru yang telah diinput akan otomatis muncul di tabel Data Tahapan Hire.'
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Mengelola Data Tahapan Hire',
        'steps' => [
            [
                'main' => 'Pada tabel Data Tahapan Hire, terdapat beberapa tombol aksi yang berfungsi untuk pengelolaan data, antara lain:',
                'sub' => [
                    'Edit (✏️): Mengubah informasi pada tahapan rekrutmen yang sudah ada.',
                    'Delete (🗑️): Menghapus data tahapan yang dipilih.',
                    'Aktifkan/Nonaktifkan (🔘): Mengaktifkan atau menonaktifkan tahapan rekrutmen tertentu sesuai kebutuhan.'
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
            'title' => 'Dashboard Manajemen Tahapan Hire',
            'imageSrc' => 'images/kb/manpower/dashboard-tahapan-hire.png',
            'imageAlt' => 'Dashboard Manajemen Tahapan Hire',
            'description' => 'Menampilkan daftar seluruh tahapan proses rekrutmen yang digunakan oleh perusahaan beserta status aktif atau nonaktif.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Form Tambah Tahapan Hire',
            'imageSrc' => 'images/kb/manpower/form-tambah-tahapan-hire.png',
            'imageAlt' => 'Form Tambah Tahapan Hire',
            'description' => 'Digunakan untuk menambahkan tahapan baru dalam proses rekrutmen seperti Screening CV, Interview HR, Interview User, dan lainnya.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Gunakan nama tahapan yang konsisten agar memudahkan proses tracking kandidat.</li>
        <li>• Tahapan yang dinonaktifkan tidak akan muncul dalam proses rekrutmen aktif.</li>
        <li>• Pastikan setiap posisi memiliki tahapan hire yang lengkap untuk meminimalisir kesalahan dalam proses seleksi.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Jika mengalami kendala dalam pengelolaan tahapan rekrutmen, silakan hubungi Tim HR Recruitment atau PIC Modul Manpower untuk bantuan lebih lanjut.
        </p>
    </div>
</div>
@endsection

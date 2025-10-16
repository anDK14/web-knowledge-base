@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pengelolaan Kompetensi Inti Perusahaan',
            'description' => 'Dashboard ini berfungsi sebagai pusat data kompetensi inti yang menjadi landasan utama dalam pengembangan karyawan dan kesuksesan organisasi.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Pemetaan Kompetensi Berdasarkan Jabatan dan Level',
            'description' => 'Setiap kompetensi dapat dipetakan sesuai jabatan serta level karyawan, sehingga memudahkan dalam proses penilaian dan pengembangan SDM.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Manajemen Data Terstruktur',
            'description' => 'Tersedia beberapa tabel utama untuk mengelola data Core Point, Kompetensi Umum, dan Indikator Kompetensi secara sistematis.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Manajemen Core Competency',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik kolom pencarian, lalu ketik: “Manajemen Core Competence”.',
            'Pilih hasil pencarian untuk membuka Dashboard Manajemen Core Competence.',
            'Alternatif lainnya, buka Modul Penilaian 360, lalu pilih Manajemen Core Competence dari daftar menu yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard',
        'steps' => [
            [
                'main' => 'Dashboard Manajemen Core Competency memiliki 3 jenis tabel utama:',
                'sub' => [
                    'Tabel Data Core Point – berisi daftar core value dan deskripsi kompetensi inti perusahaan.',
                    'Tabel Data Kompetensi Umum – menampilkan jenis kompetensi umum yang dimiliki oleh masing-masing core point.',
                    'Tabel Data Indikator Kompetensi Umum – menyajikan indikator perilaku yang menggambarkan capaian dari setiap kompetensi.'
                ]
            ],
            [
                'main' => 'Catatan:',
                'sub' => [
                    'Show Entries: Menentukan jumlah data yang ingin ditampilkan (10/25/50/All).',
                    'Search: Digunakan untuk mencari data dengan cepat berdasarkan kata kunci tertentu.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Menambah Data Core Point',
        'steps' => [
            'Klik tombol Tambah (➕) pada dashboard Manajemen Core Competence.',
            'Akan muncul Page Tambah Core Point.',
            [
                'main' => 'Isi data sesuai ketentuan perusahaan:',
                'sub' => [
                    'Kode Core Point: Masukkan kode unik untuk setiap core point.',
                    'Core Value: Masukkan nilai inti perusahaan.',
                    'Deskripsi Core Point: Jelaskan makna dan tujuan dari core point tersebut.'
                ]
            ],
            'Klik tombol Simpan (💾) untuk menyimpan data.',
            'Setelah tersimpan, data Core Point akan muncul pada tabel Data Core Point di dashboard utama.'
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Tools pada Data Core Point',
        'steps' => [
            [
                'main' => 'Setiap baris data Core Point memiliki tombol Aksi (⋮) dengan beberapa fungsi berikut:',
                'sub' => [
                    'Tambah Kompetensi: Menambahkan data kompetensi yang terkait dengan core point tersebut.',
                    'Detail: Melihat detail informasi dan daftar indikator kompetensi umum.',
                    'Edit: Mengubah informasi yang telah dibuat sebelumnya.',
                    'Delete: Menghapus data Core Point yang tidak diperlukan.'
                ]
            ]
        ]
    ])

    {{-- Langkah 5 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 5,
        'title' => 'Menambah Data Kompetensi Umum',
        'steps' => [
            'Klik tombol Tambah Kompetensi (➕) pada kolom Data Kompetensi Umum yang sudah diinput sebelumnya.',
            'Setelah kompetensi umum berhasil ditambahkan, lanjutkan ke tahap berikutnya untuk menambah indikator.'
        ]
    ])

    {{-- Langkah 6 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 6,
        'title' => 'Menambah Data Indikator Kompetensi Umum',
        'steps' => [
            'Klik tombol Tambah Indikator (➕) pada tabel Data Indikator Kompetensi Umum.',
            'Akan muncul Page Tambah Data Indikator.',
            [
                'main' => 'Isi data sesuai ketentuan:',
                'sub' => [
                    'Core Point: Otomatis menyesuaikan dengan pilihan kompetensi awal.',
                    'Kompetensi Umum: Pilih dari dropdown sesuai kebutuhan.',
                    'Kode Indikator: Masukkan kode unik indikator.',
                    'Indikator Perilaku: Deskripsikan perilaku yang diharapkan untuk kompetensi tersebut.'
                ]
            ],
            'Klik tombol Simpan (💾) untuk menyimpan data indikator.',
            'Data indikator kompetensi akan muncul secara otomatis pada tabel Data Indikator Kompetensi Umum di dashboard utama.'
        ]
    ])

    {{-- Langkah 7 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 7,
        'title' => 'Tools pada Tabel Data Indikator Kompetensi',
        'steps' => [
            [
                'main' => 'Setiap data indikator memiliki tombol Aksi (⋮) dengan fungsi:',
                'sub' => [
                    'Tambah Indikator: Menambahkan indikator tambahan pada kompetensi yang sama.',
                    'Edit: Mengubah informasi indikator yang sudah ada.',
                    'Delete: Menghapus data indikator yang dipilih.'
                ]
            ]
        ]
    ])

</div>
@endsection

@section('contoh-tampilan')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Tabel Data Core Point',
            'imageSrc' => 'images/kb/core-competency/data-core-point.png',
            'imageAlt' => 'Tabel Data Core Point',
            'description' => 'Menampilkan daftar core value dan deskripsi kompetensi inti perusahaan yang menjadi dasar pengembangan SDM.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Tabel Kompetensi Umum',
            'imageSrc' => 'images/kb/core-competency/data-kompetensi-umum.png',
            'imageAlt' => 'Tabel Data Kompetensi Umum',
            'description' => 'Berisi jenis kompetensi umum yang terkait dengan masing-masing core point.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Tabel Indikator Kompetensi',
            'imageSrc' => 'images/kb/core-competency/data-indikator-kompetensi.png',
            'imageAlt' => 'Tabel Data Indikator Kompetensi',
            'description' => 'Menampilkan indikator perilaku yang menjadi acuan dalam pengukuran kompetensi karyawan.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Pastikan setiap Core Point memiliki deskripsi dan indikator perilaku yang jelas agar dapat digunakan secara efektif pada sistem penilaian kinerja.</li>
        <li>• Gunakan struktur kode indikator yang konsisten untuk memudahkan pelacakan dan pelaporan.</li>
        <li>• Review secara berkala daftar kompetensi agar selalu relevan dengan perkembangan organisasi.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Jika mengalami kendala dalam pengelolaan data kompetensi atau indikator perilaku, silakan hubungi Tim HR Development / Administrator Modul Penilaian 360 untuk bantuan lebih lanjut.
        </p>
    </div>
</div>
@endsection

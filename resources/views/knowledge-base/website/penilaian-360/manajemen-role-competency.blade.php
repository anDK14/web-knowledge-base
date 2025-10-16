@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pemetaan Kompetensi Berdasarkan Jabatan',
            'description' => 'Dashboard ini berfungsi sebagai pusat pengelolaan kompetensi yang dibutuhkan untuk setiap peran atau jabatan di perusahaan, guna memastikan setiap posisi memiliki standar kompetensi yang tepat.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Penyusunan Profil Kompetensi Karyawan',
            'description' => 'Mendukung proses pengembangan karir dengan menyesuaikan kompetensi inti dan indikator perilaku terhadap jabatan masing-masing karyawan.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Manajemen Data Terstruktur',
            'description' => 'Menyediakan dua tabel utama untuk pengelolaan data kompetensi dan indikator perilaku secara sistematis dan terintegrasi.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Manajemen Role Competency',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik kolom pencarian, lalu ketik: “Manajemen Role Competency”.',
            'Pilih hasil pencarian untuk membuka Dashboard Manajemen Role Competency.',
            'Alternatif lainnya, buka Modul Penilaian 360, kemudian pilih Manajemen Role Competence dari daftar menu yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard',
        'steps' => [
            [
                'main' => 'Dashboard Manajemen Role Competence memiliki 2 jenis tabel utama:',
                'sub' => [
                    'Tabel Data Role Competence – menampilkan daftar kompetensi berdasarkan jabatan.',
                    'Tabel Data Indikator Role Competence – berisi indikator perilaku yang digunakan untuk mengukur pencapaian kompetensi pada masing-masing jabatan.'
                ]
            ],
            [
                'main' => 'Catatan:',
                'sub' => [
                    'Show Entries: Menentukan jumlah data yang ingin ditampilkan (10/25/50/All).',
                    'Search: Memudahkan pencarian data dengan menggunakan kata kunci tertentu.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Menambah Data Role Competence',
        'steps' => [
            'Klik tombol Tambah Data Kompetensi (➕) pada dashboard Manajemen Role Competence.',
            'Akan muncul Page Tambah Data Role Competence.',
            [
                'main' => 'Isi data sesuai dengan ketentuan:',
                'sub' => [
                    'Jabatan: Pilih jabatan dari dropdown yang tersedia.',
                    'Kode: Masukkan kode jabatan sesuai ketentuan perusahaan.',
                    'Specific Softskill: Isi dengan kemampuan atau soft skill spesifik yang relevan dengan jabatan tersebut.',
                    'Definisi: Jelaskan definisi atau penjelasan dari soft skill yang dimaksud.'
                ]
            ],
            'Klik tombol Tambah (➕) jika ingin menambahkan data Role Competence lainnya.',
            'Setelah semua data selesai diinput, klik tombol Simpan (💾) untuk menyimpan data.',
            'Setelah disimpan, data akan muncul secara otomatis pada tabel Data Role Competence di dashboard utama.'
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Tools pada Tabel Data Role Competence',
        'steps' => [
            [
                'main' => 'Setiap baris pada tabel memiliki tombol Aksi (⋮) dengan beberapa fungsi berikut:',
                'sub' => [
                    'Detail: Melihat detail lengkap informasi role competence.',
                    'Edit: Melakukan perubahan atau pembaruan pada data yang telah diinput.',
                    'Delete: Menghapus data role competence yang tidak diperlukan.'
                ]
            ]
        ]
    ])

    {{-- Langkah 5 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 5,
        'title' => 'Menambah Data Indikator Role Competence',
        'steps' => [
            'Klik tombol Tambah Indikator (➕) pada kolom Data Role Competence yang sudah diinput.',
            'Akan muncul Page Tambah Data Indikator Role Competence.',
            [
                'main' => 'Isi data indikator sesuai dengan ketentuan berikut:',
                'sub' => [
                    'Jabatan: Pilih jabatan dari dropdown.',
                    'Role Competence: Pilih kompetensi peran yang sesuai.',
                    'Kode Indikator: Masukkan kode indikator perilaku.',
                    'Indikator Perilaku: Deskripsikan indikator perilaku yang harus dicapai oleh karyawan pada jabatan tersebut.'
                ]
            ],
            'Klik tombol Tambah (➕) untuk menambah indikator tambahan jika diperlukan.',
            'Setelah semua indikator selesai diinput, klik tombol Simpan (💾) untuk menyimpan data indikator.',
            'Data yang telah disimpan akan otomatis muncul pada tabel Data Indikator Role Competence.'
        ]
    ])

    {{-- Langkah 6 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 6,
        'title' => 'Tools pada Tabel Data Indikator Role Competence',
        'steps' => [
            [
                'main' => 'Setiap data indikator memiliki tombol Aksi (⋮) dengan fungsi sebagai berikut:',
                'sub' => [
                    'Edit: Mengubah informasi indikator perilaku yang sudah ada.',
                    'Delete: Menghapus indikator perilaku yang dipilih.'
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
            'title' => 'Tabel Data Role Competence',
            'imageSrc' => 'images/kb/role-competency/data-role-competence.png',
            'imageAlt' => 'Tabel Data Role Competence',
            'description' => 'Menampilkan daftar kompetensi yang telah ditetapkan untuk setiap jabatan di perusahaan.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Tabel Data Indikator Role Competence',
            'imageSrc' => 'images/kb/role-competency/data-indikator-role-competence.png',
            'imageAlt' => 'Tabel Data Indikator Role Competence',
            'description' => 'Menampilkan indikator perilaku yang menjadi dasar pengukuran pencapaian kompetensi setiap jabatan.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Pastikan setiap Role Competence memiliki indikator perilaku yang jelas dan terukur untuk mendukung proses penilaian kinerja.</li>
        <li>• Gunakan kode jabatan dan kode indikator yang konsisten untuk memudahkan pelacakan data.</li>
        <li>• Lakukan review kompetensi secara berkala agar tetap sesuai dengan kebutuhan organisasi dan perkembangan jabatan.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Apabila terdapat kendala dalam pengelolaan data Role Competence atau Indikator Perilaku, silakan hubungi Tim HR Development / Administrator Modul Penilaian 360 untuk bantuan lebih lanjut.
        </p>
    </div>
</div>
@endsection

@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pengelolaan Kompetensi Teknis Karyawan',
            'description' => 'Dashboard ini berfokus pada pengelolaan, pemetaan, dan pengembangan kompetensi teknis yang dimiliki karyawan agar sesuai dengan kebutuhan perusahaan.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Pusat Data Kompetensi Teknis Perusahaan',
            'description' => 'Menyediakan informasi lengkap mengenai berbagai kompetensi teknis yang diperlukan oleh setiap jabatan, termasuk bobot penilaian dan indikator pengukuran.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Dukungan untuk Penilaian dan Pengembangan SDM',
            'description' => 'Membantu HR dan manajemen dalam menyusun program pengembangan berbasis kompetensi yang terukur dan relevan dengan kebutuhan organisasi.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Manajemen Kompetensi Teknis',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik kolom pencarian, lalu ketik: “Manajemen Kompetensi Teknis”.',
            'Pilih hasil pencarian untuk membuka Dashboard Manajemen Kompetensi Teknis.',
            'Alternatif lainnya, buka Modul Penilaian 360, lalu pilih Manajemen Kompetensi Teknis dari daftar menu yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard',
        'steps' => [
            [
                'main' => 'Dashboard Manajemen Kompetensi Teknis terdiri dari 2 jenis tabel utama:',
                'sub' => [
                    'Tabel Data Technical Measurement – berisi daftar kompetensi teknis utama berdasarkan jabatan dan bobot penilaian.',
                    'Tabel Data Indikator Technical Measurement – menampilkan indikator perilaku dan pengukuran untuk setiap kompetensi teknis.'
                ]
            ],
            [
                'main' => 'Catatan:',
                'sub' => [
                    'Show Entries: Menentukan jumlah data yang ditampilkan (10/25/50/All).',
                    'Search: Mencari data dengan cepat menggunakan kata kunci tertentu.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Menambah Data Kompetensi Teknis',
        'steps' => [
            'Klik tombol Tambah (➕) pada dashboard Manajemen Kompetensi Teknis.',
            'Akan muncul Page Tambah Data Kompetensi Teknis.',
            [
                'main' => 'Isi data sesuai dengan ketentuan berikut:',
                'sub' => [
                    'Jabatan: Pilih jabatan dari dropdown yang tersedia.',
                    'Nama Kompetensi: Input nama kompetensi teknis yang akan dimasukkan.',
                    'Bobot: Masukkan bobot penilaian dalam persentase (0–100%).',
                    'Deskripsi Kompetensi: Tuliskan deskripsi detail mengenai kompetensi teknis yang akan dinilai.'
                ]
            ],
            'Klik tombol Tambah (➕) jika ingin menambahkan data kompetensi teknis lainnya.',
            'Klik tombol Hapus (🗑️) untuk menghapus field input yang tidak diperlukan.',
            'Setelah selesai, klik tombol Simpan (💾) untuk menyimpan data.',
            'Setelah disimpan, data akan muncul otomatis pada tabel Data Technical Measurement di dashboard utama.'
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Tools pada Tabel Data Technical Measurement',
        'steps' => [
            [
                'main' => 'Setiap baris dalam tabel memiliki tombol Aksi (⋮) dengan fungsi berikut:',
                'sub' => [
                    'Tambah Indikator: Menambahkan indikator perilaku dan pengukuran pada kompetensi teknis tersebut.',
                    'Detail: Melihat informasi lengkap mengenai kompetensi teknis yang telah diinput.',
                    'Edit: Melakukan perubahan pada data kompetensi teknis.'
                ]
            ]
        ]
    ])

    {{-- Langkah 5 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 5,
        'title' => 'Menambah Data Indikator Technical Measurement',
        'steps' => [
            'Klik tombol Tambah Indikator (➕) pada kolom Data Technical Measurement yang sudah diinput.',
            'Akan muncul Page Tambah Data Indikator Technical Measurement.',
            [
                'main' => 'Isi data indikator sesuai dengan ketentuan berikut:',
                'sub' => [
                    'Kompetensi Teknis: Pilih kompetensi teknis dari dropdown yang tersedia.',
                    'Kode Indikator: Input kode unik untuk indikator perilaku.',
                    'Indikator Perilaku: Deskripsikan perilaku yang diharapkan sebagai bentuk penerapan kompetensi tersebut.',
                    'Pengukuran: Masukkan target atau parameter pengukuran yang sesuai dengan indikator perilaku.',
                    'Periode (Bulan): Isi periode waktu (dalam bulan) untuk pencapaian target pekerjaan tersebut.'
                ]
            ],
            'Klik tombol Tambah (➕) jika ingin menambahkan indikator tambahan.',
            'Klik tombol Simpan (💾) setelah seluruh data indikator selesai diinput.',
            'Setelah disimpan, data akan muncul pada tabel Data Indikator Technical Measurement di dashboard utama.'
        ]
    ])

    {{-- Langkah 6 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 6,
        'title' => 'Tools pada Tabel Data Indikator Technical Measurement',
        'steps' => [
            [
                'main' => 'Setiap baris indikator memiliki tombol Aksi (⋮) dengan fungsi berikut:',
                'sub' => [
                    'Edit: Mengubah informasi indikator perilaku yang telah diinput.',
                    'Delete: Menghapus indikator perilaku yang tidak diperlukan.'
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
            'title' => 'Tabel Data Technical Measurement',
            'imageSrc' => 'images/kb/technical-competency/data-technical-measurement.png',
            'imageAlt' => 'Tabel Data Technical Measurement',
            'description' => 'Menampilkan daftar kompetensi teknis utama berdasarkan jabatan dan bobot penilaian.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Tabel Data Indikator Technical Measurement',
            'imageSrc' => 'images/kb/technical-competency/data-indikator-technical-measurement.png',
            'imageAlt' => 'Tabel Data Indikator Technical Measurement',
            'description' => 'Menampilkan indikator perilaku dan parameter pengukuran untuk setiap kompetensi teknis.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Gunakan kode indikator dan kode kompetensi yang konsisten untuk memudahkan pelacakan dan pembaruan data.</li>
        <li>• Pastikan setiap kompetensi teknis memiliki bobot penilaian proporsional agar hasil evaluasi karyawan lebih objektif.</li>
        <li>• Lakukan review kompetensi teknis secara berkala untuk menyesuaikan dengan perkembangan teknologi dan kebutuhan bisnis.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Jika mengalami kendala dalam penginputan atau pengelolaan data pada dashboard ini, silakan hubungi Tim HR Development / Administrator Modul Penilaian 360 untuk bantuan lebih lanjut.
        </p>
    </div>
</div>
@endsection

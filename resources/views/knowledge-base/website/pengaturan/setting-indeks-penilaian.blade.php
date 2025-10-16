@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pengaturan Bobot Penilaian yang Terstandarisasi',
            'description' => 'Dashboard Setting Indeks Penilaian berfungsi sebagai pusat pengaturan utama untuk menetapkan standar, kriteria, dan bobot penilaian dalam evaluasi kinerja karyawan.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Fleksibilitas Penyesuaian Kriteria Penilaian',
            'description' => 'Melalui fitur ini, perusahaan dapat menyesuaikan komponen penilaian sesuai kebutuhan, baik untuk penilaian kompetensi, perilaku, maupun hasil kerja.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Integrasi Otomatis dengan Sistem Evaluasi Kinerja',
            'description' => 'Semua data bobot dan indeks penilaian yang disimpan akan terhubung secara otomatis dengan sistem Penilaian 360° dan Laporan Kinerja Karyawan, memastikan konsistensi dan akurasi hasil evaluasi.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Setting Indeks Penilaian',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik tombol pencarian dan ketik “Setting Indeks Penilaian”.',
            'Klik hasil pencarian yang muncul untuk masuk ke dalam Dashboard Setting Indeks Penilaian.',
            'Atau, buka melalui menu Pengaturan Backoffice, lalu pilih Setting Indeks Penilaian dari daftar modul yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard Setting Indeks Penilaian',
        'steps' => [
            'Dashboard akan menampilkan tabel utama Data Indeks Penilaian yang berisi daftar konfigurasi bobot penilaian yang sudah diatur sebelumnya.',
            [
                'main' => 'Fitur Pendukung Dashboard:',
                'sub' => [
                    'Tools Show Entries: Mengatur jumlah data yang ingin ditampilkan (10/25/50/All).',
                    'Kolom Search: Memudahkan pencarian data indeks berdasarkan kata kunci tertentu.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Menambah Data Indeks Penilaian',
        'steps' => [
            [
                'main' => 'Untuk menambahkan data baru:',
                'sub' => [
                    'Klik tombol Tambah (➕) pada dashboard Setting Indeks Penilaian.',
                    'Akan muncul page Data Indeks Penilaian.',
                    'Input seluruh data sesuai ketentuan yang diminta pada tabel, seperti nama indeks, deskripsi, dan bobot nilai.',
                    'Klik tombol Simpan (💾) untuk menyimpan data baru.',
                    'Setelah berhasil disimpan, sistem akan menampilkan notifikasi konfirmasi bahwa data Setting Indeks Penilaian telah berhasil ditambahkan.',
                    'Klik tombol OK (✔️) untuk melanjutkan dan kembali ke dashboard utama.',
                    'Data yang baru diinput akan otomatis muncul pada tabel Data Indeks Penilaian di dashboard.'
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
            'title' => 'Dashboard Setting Indeks Penilaian',
            'imageSrc' => 'images/kb/setting-indeks-penilaian/dashboard.png',
            'imageAlt' => 'Tampilan Dashboard Setting Indeks Penilaian',
            'description' => 'Menampilkan daftar konfigurasi bobot penilaian yang telah disimpan, lengkap dengan kolom nama indeks, deskripsi, dan persentase bobot.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Form Tambah Indeks Penilaian',
            'imageSrc' => 'images/kb/setting-indeks-penilaian/form-tambah-indeks.png',
            'imageAlt' => 'Form Tambah Indeks Penilaian',
            'description' => 'Formulir input untuk menambahkan kriteria baru beserta deskripsi dan bobot penilaian yang akan digunakan dalam sistem evaluasi kinerja.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Pastikan total bobot penilaian mencapai 100% agar hasil evaluasi kinerja tetap proporsional.</li>
        <li>• Lakukan pembaruan data indeks secara berkala apabila terdapat perubahan kebijakan perusahaan terkait sistem penilaian kinerja.</li>
        <li>• Gunakan penamaan indeks yang jelas dan konsisten untuk memudahkan pelacakan data pada laporan kinerja.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Apabila terdapat kendala dalam pengaturan indeks atau integrasi dengan sistem penilaian, silakan hubungi Administrator HR atau Tim Pengembangan Sistem HRIS untuk dukungan teknis lebih lanjut.
        </p>
    </div>
</div>
@endsection

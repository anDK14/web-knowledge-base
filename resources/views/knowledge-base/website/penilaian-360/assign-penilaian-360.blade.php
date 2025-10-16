@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Penilaian Kinerja Komprehensif',
            'description' => 'Dashboard ini digunakan untuk mengelola proses penilaian kinerja karyawan secara menyeluruh dengan metode 360° feedback. Dalam metode ini, penilaian dilakukan oleh atasan, rekan kerja, bawahan (jika ada), serta penilaian diri sendiri (self-assessment).'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Transparansi dan Objektivitas Penilaian',
            'description' => 'Dengan banyaknya sudut pandang penilai, perusahaan dapat memperoleh gambaran yang lebih akurat mengenai kinerja, perilaku, dan kompetensi karyawan.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Integrasi dengan Sistem Kompetensi',
            'description' => 'Dashboard ini terhubung langsung dengan modul Core Competency, Role Competency, dan Technical Competency, sehingga seluruh hasil penilaian menjadi satu kesatuan dalam sistem evaluasi karyawan.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Assign Penilaian 360°',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Ketik pada kolom pencarian: “Assign Penilaian 360°”.',
            'Klik hasil pencarian untuk masuk ke Dashboard Assign Penilaian 360°.',
            'Atau, buka melalui Modul Penilaian 360, lalu pilih Assign Penilaian 360° pada daftar menu.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard',
        'steps' => [
            [
                'main' => 'Pada dashboard Assign Penilaian 360°, terdapat 3 jenis tabel utama yang menampilkan data penilaian sesuai kategori:',
                'sub' => [
                    'Data Penilaian Kompetensi Umum – Penilaian berdasarkan Core Value perusahaan.',
                    'Data Penilaian Role Competence – Penilaian oleh atasan terhadap bawahan, berdasarkan Job Description dan tanggung jawab masing-masing.',
                    'Data Penilaian Technical Measurement – Penilaian yang dilakukan oleh karyawan terhadap dirinya sendiri (self-assessment) berdasarkan keterampilan teknis sesuai jabatannya.'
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
        'title' => 'Membuat Custom Penilaian 360°',
        'steps' => [
            'Klik tombol Tambah (➕) pada page Data Penilaian 360°.',
            'Akan muncul Page Tambah Penilaian 360°.',
            [
                'main' => 'Lengkapi data penilaian sesuai ketentuan berikut:',
                'sub' => [
                    'Tipe Penilaian: Pilih salah satu atau seluruh tipe penilaian (Kompetensi Umum, Role Competence, Technical Measurement).',
                    'Karyawan Penilai: Pilih nama karyawan yang akan memberikan penilaian.',
                    'Karyawan Dinilai: Pilih nama karyawan yang akan dinilai.',
                    'Periode Penilaian: Masukkan bulan dan tahun periode penilaian berlangsung.',
                    'Tanggal Mulai: Input tanggal dimulainya periode penilaian.',
                    'Tanggal Selesai: Input tanggal batas akhir penilaian.'
                ]
            ],
            'Setelah seluruh data terisi, klik tombol Simpan (💾) untuk menyimpan konfigurasi custom penilaian 360°.',
            'Data custom penilaian akan langsung muncul pada tabel sesuai kategori penilaian yang dipilih.'
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Menambahkan Informasi Penilaian',
        'steps' => [
            'Klik tombol Tambah Penilaian (➕) pada page Data Penilaian 360°.',
            'Akan muncul Page Tambah Object Penilaian.',
            [
                'main' => 'Lengkapi data sesuai dengan ketentuan berikut:',
                'sub' => [
                    'Tipe Penilaian: Pilih salah satu atau seluruh tipe penilaian.',
                    'Periode Penilaian: Masukkan bulan dan tahun pelaksanaan penilaian.',
                    'Tanggal Mulai: Isi dengan tanggal dimulainya penilaian.',
                    'Tanggal Selesai: Isi dengan tanggal batas akhir penilaian.'
                ]
            ],
            'Klik tombol Batal (✖️) untuk keluar tanpa menyimpan perubahan.',
            'Klik tombol Simpan (💾) untuk menyimpan dan menampilkan data penilaian.',
            'Setelah disimpan, data penilaian akan otomatis muncul kembali pada dashboard Data Penilaian 360°, dan akan ditampilkan sesuai dengan tipe penilaian yang dipilih.'
        ]
    ])

</div>
@endsection

@section('contoh-tampilan')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Dashboard Penilaian Kompetensi Umum',
            'imageSrc' => 'images/kb/assign-360/general-competence.png',
            'imageAlt' => 'Dashboard Penilaian Kompetensi Umum',
            'description' => 'Menampilkan daftar penilaian berdasarkan Core Value perusahaan.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Dashboard Role Competence',
            'imageSrc' => 'images/kb/assign-360/role-competence.png',
            'imageAlt' => 'Dashboard Role Competence',
            'description' => 'Menampilkan penilaian berdasarkan tanggung jawab jabatan dan hubungan kerja.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Dashboard Technical Measurement',
            'imageSrc' => 'images/kb/assign-360/technical-measurement.png',
            'imageAlt' => 'Dashboard Technical Measurement',
            'description' => 'Menampilkan hasil penilaian diri sendiri (self-assessment) terhadap kompetensi teknis.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Lakukan penetapan periode penilaian secara konsisten agar seluruh proses evaluasi dapat berjalan terjadwal.</li>
        <li>• Pastikan setiap karyawan memiliki penilai lintas level (atasan, rekan, dan diri sendiri) untuk hasil yang lebih objektif.</li>
        <li>• Gunakan fitur Custom Penilaian untuk menyesuaikan form penilaian dengan kebutuhan divisi tertentu atau proyek khusus.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Apabila terdapat kendala dalam proses penetapan penilaian 360°, silakan hubungi Tim HR Development atau Administrator Modul Penilaian 360° untuk mendapatkan dukungan teknis dan panduan lebih lanjut.
        </p>
    </div>
</div>
@endsection
<!-- - resources\views\knowledge-base\website\penilaian-360\penilaian-360 -->
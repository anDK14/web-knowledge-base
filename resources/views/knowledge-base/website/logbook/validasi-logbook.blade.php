@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Validasi Aktivitas Karyawan',
            'description' => 'Dashboard ini digunakan oleh atasan langsung untuk memeriksa, menilai, dan menyetujui (atau menolak) catatan aktivitas kerja harian yang diajukan oleh karyawan.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Pemantauan Status Logbook',
            'description' => 'Menampilkan daftar logbook yang belum divalidasi, sudah divalidasi, atau ditolak, guna memastikan seluruh laporan aktivitas karyawan telah diperiksa secara menyeluruh.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Pencatatan Catatan Perbaikan',
            'description' => 'Memungkinkan atasan memberikan catatan atau alasan penolakan jika data logbook belum sesuai ketentuan.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Validasi Logbook',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik kolom pencarian, lalu ketik: “Validasi Logbook”.',
            'Pilih hasil pencarian untuk membuka Dashboard Validasi Data Logbook.',
            'Alternatif lainnya, buka Modul Logbook, lalu pilih Validasi Logbook dari daftar menu yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard Validasi Logbook',
        'steps' => [
            [
                'main' => 'Pada dashboard ini terdapat beberapa elemen utama:',
                'sub' => [
                    'Show Entries: Menentukan jumlah data yang ditampilkan (10/25/50/All).',
                    'Search: Memudahkan pencarian data logbook berdasarkan kata kunci tertentu.',
                    'Tools Belum Tervalidasi: Menampilkan daftar logbook yang masih menunggu proses validasi.',
                    'Tools Tervalidasi: Menampilkan daftar logbook yang sudah disetujui.',
                    'Tools Ditolak: Menampilkan logbook yang dikembalikan untuk revisi.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3A --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Proses Validasi Logbook — Bagian A: Logbook Belum Tervalidasi',
        'steps' => [
            'Pada tabel Belum Tervalidasi, terdapat beberapa tombol tindakan (Aksi):',
            [
                'main' => 'Validasi (✅):',
                'sub' => [
                    'Klik tombol ini jika logbook sudah sesuai ketentuan dan bobot capaian telah diisi lengkap.',
                    'Setelah divalidasi, logbook akan otomatis berpindah ke tabel Tervalidasi, dan statusnya berubah menjadi Tervalidasi.'
                ]
            ],
            [
                'main' => 'Tolak (❌):',
                'sub' => [
                    'Klik tombol ini jika logbook belum sesuai dengan ketentuan yang berlaku.',
                    'Akan muncul Form Logbook Ditolak dengan kolom berikut:',
                    'Catatan Perbaikan: Isi alasan penolakan dan saran perbaikan bagi karyawan.',
                    'Klik Submit (📩) untuk menyimpan dan mengirim catatan perbaikan.',
                    'Logbook akan berpindah ke tabel Ditolak, dengan status Menunggu Revisi dari Karyawan.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3B --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Proses Validasi Logbook — Bagian B: Logbook Tervalidasi',
        'steps' => [
            'Pada tabel Tervalidasi, tersedia tombol Aksi (⋮) dengan dua opsi utama:',
            [
                'main' => 'Ubah Status (🔄):',
                'sub' => [
                    'Klik jika logbook perlu dilakukan perbaikan atau pengeditan ulang.',
                    'Logbook akan berpindah kembali ke tabel Belum Tervalidasi, agar dapat diperbarui sesuai ketentuan.'
                ]
            ],
            [
                'main' => 'Tolak (❌):',
                'sub' => [
                    'Klik jika logbook ternyata tidak sesuai ketentuan meskipun sebelumnya telah divalidasi.',
                    'Akan muncul Form Logbook Ditolak, isi kolom Catatan Perbaikan, lalu klik Submit (📩) untuk menyimpan.',
                    'Logbook akan berpindah ke tabel Ditolak, dan statusnya berubah menjadi Menunggu Revisi dari Karyawan.'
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
            'title' => 'Dashboard Validasi Logbook',
            'imageSrc' => 'images/kb/logbook/dashboard-validasi-logbook.png',
            'imageAlt' => 'Dashboard Validasi Logbook',
            'description' => 'Menampilkan daftar logbook yang belum divalidasi, sudah disetujui, atau ditolak oleh atasan langsung.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Form Logbook Ditolak',
            'imageSrc' => 'images/kb/logbook/form-logbook-ditolak.png',
            'imageAlt' => 'Form Logbook Ditolak',
            'description' => 'Digunakan untuk menuliskan alasan dan catatan perbaikan ketika logbook tidak sesuai dengan ketentuan yang berlaku.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Pastikan seluruh logbook diperiksa berdasarkan bukti capaian dan deskripsi aktivitas sebelum validasi.</li>
        <li>• Gunakan kolom <strong>Catatan Perbaikan</strong> secara jelas agar karyawan memahami revisi yang perlu dilakukan.</li>
        <li>• Lakukan proses validasi secara rutin sesuai periode pelaporan yang telah ditentukan.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Jika terdapat kendala dalam proses validasi atau perubahan status logbook, silakan hubungi Tim HR Performance / Administrator Modul Logbook untuk bantuan teknis lebih lanjut.
        </p>
    </div>
</div>
@endsection

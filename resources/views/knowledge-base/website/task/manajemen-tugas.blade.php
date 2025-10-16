@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pembuatan & Distribusi Tugas',
            'description' => 'Memungkinkan Anda untuk membuat dan mendistribusikan tugas secara langsung kepada karyawan sesuai dengan kebutuhan operasional.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Pemantauan Progres Pekerjaan',
            'description' => 'Dashboard ini berfungsi untuk memantau status penyelesaian tugas setiap karyawan secara real-time.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Filter & Ekspor Data Tugas',
            'description' => 'Dilengkapi fitur filterisasi dan ekspor data untuk mendukung analisis kinerja dan pelaporan tugas dengan lebih efisien.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Manajemen Tugas',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik kolom pencarian, lalu ketik: “Manajemen Tugas”.',
            'Pilih hasil pencarian untuk membuka Dashboard List Tugas.',
            'Alternatif lainnya, buka Modul Task, lalu pilih Manajemen Tugas dari daftar menu yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard Manajemen Tugas',
        'steps' => [
            'Dashboard ini menampilkan seluruh daftar tugas yang telah dibuat dan didistribusikan kepada karyawan.',
            [
                'main' => 'Fitur yang tersedia pada dashboard:',
                'sub' => [
                    'Show Entries: Mengatur jumlah data yang ditampilkan (10/25/50/All).',
                    'Search: Mencari data tugas berdasarkan kata kunci tertentu.',
                    'Filter Cabang: Klik dropdown Cabang, lalu pilih cabang yang ingin difilter. Klik tombol Filter untuk menampilkan data hasil filterisasi.',
                    'Export: Klik tombol Export untuk mengunduh data hasil filterisasi atau seluruh data tugas. Fitur ini berguna untuk kebutuhan dokumentasi maupun analisis di luar sistem.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Menambahkan Data Tugas Baru',
        'steps' => [
            'Klik tombol Tambah (+) pada dashboard List Tugas.',
            'Akan muncul Form Tambah Tugas.',
            [
                'main' => 'Isi data tugas sesuai dengan ketentuan berikut:',
                'sub' => [
                    'Subjek: Masukkan judul atau nama tugas yang akan dibuat.',
                    'Deskripsi: Isi penjelasan lengkap mengenai detail tugas.',
                    'Prioritas: Klik dropdown untuk memilih tingkat prioritas tugas (Rendah / Sedang / Tinggi).',
                    'Tanggal Dimulai: Input tanggal mulai tugas sesuai format HH/BB/TTTT.',
                    'Tanggal Selesai: Input tanggal berakhirnya tugas sesuai format HH/BB/TTTT.',
                    'Gambar Pendukung: Klik Upload Gambar untuk menambahkan file pendukung seperti dokumen atau gambar.'
                ]
            ],
            'Klik tombol Simpan (💾) untuk menyimpan data tugas.',
            'Setelah tersimpan, tampilan akan kembali ke dashboard utama, dan data tugas akan langsung muncul pada tabel List Tugas.'
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Pengelolaan Data Tugas',
        'steps' => [
            [
                'main' => 'Pada tabel Data Tugas, terdapat tombol Aksi (⋮) di sisi kanan setiap baris data dengan fungsi sebagai berikut:',
                'sub' => [
                    'Detail (👁️): Melihat detail lengkap dari tugas yang telah dibuat, termasuk deskripsi, prioritas, dan tanggal pelaksanaan.',
                    'Update Status (🔄): Mengubah status tugas sesuai dengan progres penyelesaian.'
                ]
            ]
        ]
    ])

    {{-- Langkah 5 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 5,
        'title' => 'Update Status Tugas',
        'steps' => [
            'Klik tombol Update Status (🔄) pada tabel Data Tugas.',
            'Akan muncul Form Update Status Tugas.',
            [
                'main' => 'Isi informasi berikut:',
                'sub' => [
                    'Status Tugas: Pilih status terbaru dari tugas yang sedang dikerjakan.',
                    'Catatan: Tambahkan keterangan atau progres terkini terkait tugas tersebut.'
                ]
            ],
            'Klik tombol Simpan (💾) untuk menyimpan perubahan status.'
        ]
    ])

</div>
@endsection

@section('contoh-tampilan')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Dashboard Manajemen Tugas',
            'imageSrc' => 'images/kb/task/dashboard-manajemen-tugas.png',
            'imageAlt' => 'Dashboard Manajemen Tugas',
            'description' => 'Menampilkan daftar seluruh tugas yang telah dibuat beserta status progresnya.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Form Tambah Tugas',
            'imageSrc' => 'images/kb/task/form-tambah-tugas.png',
            'imageAlt' => 'Form Tambah Tugas',
            'description' => 'Digunakan untuk membuat tugas baru dengan pengaturan prioritas, deskripsi, tanggal pelaksanaan, dan lampiran pendukung.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <h4 class="font-semibold text-yellow-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-yellow-700 space-y-1 text-sm">
        <li>• Gunakan fitur prioritas tugas untuk membantu menentukan tingkat urgensi pekerjaan.</li>
        <li>• Lakukan pembaruan status secara berkala agar progres dapat dimonitor secara real-time.</li>
        <li>• Manfaatkan fitur Export Data untuk membuat laporan kinerja harian atau mingguan.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-yellow-200">
        <h4 class="font-semibold text-yellow-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-yellow-700 text-sm">
            Jika Anda mengalami kendala dalam pembuatan atau pemantauan tugas, silakan hubungi Administrator Modul Task atau Tim HR/Manajemen Proyek terkait untuk bantuan lebih lanjut.
        </p>
    </div>
</div>
@endsection

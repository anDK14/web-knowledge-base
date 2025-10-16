@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">

            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Perencanaan SDM yang Efektif',
                'description' => 'Dashboard ini berfungsi untuk membantu perusahaan dalam merencanakan dan mengelola kebutuhan sumber daya manusia (SDM) secara terstruktur, berdasarkan data dan analisis yang komprehensif.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Pemantauan Kebutuhan & Prioritas',
                'description' => 'Memungkinkan perusahaan menentukan jumlah tenaga kerja yang dibutuhkan, keahlian yang diperlukan, dan waktu penempatan yang ideal.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Integrasi dengan Proses Rekrutmen',
                'description' => 'Setiap perencanaan manpower dapat diperbarui statusnya sesuai perkembangan proses rekrutmen yang sedang berjalan.'
            ])

        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">

        {{-- Langkah 1 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Manpower Planning',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen Manpower Planning”.',
                'Pilih hasil pencarian yang ditemukan untuk membuka Dashboard Manajemen Manpower Planning.',
                'Alternatif lainnya, buka Modul Manpower, lalu klik Manajemen Manpower Planning dari daftar menu yang tersedia.'
            ]
        ])

        {{-- Langkah 2 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Manajemen Manpower Planning',
            'steps' => [
                'Dashboard ini menampilkan daftar seluruh rencana kebutuhan tenaga kerja perusahaan.',
                [
                    'main' => 'Fitur utama pada tampilan dashboard:',
                    'sub' => [
                        'Show Entries: Menentukan jumlah data yang ingin ditampilkan (10/25/50/All).',
                        'Search: Memudahkan pencarian data berdasarkan cabang, jabatan, atau kata kunci tertentu.'
                    ]
                ]
            ]
        ])

        {{-- Langkah 3 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambah Informasi Manpower Planning',
            'steps' => [
                'Klik tombol Tambah (+) pada halaman List Manpower Planning.',
                'Akan muncul halaman Tambah Manpower Planning.',
                [
                    'main' => 'Isi seluruh data sesuai dengan informasi yang diminta:',
                    'sub' => [
                        'Prioritas Kebutuhan: Pilih tingkat prioritas dari dropdown.',
                        'Divisi: Pilih divisi yang membutuhkan manpower.',
                        'Sub Divisi: Pilih subdivisi sesuai kebutuhan.',
                        'Jabatan: Pilih jabatan yang akan dibuka.',
                        'Tipe Hiring: Pilih tipe perekrutan (contoh: kontrak, tetap, outsourcing).',
                        'Tujuan Hiring: Masukkan alasan atau kebutuhan posisi tersebut.',
                        'Jumlah: Input jumlah manpower yang dibutuhkan.',
                        'Total Bulan: Masukkan durasi kontrak (jika berlaku).',
                        'Periode Kerja: Input periode kerja dengan format HH/BB/TTTT.',
                        'Description: Tambahkan deskripsi umum mengenai kebutuhan jabatan.',
                        'Job Description: Isi uraian tugas dan tanggung jawab jabatan.'
                    ]
                ],
                'Klik tombol Simpan (💾) untuk menyimpan data Manpower Planning.',
                'Data yang tersimpan akan otomatis muncul pada tabel List Manpower Planning di dashboard utama.'
            ]
        ])

        {{-- Langkah 4 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Mengelola Data Manpower Planning',
            'steps' => [
                [
                    'main' => 'Pada tabel Data Manpower Planning, tersedia beberapa tombol aksi untuk memudahkan pengelolaan data:',
                    'sub' => [
                        'Edit (✏️): Mengubah atau memperbarui informasi perencanaan yang sudah dibuat.',
                        'Delete (🗑️): Menghapus data manpower planning yang tidak lagi relevan.',
                        'Update Status (🔄): Melakukan pembaruan status proses rekrutmen berdasarkan perkembangan aktual.'
                    ]
                ]
            ]
        ])

        {{-- Langkah 5 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 5,
            'title' => 'Update Status Hire',
            'steps' => [
                'Klik tombol Update Status (🔄) pada baris manpower planning yang ingin diperbarui.',
                'Akan muncul halaman Update Status Hire.',
                [
                    'main' => 'Isi data sesuai perkembangan proses rekrutmen:',
                    'sub' => [
                        'Pilih status hiring yang sedang berlangsung (misalnya: In Progress, On Hold, Completed).',
                        'Tambahkan catatan atau keterangan tambahan terkait proses tersebut.'
                    ]
                ],
                'Klik tombol Simpan (💾) untuk menyimpan pembaruan status.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Manajemen Manpower Planning',
                'imageSrc' => 'images/kb/manpower/dashboard-manpower-planning.png',
                'imageAlt' => 'Dashboard Manpower Planning',
                'description' => 'Menampilkan daftar rencana kebutuhan tenaga kerja perusahaan lengkap dengan detail jabatan dan status rekrutmen.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Manpower Planning',
                'imageSrc' => 'images/kb/manpower/tambah-manpower-planning.png',
                'imageAlt' => 'Form Tambah Manpower Planning',
                'description' => 'Digunakan untuk menambahkan data perencanaan SDM baru beserta rincian posisi dan durasi kerja.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan kolom Search untuk mempercepat pencarian berdasarkan divisi atau jabatan.</li>
            <li>• Selalu update status hire agar data manpower planning tetap akurat dan sesuai kondisi terkini.</li>
            <li>• Pastikan setiap rencana kebutuhan manpower telah melalui analisis beban kerja (workload analysis) sebelum disetujui.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika mengalami kendala dalam penggunaan dashboard atau proses update status hire, silakan hubungi Tim HR Administrator atau PIC Modul Manpower untuk bantuan lebih lanjut.
            </p>
        </div>
    </div>
@endsection

@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pengelolaan Program Pelatihan Terpusat',
            'description' => 'Dashboard ini berfungsi untuk mengelola seluruh aktivitas pelatihan dan pengembangan karyawan, mulai dari perencanaan, pelaksanaan, hingga evaluasi hasil pelatihan.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Monitoring dan Evaluasi Pelatihan',
            'description' => 'Memudahkan HR dan pimpinan untuk memantau program pelatihan berdasarkan divisi, tipe pelatihan, dan peserta yang terlibat.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Integrasi Data Peserta dan Anggaran',
            'description' => 'Semua data peserta, estimasi biaya, serta status pelatihan terhubung langsung dalam satu sistem yang terpusat.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Manajemen Pelatihan',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik kolom pencarian, lalu ketik: “Manajemen Pelatihan”.',
            'Pilih hasil pencarian yang ditemukan untuk membuka Dashboard Manajemen Pelatihan.',
            'Alternatif lainnya, buka Modul Manpower, lalu klik Manajemen Pelatihan dari daftar menu yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard Manajemen Pelatihan',
        'steps' => [
            'Dashboard ini menampilkan daftar seluruh program pelatihan yang sedang direncanakan atau diajukan oleh karyawan.',
            [
                'main' => 'Fitur utama pada tampilan dashboard:',
                'sub' => [
                    'Show Entries: Menentukan jumlah data yang ingin ditampilkan (10/25/50/All).',
                    'Search: Memudahkan pencarian data berdasarkan cabang atau kata kunci tertentu.',
                    'Filter Divisi: Memungkinkan pengguna menampilkan data berdasarkan divisi tertentu.',
                    'Klik dropdown Divisi, pilih nama divisi yang diinginkan.',
                    'Klik tombol Filter untuk menampilkan hasil pencarian.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Menambahkan Pengajuan Pelatihan Karyawan',
        'steps' => [
            'Klik tombol Tambah (+) pada dashboard List Pelatihan.',
            'Akan muncul halaman Tambah Pelatihan.',
            [
                'main' => 'Isi data pelatihan sesuai dengan ketentuan berikut:',
                'sub' => [
                    'Judul Pelatihan: Masukkan nama atau topik pelatihan.',
                    'Tipe Pelatihan: Pilih jenis pelatihan (Soft Skill / Technical Skill).',
                    'Tanggal Pelatihan: Input rencana tanggal pelaksanaan dengan format HH/BB/TTTT.',
                    'Divisi: Pilih divisi yang akan mengikuti pelatihan.',
                    'Peserta yang Diajukan: Pilih nama karyawan yang akan menjadi peserta.',
                    'Gambar/Poster Pelatihan: Klik Browse untuk mengunggah file pendukung pelatihan.',
                    'Jenis Pelatihan: Pilih jenis pelaksanaan (Offline / Online).',
                    'Link Pelatihan: Masukkan tautan pelatihan (jika online).',
                    'Estimasi Harga: Input estimasi biaya pelatihan.',
                    'Tujuan Pemberian Pelatihan: Tuliskan alasan atau tujuan dari pelatihan tersebut.'
                ]
            ],
            'Klik tombol Simpan (💾) untuk menyimpan pengajuan pelatihan.',
            'Data pelatihan yang baru saja disimpan akan otomatis muncul pada tabel List Pelatihan di dashboard utama.'
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Mengelola Data Pelatihan',
        'steps' => [
            [
                'main' => 'Pada tabel Data Pelatihan, tersedia beberapa tombol aksi untuk memudahkan pengelolaan data:',
                'sub' => [
                    'Detail (👁️): Melihat informasi lengkap mengenai pengajuan pelatihan, termasuk detail peserta dan status pengajuan.',
                    'Edit (✏️): Mengubah data pelatihan yang sudah diajukan.',
                    'Delete (🗑️): Menghapus data pelatihan yang dipilih.',
                    'Update Status (🔄): Mengubah status pengajuan pelatihan sesuai dengan tahapan proses (misalnya: Menunggu Persetujuan, Disetujui, Ditolak, Selesai).'
                ]
            ]
        ]
    ])

    {{-- Langkah 5 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 5,
        'title' => 'Menambahkan Pengajuan Pelatihan (Bulk Upload)',
        'steps' => [
            'Klik tombol Tambah Bulk (⇪) pada dashboard List Pelatihan.',
            'Akan muncul pop-up Tambah Pelatihan Bulk.',
            [
                'main' => 'Lakukan langkah berikut:',
                'sub' => [
                    'Klik Download Template untuk mengunduh format pengisian data pelatihan.',
                    'Isi seluruh data pelatihan ke dalam template sesuai contoh format yang tersedia.',
                    'Klik Upload File Pelatihan Bulk, lalu unggah kembali file template yang telah diisi.',
                    'Sistem akan membaca file dan menambahkan seluruh data pelatihan ke dalam database secara otomatis.',
                    'Klik tombol Upload (📤) untuk mengunggah data pelatihan secara bulk.',
                    'Akan muncul pop-up konfirmasi, klik tombol Lanjutkan (✔️) untuk melanjutkan proses.',
                    'Setelah selesai, tampilan akan kembali ke dashboard Manajemen Pelatihan, dan data pelatihan akan diproses oleh sistem.',
                    'Cek email notifikasi secara berkala untuk mendapatkan informasi status import data pelatihan.'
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
            'title' => 'Dashboard Manajemen Pelatihan',
            'imageSrc' => 'images/kb/manpower/dashboard-manajemen-pelatihan.png',
            'imageAlt' => 'Dashboard Manajemen Pelatihan',
            'description' => 'Menampilkan daftar seluruh program pelatihan karyawan beserta status, tipe, dan divisi terkait.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Form Tambah Pelatihan',
            'imageSrc' => 'images/kb/manpower/form-tambah-pelatihan.png',
            'imageAlt' => 'Form Tambah Pelatihan',
            'description' => 'Digunakan untuk menambahkan pengajuan pelatihan baru lengkap dengan detail peserta, biaya, dan jadwal.'
        ])
    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Gunakan filter divisi untuk memantau pelatihan per unit kerja.</li>
        <li>• Selalu update status pelatihan agar laporan HR tetap akurat.</li>
        <li>• Pastikan format file template bulk sudah sesuai sebelum melakukan upload.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Jika mengalami kendala dalam proses pengajuan atau update status pelatihan, silakan hubungi Tim HRD / Learning & Development (L&D) atau PIC Modul Manpower untuk bantuan lebih lanjut.
        </p>
    </div>
</div>
@endsection

@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">

            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Pusat Data Template Surat Perusahaan',
                'description' => 'Dashboard ini berfungsi sebagai tempat penyimpanan dan pengelolaan seluruh jenis surat yang digunakan dalam aktivitas operasional perusahaan, baik surat resmi maupun surat pribadi yang terkait dengan karyawan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Kemudahan Akses dan Pengelolaan Dokumen',
                'description' => 'Memungkinkan pengguna untuk menambah, mengedit, menghapus, mengunduh, serta mengaktifkan atau menonaktifkan template surat sesuai kebutuhan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Standarisasi Format Dokumen HR',
                'description' => 'Menjamin keseragaman format surat yang digunakan di seluruh departemen perusahaan.'
            ])

        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">

        {{-- Langkah 1 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Master Surat',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen Master Surat”.',
                'Pilih hasil pencarian yang ditemukan untuk membuka Dashboard List Master Surat.',
                'Alternatif lainnya, buka Modul Surat, lalu klik Manajemen Master Surat dari daftar menu yang tersedia.'
            ]
        ])

        {{-- Langkah 2 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Manajemen Master Surat',
            'steps' => [
                'Dashboard ini menampilkan daftar seluruh template surat yang telah didaftarkan ke dalam sistem.',
                [
                    'main' => 'Fitur utama pada tampilan dashboard:',
                    'sub' => [
                        'Show Entries: Menentukan jumlah data yang ingin ditampilkan (10/25/50/All).',
                        'Search: Memudahkan pencarian berdasarkan nama surat atau kata kunci tertentu.'
                    ]
                ]
            ]
        ])

        {{-- Langkah 3 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambah Data Master Surat Baru',
            'steps' => [
                'Klik tombol Tambah (+) pada halaman List Master Surat.',
                'Akan muncul Form Tambah Master Surat.',
                [
                    'main' => 'Isi data sesuai dengan ketentuan berikut:',
                    'sub' => [
                        'Nama Surat: Masukkan nama surat sesuai dengan jenis dan fungsinya (contoh: Surat Peringatan, Surat Keterangan Kerja, Surat Cuti).',
                        'Upload File Template: Klik Choose File untuk mengunggah file template surat yang sudah disiapkan (format .docx atau .pdf disarankan).'
                    ]
                ],
                'Klik tombol Simpan (Save) untuk menyimpan data surat baru.',
                'Setelah disimpan, sistem akan kembali ke halaman utama Dashboard Master Surat, dan surat baru akan otomatis muncul dalam tabel Data Master Surat.'
            ]
        ])

        {{-- Langkah 4 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Mengunduh Template Surat',
            'steps' => [
                [
                    'main' => 'Untuk mengunduh template surat yang sudah tersedia:',
                    'sub' => [
                        'Pada kolom Jenis Surat, klik tombol Download (⬇️) pada surat yang ingin diunduh.',
                        'Tunggu hingga proses pengunduhan selesai.',
                        'File surat akan tersimpan ke perangkat pengguna.'
                    ]
                ]
            ]
        ])

        {{-- Langkah 5 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 5,
            'title' => 'Mengelola Data Master Surat',
            'steps' => [
                [
                    'main' => 'Pada tabel Data Master Surat, klik tombol Aksi (⋮) di sisi kanan untuk menampilkan beberapa opsi berikut:',
                    'sub' => [
                        'Edit: Mengubah nama atau mengganti file template surat yang sudah terdaftar.',
                        'Delete: Menghapus surat yang sudah tidak diperlukan.',
                        'Active / Deactive: Mengaktifkan atau menonaktifkan surat tertentu tanpa harus menghapusnya dari sistem.'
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
                'title' => 'Dashboard Master Surat',
                'imageSrc' => 'images/kb/surat/dashboard-master-surat.png',
                'imageAlt' => 'Dashboard Master Surat',
                'description' => 'Menampilkan seluruh daftar template surat beserta status aktif, nama dokumen, dan opsi pengunduhan.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Master Surat',
                'imageSrc' => 'images/kb/surat/form-tambah-master-surat.png',
                'imageAlt' => 'Form Tambah Master Surat',
                'description' => 'Digunakan untuk menambahkan template surat baru lengkap dengan nama surat dan file template (.docx/.pdf).'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Menu Aksi Master Surat',
                'imageSrc' => 'images/kb/surat/aksi-master-surat.png',
                'imageAlt' => 'Menu Aksi Master Surat',
                'description' => 'Menampilkan opsi pengelolaan surat seperti Edit, Delete, dan Active/Deactive.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Pastikan nama file template sesuai dengan fungsi surat agar mudah ditemukan oleh pengguna lain.</li>
            <li>• Gunakan format file standar perusahaan (.docx untuk surat yang dapat disunting, .pdf untuk surat final).</li>
            <li>• Aktifkan hanya surat yang masih relevan agar tampilan dashboard tetap efisien dan rapi.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika mengalami kendala dalam penggunaan Manajemen Master Surat, silakan hubungi Tim HR Administrator atau PIC Modul Surat untuk mendapatkan bantuan lebih lanjut.
            </p>
        </div>
    </div>
@endsection

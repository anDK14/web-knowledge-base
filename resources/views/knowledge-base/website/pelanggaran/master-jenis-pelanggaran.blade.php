@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pusat Data Jenis Pelanggaran',
            'description' => 'Dashboard ini berfungsi untuk mencatat, mengelompokkan, dan mengelola seluruh jenis pelanggaran yang berlaku di perusahaan.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Kemudahan Pengelolaan Data',
            'description' => 'Pengguna dapat menambahkan, mengedit, menghapus, atau menonaktifkan data pelanggaran dengan mudah melalui tampilan dashboard yang interaktif.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Transparansi Aturan Kedisiplinan',
            'description' => 'Sistem ini memastikan bahwa semua pelanggaran tercatat dengan jelas dan dapat ditelusuri secara terstruktur untuk mendukung penegakan disiplin yang adil dan konsisten.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Master Jenis Pelanggaran',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik kolom pencarian, lalu ketik: “Master Jenis Pelanggaran”.',
            'Pilih hasil pencarian untuk membuka Dashboard Master Jenis Pelanggaran.',
            'Alternatif lainnya, buka Modul Pelanggaran, lalu pilih Master Jenis Pelanggaran dari daftar menu yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard Master Jenis Pelanggaran',
        'steps' => [
            'Dashboard ini menampilkan daftar seluruh jenis pelanggaran yang telah terdaftar di sistem.',
            [
                'main' => 'Fitur pada tampilan dashboard meliputi:',
                'sub' => [
                    'Show Entries: Menentukan jumlah data yang ditampilkan (10/25/50/All).',
                    'Search: Mencari data pelanggaran berdasarkan kata kunci tertentu.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Menambahkan Jenis Pelanggaran Baru',
        'steps' => [
            'Klik tombol Tambah (+) pada dashboard Master Jenis Pelanggaran.',
            'Akan muncul Form Tambah Jenis Pelanggaran.',
            [
                'main' => 'Isi kolom berikut:',
                'sub' => [
                    'Nama Jenis Pelanggaran: Masukkan nama kategori pelanggaran sesuai ketentuan perusahaan.'
                ]
            ],
            'Klik tombol Simpan (💾) untuk menyimpan data.',
            'Data yang telah disimpan akan otomatis muncul pada tabel Data Jenis Pelanggaran.'
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Melihat & Mengelola Detail Jenis Pelanggaran',
        'steps' => [
            [
                'main' => 'Pada tabel Data Jenis Pelanggaran, terdapat tombol Aksi (⋮) di setiap baris data yang menyediakan beberapa pilihan pengelolaan, yaitu:',
                'sub' => [
                    'Detail (👁️): Melihat informasi lengkap jenis pelanggaran beserta daftar pelanggaran di dalamnya.',
                    'Edit (✏️): Mengubah informasi jenis pelanggaran.',
                    'Delete (🗑️): Menghapus jenis pelanggaran yang dipilih.'
                ]
            ]
        ]
    ])

    {{-- Langkah 5 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 5,
        'title' => 'Menambahkan Detail Jenis Pelanggaran',
        'steps' => [
            'Klik tombol Detail (👁️) pada jenis pelanggaran yang ingin diperbarui.',
            [
                'main' => 'Akan muncul tampilan Detail Jenis Pelanggaran, yang berisi dua bagian tabel:',
                'sub' => [
                    'Tabel Jenis Pelanggaran',
                    'Tabel Data Detail Jenis Pelanggaran'
                ]
            ],
            'Klik tombol Tambah (+) pada tabel Data Detail Jenis Pelanggaran.',
            [
                'main' => 'Isi form yang muncul dengan data berikut:',
                'sub' => [
                    'Nama Pelanggaran: Deskripsi singkat pelanggaran.',
                    'Skor Pelanggaran: Nilai poin pelanggaran sesuai ketentuan.',
                    'Deskripsi: Penjelasan detail terkait pelanggaran.'
                ]
            ],
            'Klik tombol Simpan (💾) untuk menyimpan data detail pelanggaran.',
            'Setelah disimpan, data akan otomatis muncul pada tabel Data Detail Jenis Pelanggaran.'
        ]
    ])

    {{-- Langkah 6 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 6,
        'title' => 'Pengelolaan Data Detail Jenis Pelanggaran',
        'steps' => [
            [
                'main' => 'Pada tabel Data Detail Jenis Pelanggaran, terdapat tombol Aksi (⋮) dengan beberapa fungsi berikut:',
                'sub' => [
                    'Detail (👁️): Melihat informasi lengkap dari pelanggaran yang sudah dibuat.',
                    'Edit (✏️): Mengubah detail pelanggaran yang sudah tercatat.',
                    'Hapus (🗑️): Menghapus data pelanggaran yang dipilih.'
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
            'title' => 'Dashboard Master Jenis Pelanggaran',
            'imageSrc' => 'images/kb/pelanggaran/dashboard-jenis-pelanggaran.png',
            'imageAlt' => 'Dashboard Master Jenis Pelanggaran',
            'description' => 'Menampilkan daftar seluruh kategori pelanggaran yang berlaku di perusahaan beserta status aktif dan jumlah detail pelanggaran di dalamnya.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Form Tambah Jenis Pelanggaran',
            'imageSrc' => 'images/kb/pelanggaran/form-tambah-jenis-pelanggaran.png',
            'imageAlt' => 'Form Tambah Jenis Pelanggaran',
            'description' => 'Digunakan untuk menambahkan kategori pelanggaran baru yang berlaku di lingkungan kerja perusahaan.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <h4 class="font-semibold text-yellow-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-yellow-700 space-y-1 text-sm">
        <li>• Gunakan penamaan jenis pelanggaran yang konsisten agar mudah diidentifikasi oleh HR dan atasan langsung.</li>
        <li>• Pastikan setiap pelanggaran memiliki skor pelanggaran yang sesuai dengan tingkat keseriusan.</li>
        <li>• Lakukan pembaruan data secara berkala agar sistem kedisiplinan tetap akurat dan relevan.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-yellow-200">
        <h4 class="font-semibold text-yellow-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-yellow-700 text-sm">
            Jika terdapat kendala dalam pengelolaan data pelanggaran atau input detail pelanggaran, silakan hubungi Tim HRGA / Compliance atau Administrator Modul Pelanggaran untuk mendapatkan bantuan teknis.
        </p>
    </div>
</div>
@endsection

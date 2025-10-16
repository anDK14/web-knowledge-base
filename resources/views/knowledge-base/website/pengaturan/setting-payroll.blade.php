@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pengaturan Sistem Penggajian Terpadu',
            'description' => 'Dashboard Setting Payroll berfungsi sebagai pusat pengaturan seluruh aspek terkait penggajian karyawan. Melalui tools ini, perusahaan dapat mengelola kebijakan gaji, tunjangan, potongan, serta komponen perhitungan lainnya secara otomatis dan terintegrasi.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Konfigurasi Fleksibel Sesuai Kebijakan Perusahaan',
            'description' => 'Fitur ini memungkinkan penyesuaian formula payroll sesuai kebutuhan perusahaan, termasuk pengaturan tanggal penggajian, komponen upah, dan perhitungan THR (Tunjangan Hari Raya).'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Efisiensi dan Akurasi Perhitungan Gaji',
            'description' => 'Dengan sistem yang terstandarisasi, proses penggajian menjadi lebih cepat, akurat, dan mudah dikelola, mengurangi potensi kesalahan manual dalam penghitungan gaji.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Setting Payroll',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik tombol pencarian dan ketik “Setting Payroll”.',
            'Klik hasil pencarian yang muncul untuk masuk ke dalam Dashboard Setting Payroll.',
            'Alternatif lainnya, buka melalui Modul Pengaturan Backoffice, lalu pilih Setting Payroll dari daftar menu yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard Setting Payroll',
        'steps' => [
            [
                'main' => 'Dashboard ini menampilkan menu utama:',
                'sub' => [
                    'Setting Tanggal Payroll',
                    'Setting Tunjangan Hari Raya (THR)'
                ]
            ],
            [
                'main' => 'Fitur Pendukung pada Dashboard:',
                'sub' => [
                    'Tools Show Entries: Menentukan jumlah data yang ingin ditampilkan (10/25/50/All).',
                    'Kolom Search: Memudahkan pencarian data payroll berdasarkan kata kunci tertentu.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Mengatur Konfigurasi Payroll',
        'steps' => [
            [
                'main' => 'Input data payroll sesuai ketentuan perusahaan melalui dashboard:',
                'sub' => [
                    'Tanggal Payroll: Tentukan tanggal pelaksanaan penggajian.',
                    'Komponen Upah: Pilih komponen upah melalui dropdown yang tersedia.',
                    'Perhitungan THR: Tentukan metode perhitungan berdasarkan bulan atau hari.',
                    'Komponen THR: Pilih komponen THR sesuai ketentuan perusahaan.',
                    'Minimal Masa Kerja: Masukkan jumlah minimal hari kerja karyawan untuk memenuhi syarat penerimaan THR.'
                ]
            ],
            'Setelah semua data terisi, klik tombol Simpan (💾) untuk menyimpan konfigurasi.',
            'Akan muncul notifikasi konfirmasi bahwa pengaturan Payroll berhasil disimpan.',
            'Klik tombol OK (✔️) untuk melanjutkan.'
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Mengelola Data Tunjangan & Potongan',
        'steps' => [
            'Pada bagian bawah dashboard, terdapat Tabel Data Tunjangan & Potongan yang berfungsi untuk mencatat dan mengatur komponen tambahan dalam sistem payroll.',
            [
                'main' => 'Menambah Komponen Baru:',
                'sub' => [
                    'Klik tombol Tambah (➕) di pojok kanan atas tabel.',
                    'Akan muncul halaman Tambah Komponen Payroll.',
                ]
            ],
            [
                'main' => 'Isi data sesuai dengan ketentuan berikut:',
                'sub' => [
                    'Nama Komponen: Input nama tunjangan atau potongan yang akan ditambahkan.',
                    'Jenis Komponen: Pilih jenis komponen melalui dropdown (misalnya, tunjangan tetap, potongan pajak, dsb.).',
                    'Periode: Tentukan periode pemberlakuan komponen (harian atau bulanan).',
                ]
            ],
            'Klik tombol Simpan (💾) untuk menyimpan data komponen payroll.',
            'Setelah tersimpan, data baru akan otomatis muncul di tabel Data Tunjangan & Potongan.'
        ]
    ])

    {{-- Langkah 5 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 5,
        'title' => 'Pengelolaan Komponen Payroll',
        'steps' => [
            [
                'main' => 'Pada tabel Data Tunjangan & Potongan, tersedia tombol Aksi (⚙️) dengan beberapa fungsi berikut:',
                'sub' => [
                    'Edit (✏️): Untuk memperbarui atau mengubah informasi komponen yang sudah ada.',
                    'Hapus (🗑️): Untuk menghapus data tunjangan atau potongan yang sudah tidak digunakan.',
                    'Aktifkan/Nonaktifkan (🔄): Untuk mengubah status komponen agar aktif atau nonaktif sesuai kebutuhan.'
                ]
            ],
            'Pengelolaan komponen ini membantu memastikan hanya komponen relevan yang digunakan dalam proses perhitungan gaji setiap periode.'
        ]
    ])

</div>
@endsection

@section('contoh-tampilan')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Dashboard Setting Payroll',
            'imageSrc' => 'images/kb/setting-payroll/dashboard.png',
            'imageAlt' => 'Tampilan Dashboard Setting Payroll',
            'description' => 'Menampilkan menu utama untuk pengaturan tanggal payroll, THR, dan komponen tunjangan serta potongan.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Form Tambah Komponen Payroll',
            'imageSrc' => 'images/kb/setting-payroll/form-tambah-komponen.png',
            'imageAlt' => 'Form Tambah Komponen Payroll',
            'description' => 'Formulir input untuk menambah tunjangan atau potongan baru dalam sistem payroll sesuai kebutuhan perusahaan.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Pastikan seluruh komponen gaji dan THR telah disesuaikan dengan aturan perusahaan dan peraturan ketenagakerjaan yang berlaku.</li>
        <li>• Lakukan pembaruan secara berkala terhadap komponen tunjangan dan potongan agar sistem payroll selalu akurat.</li>
        <li>• Gunakan fitur Aktifkan/Nonaktifkan untuk mengatur sementara komponen tanpa perlu menghapus data lama.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Jika mengalami kendala dalam pengaturan formula gaji atau penginputan komponen payroll, silakan hubungi Administrator Payroll atau HR Department untuk bantuan teknis lebih lanjut.
        </p>
    </div>
</div>
@endsection

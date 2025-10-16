@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pusat Pengaturan Absensi Karyawan',
            'description' => 'Dashboard Setting Absen berfungsi sebagai pusat kendali untuk mengatur seluruh parameter dan kebijakan yang berkaitan dengan kehadiran karyawan.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Pengelolaan Regulasi dan Jadwal Kerja',
            'description' => 'Melalui dashboard ini, perusahaan dapat menentukan jam kerja, hari libur, ketentuan lembur, serta jatah cuti tahunan berdasarkan regulasi yang berlaku.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Otomatisasi Sistem Absensi',
            'description' => 'Tersedia fitur Auto Checkout yang dapat diaktifkan untuk memudahkan sistem melakukan proses keluar (checkout) secara otomatis pada jam yang telah ditentukan.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Setting Absen',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik tombol pencarian dan ketik “Setting Absen”.',
            'Klik hasil pencarian untuk masuk ke Dashboard Setting Absen.',
            'Alternatif lain, buka melalui Modul Pengaturan Backoffice, lalu pilih Setting Absen dari daftar menu.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard',
        'steps' => [
            'Pada halaman Dashboard Setting Absence, sistem menampilkan berbagai opsi konfigurasi yang dapat disesuaikan dengan kebijakan perusahaan.',
            [
                'main' => 'Fitur Pendukung Dashboard:',
                'sub' => [
                    'Show Entries: Menentukan jumlah data yang ingin ditampilkan (10/25/50/All).',
                    'Search Bar: Memudahkan pencarian data atau kategori tertentu berdasarkan kata kunci.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Mengisi Data Pengaturan Absensi',
        'steps' => [
            [
                'main' => 'Isi data pada dashboard Setting Absence sesuai ketentuan berikut:',
                'sub' => [
                    'Jenis Regulasi: Pilih jenis regulasi yang berlaku di perusahaan.',
                    'Regulasi: Pilih peraturan (UU) yang menjadi dasar ketentuan absensi.',
                    'Hari Kerja / Jam Kerja per Minggu: Informasi jumlah hari dan total jam kerja mingguan. Nilai ini akan otomatis terisi sesuai regulasi yang dipilih.',
                    'Max Jam Lembur (Per Hari Kerja / Hari Libur): Batas maksimal jam lembur yang diperbolehkan, menyesuaikan regulasi yang berlaku.',
                    'Jam Lembur: Jumlah jam lembur yang diperhitungkan dalam sistem; nilainya otomatis mengikuti pilihan regulasi.',
                ]
            ],
            [
                'main' => 'Auto Checkout: Fitur untuk mengatur proses checkout otomatis.',
                'sub' => [
                    'Jika tidak dicentang, karyawan wajib melakukan checkout manual.',
                    'Jika dicentang, sistem akan otomatis melakukan checkout pada jam yang telah ditentukan.'
                ]
            ]
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Setting Kategori Alpha',
        'steps' => [
            [
                'main' => 'Tentukan kondisi karyawan yang akan dianggap Alpha (tidak hadir):',
                'sub' => [
                    'Tidak melakukan Check-in: Karyawan dianggap alpha jika tidak melakukan absensi masuk.',
                    'Tidak melakukan Check-in dan Check-out: Karyawan dianggap alpha jika tidak melakukan absensi masuk maupun keluar.',
                    'Tidak melakukan Check-in, Check-out, dan Breaktime: Karyawan dianggap alpha jika tidak melakukan absensi sama sekali.'
                ]
            ]
        ]
    ])

    {{-- Langkah 5 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 5,
        'title' => 'Pengaturan Cuti',
        'steps' => [
            'Jatah Cuti per Tahun: Pilih jumlah cuti tahunan sesuai kebijakan perusahaan.',
            'Masa Berlaku Jatah Cuti (dalam Bulan): Tentukan masa berlaku hak cuti karyawan.',
            'Minimal Masa Kerja (dalam Bulan): Atur batas minimal masa kerja agar karyawan berhak memperoleh cuti.'
        ]
    ])

    {{-- Langkah 6 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 6,
        'title' => 'Menyimpan Pengaturan',
        'steps' => [
            [
                'main' => 'Setelah semua data terisi dengan benar:',
                'sub' => [
                    'Klik tombol Simpan (💾) untuk menyimpan konfigurasi.',
                    'Akan muncul notifikasi keberhasilan pengaturan absensi.',
                    'Klik tombol OK (✔️) untuk melanjutkan ke halaman utama.'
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
            'title' => 'Dashboard Setting Absen',
            'imageSrc' => 'images/kb/setting-absen/dashboard-setting.png',
            'imageAlt' => 'Dashboard Setting Absen',
            'description' => 'Menampilkan konfigurasi regulasi, jam kerja, lembur, dan pengaturan cuti sesuai kebijakan perusahaan.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Form Pengaturan Cuti & Auto Checkout',
            'imageSrc' => 'images/kb/setting-absen/form-cuti-auto.png',
            'imageAlt' => 'Form Pengaturan Cuti dan Auto Checkout',
            'description' => 'Formulir untuk menentukan jatah cuti tahunan, masa berlaku cuti, serta pengaturan fitur Auto Checkout.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Pastikan regulasi yang dipilih sesuai dengan kebijakan ketenagakerjaan yang berlaku di perusahaan.</li>
        <li>• Gunakan fitur Auto Checkout hanya jika jam kerja karyawan bersifat tetap dan terjadwal dengan jelas.</li>
        <li>• Lakukan peninjauan rutin pada pengaturan cuti dan lembur untuk memastikan konsistensi data absensi di seluruh cabang.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Jika terdapat kendala dalam pengaturan atau perubahan konfigurasi absensi, silakan hubungi Tim HR Operation atau Administrator Modul Absensi untuk mendapatkan bantuan teknis lebih lanjut.
        </p>
    </div>
</div>
@endsection

@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Tambah Lokasi Baru',
                'description' => 'Menambahkan data lokasi tempat kerja, baik kantor pusat, kantor cabang, maupun lokasi kerja remote (WFH).'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Edit Data Lokasi',
                'description' => 'Mengubah atau memperbarui informasi lokasi yang sudah tersimpan di sistem.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Aktif/Nonaktif Lokasi',
                'description' => 'Mengubah status aktif atau nonaktif lokasi tertentu.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Atur Zona dan Koordinat Lokasi',
                'description' => 'Mengatur informasi detail lokasi seperti zona waktu, longitude, latitude, serta area kerja.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Kelola Lokasi WFH',
                'description' => 'Mengatur dan menandai lokasi kerja karyawan dengan status Work From Home.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Akses Menu -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Lokasi',
            'steps' => [
                'Pada halaman utama (Home Page), klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian dan ketik: “Manajemen Lokasi”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke halaman Dashboard Manajemen Lokasi.'
            ]
        ])

        <!-- Tampilan Dashboard Lokasi -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Lokasi',
            'steps' => [
                'Show Entries: menentukan jumlah data lokasi yang ingin ditampilkan (10, 25, 50, All).',
                'Search: memudahkan Anda mencari lokasi tertentu berdasarkan kata kunci.',
                'Tabel Data Lokasi: menampilkan daftar seluruh lokasi kerja yang sudah diinput, seperti kantor pusat, cabang, dan lokasi WFH.',
                'Tombol Aksi: setiap baris data memiliki tombol Edit dan Active/Deactive untuk mengelola data lokasi.'
            ]
        ])

        <!-- Menambahkan Data Lokasi Baru -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambahkan Data Lokasi Baru',
            'steps' => [
                'Klik tombol Tambah (+) untuk menambahkan data lokasi baru.',
                'Akan muncul halaman Tambah Lokasi dengan form input data.',
                [
                    'main' => 'Isi data sesuai kolom yang tersedia:',
                    'sub' => [
                        'Nama Lokasi: isi dengan nama lokasi kerja (misalnya: Kantor Pusat, Cabang Surabaya, WFH Bandung).',
                        'Longitude & Latitude: masukkan titik koordinat lokasi (dapat diperoleh dari platform peta seperti Google Maps).',
                        'Range: masukkan jarak jangkauan lokasi sesuai kebutuhan operasional.',
                        'Zona Waktu: pilih zona waktu yang sesuai dengan lokasi tersebut.',
                        'Lokasi WFH: aktifkan bilah opsi jika lokasi tersebut merupakan area kerja Work From Home.'
                    ]
                ],
                'Setelah seluruh data terisi dengan benar, klik tombol Simpan.',
                'Sistem akan kembali ke halaman utama Data Lokasi, dan data baru otomatis muncul pada tabel.'
            ]
        ])

        <!-- Aksi Pengelolaan Data Lokasi -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Aksi Pengelolaan Data Lokasi',
            'steps' => [
                'Edit: memperbarui informasi lokasi yang telah tersimpan.',
                'Active/Deactive: mengubah status aktif atau nonaktif lokasi sesuai kebutuhan (misalnya jika lokasi sudah tidak digunakan).'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Manajemen Lokasi',
                'imageSrc' => 'images/kb/manajemen-lokasi/dashboard-lokasi.png',
                'imageAlt' => 'Dashboard Manajemen Lokasi',
                'description' => 'Menampilkan daftar lokasi kerja lengkap dengan fitur pencarian, jumlah tampilan data, dan tombol aksi.'
            ])
            
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Lokasi',
                'imageSrc' => 'images/kb/manajemen-lokasi/form-tambah-lokasi.png',
                'imageAlt' => 'Form Tambah Lokasi',
                'description' => 'Halaman pengisian data lokasi baru termasuk nama lokasi, koordinat, zona waktu, dan opsi lokasi WFH.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Menu Aksi Lokasi',
                'imageSrc' => 'images/kb/manajemen-lokasi/menu-aksi-lokasi.png',
                'imageAlt' => 'Menu Aksi Lokasi',
                'description' => 'Tombol untuk mengedit dan mengaktifkan/nonaktifkan lokasi kerja.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan fitur Search untuk mempercepat pencarian lokasi tertentu.</li>
            <li>• Pastikan koordinat Longitude dan Latitude diisi dengan benar agar sistem dapat mengenali lokasi secara akurat.</li>
            <li>• Aktifkan opsi Lokasi WFH hanya jika lokasi tersebut benar-benar digunakan untuk karyawan remote.</li>
            <li>• Pastikan Anda memiliki hak akses yang sesuai untuk menambah atau mengubah data lokasi.</li>
        </ul>
        
        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kendala dalam penggunaan fitur Manajemen Lokasi, silakan hubungi tim IT atau admin sistem perusahaan Anda.
            </p>
        </div>
    </div>
@endsection

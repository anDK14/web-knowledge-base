@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Tambah Jenis Cuti Alasan Penting',
                'description' => 'Menambahkan data cuti khusus untuk kondisi mendesak seperti urusan keluarga, kesehatan, atau keperluan pribadi penting.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Edit Data Cuti Alasan Penting',
                'description' => 'Mengubah atau memperbarui informasi cuti yang sudah dibuat sesuai kebijakan perusahaan.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Hapus Data Cuti',
                'description' => 'Menghapus jenis cuti tertentu dari daftar sistem cuti karyawan.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Aktif/Nonaktif Cuti',
                'description' => 'Mengubah status aktif cuti yang tersedia, misalnya saat cuti tertentu sudah tidak digunakan lagi.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Pengaturan Syarat dan Periode Cuti',
                'description' => 'Mengatur periode berlaku cuti, total hari cuti, serta minimal masa kerja yang diperlukan untuk mengajukannya.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Cuti Alasan Penting',
            'steps' => [
                'Pada halaman utama (Home Page), klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian dan ketik: “Manajemen Cuti Alasan Penting”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke halaman Dashboard Manajemen Cuti Alasan Penting.',
                'Atau, buka menu Modul Kehadiran, lalu pilih Manajemen Cuti Alasan Penting dari daftar tools yang tersedia.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Cuti Alasan Penting',
            'steps' => [
                'Show Entries: menentukan jumlah data yang ingin ditampilkan (10, 25, 50, All).',
                'Search: memudahkan Anda mencari jenis cuti tertentu berdasarkan kata kunci.',
                'Tabel Data Cuti: menampilkan daftar seluruh jenis cuti alasan penting yang telah dibuat.',
                'Tombol Aksi: setiap baris data memiliki tombol Edit, Delete, dan Deactive untuk pengelolaan cuti.'
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambahkan Data Cuti Alasan Penting',
            'steps' => [
                'Klik tombol Tambah (+) untuk menambahkan data cuti alasan penting baru.',
                'Akan muncul halaman Tambah Cuti Alasan Penting dengan form input data.',
                [
                    'main' => 'Isi data sesuai kolom yang tersedia:',
                    'sub' => [
                        'Nama: masukkan nama cuti (misalnya: Cuti Sakit, Cuti Keluarga Darurat, Cuti Pribadi Mendesak).',
                        'Total Hari: input jumlah maksimal hari cuti yang dapat diajukan.',
                        'Periode Bulan: pilih periode bulan berlaku cuti melalui dropdown menu.',
                        'Minimal Masa Kerja: masukkan masa kerja minimum (dalam bulan) yang disyaratkan untuk mengajukan cuti tersebut.'
                    ]
                ],
                'Setelah semua data terisi dengan benar, klik tombol Simpan.',
                'Sistem akan kembali ke halaman utama Data Cuti Alasan Penting, dan data baru otomatis muncul di tabel.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Aksi Pengelolaan Data Cuti',
            'steps' => [
                'Edit: mengubah data cuti yang sudah terdaftar jika terdapat kesalahan atau perubahan kebijakan.',
                'Deactive: menonaktifkan jenis cuti yang sudah tidak digunakan.',
                'Delete: menghapus data cuti yang tidak lagi diperlukan.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Manajemen Cuti Alasan Penting',
                'imageSrc' => 'images/kb/cuti-alasan-penting/dashboard-cuti-alasan-penting.png',
                'imageAlt' => 'Dashboard Manajemen Cuti Alasan Penting',
                'description' => 'Menampilkan daftar jenis cuti dengan fitur Show Entries, Search, dan tombol aksi.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Cuti Alasan Penting',
                'imageSrc' => 'images/kb/cuti-alasan-penting/form-tambah-cuti.png',
                'imageAlt' => 'Form Tambah Cuti Alasan Penting',
                'description' => 'Halaman pengisian data cuti baru seperti nama cuti, total hari, periode, dan masa kerja minimal.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Menu Aksi Cuti',
                'imageSrc' => 'images/kb/cuti-alasan-penting/menu-aksi-cuti.png',
                'imageAlt' => 'Menu Aksi Cuti',
                'description' => 'Tombol untuk mengedit, menonaktifkan, atau menghapus jenis cuti yang telah dibuat.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan fitur Search untuk mempercepat pencarian jenis cuti tertentu.</li>
            <li>• Pastikan Total Hari dan Periode Bulan diisi sesuai dengan ketentuan HR perusahaan.</li>
            <li>• Atur Minimal Masa Kerja agar sistem otomatis membatasi pengajuan cuti hanya untuk karyawan yang memenuhi syarat.</li>
            <li>• Pastikan Anda memiliki hak akses yang sesuai untuk menambah, mengedit, atau menonaktifkan data cuti.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kendala dalam penggunaan fitur Manajemen Cuti Alasan Penting, silakan hubungi tim IT atau admin HR perusahaan Anda.
            </p>
        </div>
    </div>
@endsection

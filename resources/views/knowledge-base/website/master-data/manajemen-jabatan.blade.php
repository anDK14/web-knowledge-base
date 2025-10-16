@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Tambah Jabatan Baru',
                'description' => 'Menambahkan data jabatan baru beserta rincian posisi, divisi, atasan, dan detail lainnya.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Edit Data Jabatan',
                'description' => 'Mengubah atau memperbarui informasi jabatan yang sudah ada, termasuk divisi, range gaji, dan jobdesk.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Hapus Data Jabatan',
                'description' => 'Menghapus data jabatan tertentu dari sistem.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Aktif/Nonaktif Jabatan',
                'description' => 'Mengubah status aktif jabatan sesuai kebutuhan operasional perusahaan.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Kelola Detail Jabatan',
                'description' => 'Mengatur informasi lengkap terkait jabatan seperti benefit, jobdesk, dan spesifikasi posisi.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Akses Menu -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Jabatan',
            'steps' => [
                'Pada halaman utama (Home Page), klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian dan ketik: “Manajemen Jabatan”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke halaman Dashboard Manajemen Jabatan.'
            ]
        ])

        <!-- Tampilan Dashboard Jabatan -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Jabatan',
            'steps' => [
                'Show Entries: menentukan jumlah data yang ingin ditampilkan (10, 25, 50, All).',
                'Search: memudahkan Anda mencari informasi jabatan tertentu berdasarkan kata kunci.',
                'Tabel Data Jabatan: menampilkan daftar seluruh jabatan yang telah diinput lengkap dengan detail divisi, sub divisi, dan atasan.',
                'Tombol Aksi: setiap baris data memiliki tombol Edit, Delete, dan Active/Deactive untuk pengelolaan data jabatan.'
            ]
        ])

        <!-- Menambahkan Data Jabatan Baru -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambahkan Data Jabatan Baru',
            'steps' => [
                'Klik tombol Tambah (+) untuk menambahkan informasi jabatan baru.',
                'Akan muncul halaman Tambah Jabatan dengan form input data.',
                [
                    'main' => 'Isi data sesuai kolom yang tersedia:',
                    'sub' => [
                        'Nama Jabatan: input nama jabatan sesuai struktur organisasi.',
                        'Divisi: pilih divisi yang sesuai dari daftar pilihan.',
                        'Sub Divisi: pilih sub divisi yang terkait.',
                        'Approval Line: tentukan level persetujuan jabatan berdasarkan peran karyawan.',
                        'Atasan: pilih atasan langsung dari daftar jabatan yang tersedia.',
                        'Range Gaji: masukkan kisaran gaji minimum hingga maksimum untuk jabatan tersebut.',
                        'Benefit: tulis daftar benefit yang dimiliki jabatan; klik (+) untuk menambah lebih banyak benefit.',
                        'Jobdesk: masukkan uraian tugas dan tanggung jawab jabatan.',
                        'Spec (Spesifikasi): isi kualifikasi atau spesifikasi jabatan sesuai kebutuhan perusahaan.'
                    ]
                ],
                'Setelah semua data terisi dengan benar, klik tombol Simpan.',
                'Sistem akan kembali ke halaman utama Data Jabatan, dan data baru otomatis muncul pada tabel.'
            ]
        ])

        <!-- Aksi Pengelolaan Data Jabatan -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Aksi Pengelolaan Data Jabatan',
            'steps' => [
                'Edit: mengubah informasi jabatan jika terdapat kesalahan input atau perubahan struktur.',
                'Delete: menghapus data jabatan dari sistem.',
                'Active/Deactive: mengaktifkan atau menonaktifkan jabatan sesuai kondisi operasional perusahaan.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Manajemen Jabatan',
                'imageSrc' => 'images/kb/manajemen-jabatan/dashboard-jabatan.png',
                'imageAlt' => 'Dashboard Manajemen Jabatan',
                'description' => 'Menampilkan daftar jabatan lengkap dengan kolom divisi, sub divisi, dan tombol aksi.'
            ])
            
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Jabatan',
                'imageSrc' => 'images/kb/manajemen-jabatan/form-tambah-jabatan.png',
                'imageAlt' => 'Form Tambah Jabatan',
                'description' => 'Halaman pengisian detail jabatan termasuk nama, range gaji, benefit, dan jobdesk.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Menu Aksi Jabatan',
                'imageSrc' => 'images/kb/manajemen-jabatan/menu-aksi-jabatan.png',
                'imageAlt' => 'Menu Aksi Jabatan',
                'description' => 'Tombol untuk mengedit, menghapus, dan mengaktifkan/nonaktifkan data jabatan.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan fitur Search untuk mempercepat pencarian jabatan tertentu.</li>
            <li>• Pastikan setiap kolom wajib diisi dengan data yang valid.</li>
            <li>• Lakukan pengecekan ulang sebelum mengedit atau menghapus data jabatan.</li>
            <li>• Pastikan Anda memiliki hak akses yang sesuai untuk melakukan pengelolaan data jabatan.</li>
        </ul>
        
        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kendala dalam penggunaan fitur Manajemen Jabatan, silakan hubungi tim IT atau admin sistem perusahaan Anda.
            </p>
        </div>
    </div>
@endsection

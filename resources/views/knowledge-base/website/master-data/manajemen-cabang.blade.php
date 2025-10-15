@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Tambah Cabang Baru',
                'description' => 'Menambahkan data cabang baru beserta informasi lengkap seperti nama, kota, alamat, dan kontak'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Edit Data Cabang',
                'description' => 'Mengubah atau memperbarui informasi data cabang yang sudah ada'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Hapus Data Cabang',
                'description' => 'Menghapus data cabang dari sistem'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Aktif/Nonaktif Cabang',
                'description' => 'Mengubah status aktif atau nonaktif cabang'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Kelola Wilayah Cabang',
                'description' => 'Mengatur wilayah operasional cabang sesuai struktur perusahaan'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Akses Menu -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Cabang',
            'steps' => [
                'Pada halaman utama (Home Page), klik ikon menu di pojok kiri atas',
                'Sidebar akan muncul di sisi kiri layar',
                'Klik kolom pencarian pada sidebar dan ketik: "Manajemen Cabang"',
                'Pilih hasil pencarian yang muncul untuk masuk ke halaman Dashboard Manajemen Cabang'
            ]
        ])

        <!-- Tampilan Dashboard Cabang -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Cabang',
            'steps' => [
                'Show Entries: menentukan jumlah data yang ditampilkan dalam satu halaman (10, 25, 50, All)',
                'Search: fitur pencarian untuk mencari data cabang berdasarkan kata kunci tertentu',
                'Tabel Data Cabang: menampilkan informasi cabang yang telah diinput',
                'Tombol Aksi: setiap baris data memiliki tombol Edit, Delete, dan Active/Deactive'
            ]
        ])

        <!-- Menambahkan Data Cabang Baru -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambahkan Data Cabang Baru',
            'steps' => [
                'Klik tombol Tambah (biasanya ikon "+" atau "Add") pada dashboard',
                [
                    'main' => 'Akan diarahkan ke halaman Tambah Cabang dengan dua bagian utama:',
                    'sub' => [
                        'Data Cabang: masukkan informasi seperti Nama Cabang, Kota, Alamat, Kontak, dll.',
                        'Wilayah: pilih atau input wilayah operasional cabang sesuai struktur perusahaan'
                    ]
                ],
                'Setelah seluruh data terisi dengan benar, klik tombol Simpan',
                'Data akan secara otomatis ditambahkan ke dalam tabel pada dashboard utama'
            ]
        ])

        <!-- Aksi Pengelolaan Data Cabang -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Aksi Pengelolaan Data Cabang',
            'steps' => [
                'Edit: mengubah atau memperbarui informasi data cabang yang sudah ada',
                'Delete: menghapus data cabang dari sistem',
                'Active/Deactive: mengubah status aktif cabang (misalnya, jika cabang sudah tidak beroperasi)'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Manajemen Cabang',
                'imageSrc' => 'images/kb/manajemen-cabang/dashboard-cabang.png',
                'imageAlt' => 'Dashboard Manajemen Cabang',
                'description' => 'Tampilan daftar cabang dengan fitur pencarian, show entries, dan tombol aksi'
            ])
            
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Cabang',
                'imageSrc' => 'images/kb/manajemen-cabang/form-tambah-cabang.png',
                'imageAlt' => 'Form Tambah Cabang',
                'description' => 'Form untuk menambah cabang baru dengan bagian data cabang dan wilayah'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Menu Aksi Cabang',
                'imageSrc' => 'images/kb/manajemen-cabang/menu-aksi.png',
                'imageAlt' => 'Menu Aksi Cabang',
                'description' => 'Tombol aksi untuk mengedit, menghapus, dan mengaktifkan/nonaktifkan cabang'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan fitur Search untuk mempercepat pencarian cabang tertentu</li>
            <li>• Pastikan semua kolom wajib diisi saat menambahkan data cabang baru</li>
            <li>• Cek kembali data yang akan diedit atau dihapus untuk menghindari kesalahan input</li>
            <li>• Pastikan Anda memiliki hak akses yang sesuai untuk menambah, mengedit, atau menghapus data cabang</li>
        </ul>
        
        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kendala dalam penggunaan fitur Manajemen Cabang, silakan hubungi tim IT atau admin sistem perusahaan Anda.
            </p>
        </div>
    </div>
@endsection
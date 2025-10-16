@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Tambah Assignment Jadwal Baru',
                'description' => 'Menetapkan jadwal kerja untuk karyawan berdasarkan divisi, jabatan, atau individu tertentu.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Edit Assignment Jadwal',
                'description' => 'Mengubah atau memperbarui jadwal kerja yang sudah dibuat sesuai kebutuhan operasional.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Lihat Detail Jadwal',
                'description' => 'Melihat informasi lengkap mengenai jadwal kerja yang telah ditetapkan kepada karyawan.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Kelola Periode Jadwal',
                'description' => 'Menentukan tanggal mulai dan berakhirnya jadwal kerja agar sesuai dengan perencanaan shift.'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Monitoring Distribusi Jadwal',
                'description' => 'Memantau penugasan jadwal secara efisien dan transparan di seluruh divisi dan karyawan.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Assignment Jadwal',
            'steps' => [
                'Pada halaman utama (Home Page), klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian dan ketik: “Assignment Jadwal”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke halaman Dashboard Assignment Jadwal.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Assignment Jadwal',
            'steps' => [
                'Show Entries: menentukan jumlah data jadwal yang ingin ditampilkan (10, 25, 50, All).',
                'Search: memudahkan Anda mencari jadwal kerja berdasarkan kata kunci tertentu.',
                'Tabel List Assignment Jadwal: menampilkan daftar jadwal kerja karyawan yang sudah diinput.',
                'Tombol Aksi: setiap baris data memiliki tombol Detail dan Edit untuk pengelolaan jadwal.'
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambahkan Assignment Jadwal Baru',
            'steps' => [
                'Klik tombol Tambah (+) untuk menambahkan penugasan jadwal baru.',
                'Akan muncul halaman Tambah Jadwal dengan form input data.',
                [
                    'main' => 'Isi data sesuai kolom yang tersedia:',
                    'sub' => [
                        'Jadwal: isi dengan nama atau keterangan terkait penugasan jadwal kerja.',
                        'Assign Berdasarkan: pilih dasar penugasan jadwal (Divisi, Sub Divisi, Jabatan, atau Karyawan).',
                        'Divisi: pilih divisi tempat karyawan yang akan dijadwalkan.',
                        'Sub Divisi: pilih sub divisi sesuai struktur organisasi.',
                        'Jabatan: tentukan jabatan karyawan yang akan menerima jadwal.',
                        'Karyawan: pilih karyawan tertentu jika penugasan bersifat individual.',
                        'Tanggal Mulai Jadwal: masukkan tanggal mulai berlakunya jadwal.',
                        'Tanggal Berakhir Jadwal: masukkan tanggal berakhirnya jadwal.'
                    ]
                ],
                'Setelah semua data terisi dengan benar, klik tombol Simpan.',
                'Sistem akan kembali ke halaman utama List Assignment Jadwal, dan data jadwal baru otomatis muncul pada tabel.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Aksi Pengelolaan Jadwal',
            'steps' => [
                'Detail: melihat rincian lengkap jadwal yang telah ditetapkan kepada karyawan.',
                'Edit: mengubah atau memperbarui jadwal kerja yang sudah dibuat sebelumnya.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Assignment Jadwal',
                'imageSrc' => 'images/kb/assignment-jadwal/dashboard-assignment-jadwal.png',
                'imageAlt' => 'Dashboard Assignment Jadwal',
                'description' => 'Menampilkan daftar penugasan jadwal karyawan dengan fitur Show Entries, Search, dan tombol aksi.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Jadwal',
                'imageSrc' => 'images/kb/assignment-jadwal/form-tambah-jadwal.png',
                'imageAlt' => 'Form Tambah Jadwal',
                'description' => 'Halaman pengisian penugasan jadwal baru berdasarkan divisi, jabatan, atau karyawan tertentu.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Menu Aksi Jadwal',
                'imageSrc' => 'images/kb/assignment-jadwal/menu-aksi-jadwal.png',
                'imageAlt' => 'Menu Aksi Jadwal',
                'description' => 'Tombol untuk melihat detail atau mengedit jadwal yang sudah tersimpan.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan fitur Search untuk mempercepat pencarian jadwal tertentu.</li>
            <li>• Pastikan tanggal mulai dan berakhir jadwal diisi dengan benar agar tidak terjadi tumpang tindih jadwal.</li>
            <li>• Periksa kembali informasi karyawan atau divisi sebelum menyimpan data jadwal.</li>
            <li>• Pastikan Anda memiliki hak akses yang sesuai untuk menambah atau mengedit jadwal kerja.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kendala dalam penggunaan fitur Assignment Jadwal, silakan hubungi tim IT atau admin sistem perusahaan Anda.
            </p>
        </div>
    </div>
@endsection

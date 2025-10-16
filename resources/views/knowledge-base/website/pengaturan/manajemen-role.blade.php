@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pengaturan Hak Akses Karyawan',
            'description' => 'Dashboard Manajemen Role berfungsi sebagai pusat pengelolaan hak akses pengguna dalam sistem. Melalui fitur ini, perusahaan dapat mengatur peran (role) karyawan sesuai jabatan, departemen, maupun tingkat otoritas yang dimiliki.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Kontrol Penuh terhadap Akses Sistem',
            'description' => 'Tools ini memungkinkan administrator untuk menambahkan, mengubah, atau menonaktifkan hak akses setiap karyawan agar penggunaan sistem tetap aman, terstruktur, dan sesuai tanggung jawab masing-masing.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Mendukung Struktur Organisasi Digital',
            'description' => 'Dengan pembagian role yang jelas, sistem membantu perusahaan dalam menjaga integritas data, mempercepat alur kerja, serta memastikan setiap pengguna hanya mengakses modul yang relevan dengan tugasnya.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Manajemen Role',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik tombol pencarian dan ketik “Manajemen Role”.',
            'Klik hasil pencarian yang muncul untuk membuka Dashboard Manajemen Role.',
            'Alternatif lain, buka melalui Modul Pengaturan Backoffice, lalu pilih Manajemen Role dari daftar menu.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard',
        'steps' => [
            'Pada halaman Dashboard Data Role, sistem menampilkan daftar seluruh role yang telah dibuat beserta status dan detail hak aksesnya.',
            [
                'main' => 'Fitur Pendukung pada Dashboard:',
                'sub' => [
                    'Show Entries: Menentukan jumlah data yang ingin ditampilkan (10/25/50/All).',
                    'Search: Memudahkan pencarian data role atau cabang tertentu berdasarkan kata kunci.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Menambah Role Baru',
        'steps' => [
            'Klik tombol Tambah Role (➕) pada dashboard Data Role.',
            'Akan muncul Page Tambah Role.',
            [
                'main' => 'Isi data sesuai ketentuan berikut:',
                'sub' => [
                    'Nama Role: Input nama peran baru yang akan ditambahkan.',
                    'Daftar Menu & Hak Akses: Centang menu yang relevan dengan role tersebut.',
                    'Checked All: Gunakan jika ingin memberi akses penuh ke seluruh menu untuk role tersebut.'
                ]
            ],
            'Setelah semua checklist terisi dengan benar, klik tombol Submit (💾) untuk menyimpan data.',
            'Setelah tersimpan, sistem otomatis menampilkan data role baru pada tabel Data Role di dashboard utama.'
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Mengelola Data Role',
        'steps' => [
            [
                'main' => 'Pada tabel Data Role, terdapat kolom Aksi (⚙️) yang menyediakan beberapa fungsi pengelolaan:',
                'sub' => [
                    'Edit (✏️): Untuk memperbarui informasi atau menyesuaikan hak akses pada role yang telah dibuat sebelumnya.',
                    'Active/Deactive (🔄): Untuk mengaktifkan atau menonaktifkan role tertentu tanpa perlu menghapus data.'
                ]
            ],
            'Fitur ini berguna untuk menyesuaikan hak akses karyawan secara dinamis sesuai perubahan struktur organisasi atau kebijakan perusahaan.'
        ]
    ])

</div>
@endsection

@section('contoh-tampilan')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Dashboard Manajemen Role',
            'imageSrc' => 'images/kb/role-management/role-dashboard.png',
            'imageAlt' => 'Dashboard Manajemen Role',
            'description' => 'Menampilkan daftar seluruh role yang telah dibuat beserta status dan hak akses masing-masing pengguna.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Halaman Tambah Role Baru',
            'imageSrc' => 'images/kb/role-management/add-role.png',
            'imageAlt' => 'Halaman Tambah Role Baru',
            'description' => 'Form untuk menambahkan peran baru dan menentukan menu serta hak akses yang relevan.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Opsi Pengaturan Role',
            'imageSrc' => 'images/kb/role-management/role-settings.png',
            'imageAlt' => 'Opsi Pengaturan Role',
            'description' => 'Menampilkan opsi pengelolaan seperti Edit, Active/Deactive untuk setiap role yang ada.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Pastikan setiap role memiliki hak akses yang proporsional dengan tanggung jawab jabatannya.</li>
        <li>• Gunakan fitur Checked All hanya untuk role dengan kewenangan penuh seperti Administrator atau Superuser.</li>
        <li>• Lakukan peninjauan berkala terhadap role aktif untuk menjaga keamanan sistem dan mencegah akses yang tidak diperlukan.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Apabila mengalami kendala dalam pengaturan hak akses atau pembaruan role, silakan hubungi Administrator Sistem Backoffice untuk mendapatkan bantuan teknis lebih lanjut.
        </p>
    </div>
</div>
@endsection

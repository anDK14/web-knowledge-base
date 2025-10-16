@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">

            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Pengelolaan Surat Terpadu',
                'description' => 'Dashboard ini berfungsi untuk mengelola seluruh proses surat menyurat dalam organisasi — mencakup surat masuk, surat keluar, dan surat internal.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Pusat Arsip dan Informasi Surat',
                'description' => 'Fitur ini membantu perusahaan untuk mengorganisir, melacak, serta mengarsipkan seluruh surat resmi yang berkaitan dengan aktivitas HR secara efisien dan terintegrasi.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Dilengkapi Proses Persetujuan Digital',
                'description' => 'Memungkinkan admin HR atau atasan langsung untuk melakukan approval atau rejection terhadap pengajuan surat karyawan secara langsung melalui dashboard.'
            ])

        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">

        {{-- Langkah 1 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Surat',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen Surat”.',
                'Pilih hasil pencarian yang ditemukan untuk membuka Dashboard List Surat.',
                'Alternatif lainnya, buka Modul Surat, lalu klik Manajemen Surat dari daftar menu yang tersedia.'
            ]
        ])

        {{-- Langkah 2 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Manajemen Surat',
            'steps' => [
                'Dashboard ini menampilkan daftar seluruh surat resmi yang telah diajukan oleh karyawan atau dibuat oleh HR.',
                [
                    'main' => 'Fitur utama pada tampilan dashboard:',
                    'sub' => [
                        'Show Entries: Menentukan jumlah data yang ingin ditampilkan (10/25/50/All).',
                        'Search: Memudahkan pencarian data surat berdasarkan kata kunci tertentu.'
                    ]
                ]
            ]
        ])

        {{-- Langkah 3 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Melihat dan Mengelola Detail Surat',
            'steps' => [
                'Pada tabel Data Surat, klik tombol Aksi (⋮) di sisi kanan kolom untuk menampilkan opsi pengelolaan surat.',
                [
                    'main' => 'Untuk melihat rincian surat:',
                    'sub' => [
                        'Klik tombol Detail (👁️) untuk membuka halaman Detail Surat.',
                        'Halaman ini menampilkan informasi lengkap terkait surat yang diajukan atau telah dikirim.'
                    ]
                ]
            ]
        ])

        {{-- Langkah 4 --}}
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Proses Persetujuan Surat',
            'steps' => [
                [
                    'main' => 'Setelah membuka Detail Surat, Anda dapat melakukan tindakan berikut:',
                    'sub' => [
                        'Klik tombol Approve (✔️) untuk menyetujui pengajuan surat karyawan.',
                        'Klik tombol Reject (✖️) untuk menolak pengajuan surat jika terdapat kesalahan atau tidak sesuai ketentuan.',
                        'Status surat akan otomatis diperbarui pada dashboard setelah tindakan dilakukan.'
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
                'title' => 'Dashboard Manajemen Surat',
                'imageSrc' => 'images/kb/surat/dashboard-manajemen-surat.png',
                'imageAlt' => 'Dashboard Manajemen Surat',
                'description' => 'Menampilkan daftar surat resmi yang diajukan oleh karyawan atau dibuat oleh HR, lengkap dengan status dan aksi pengelolaan.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Detail Surat',
                'imageSrc' => 'images/kb/surat/detail-surat.png',
                'imageAlt' => 'Detail Surat',
                'description' => 'Halaman detail yang menampilkan informasi lengkap surat beserta tombol Approve atau Reject.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan fitur Search untuk mempercepat pencarian surat berdasarkan nama karyawan atau jenis surat.</li>
            <li>• Pastikan setiap surat yang disetujui telah diperiksa dengan teliti sebelum dilakukan proses approve.</li>
            <li>• Simpan surat yang sudah final ke dalam arsip digital perusahaan agar mudah diakses kembali bila diperlukan.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Apabila terdapat kendala dalam pengelolaan surat atau proses approval, silakan hubungi Tim HR Administrator atau PIC Modul Surat untuk mendapatkan bantuan lebih lanjut.
            </p>
        </div>
    </div>
@endsection

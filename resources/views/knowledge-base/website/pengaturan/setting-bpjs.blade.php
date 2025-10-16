@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Pengelolaan Terpadu Program BPJS',
            'description' => 'Dashboard Setting BPJS berfungsi sebagai pusat pengaturan seluruh data dan kebijakan yang berkaitan dengan keanggotaan serta iuran BPJS Kesehatan dan BPJS Ketenagakerjaan.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Kemudahan Administrasi & Kepatuhan Regulasi',
            'description' => 'Fitur ini membantu perusahaan memastikan seluruh karyawan telah terdaftar dan terlindungi secara hukum, sekaligus mempermudah proses penghitungan iuran BPJS berdasarkan peraturan yang berlaku.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Integrasi Otomatis dengan Sistem Payroll',
            'description' => 'Seluruh pengaturan pada dashboard ini dapat diintegrasikan langsung dengan sistem penggajian, sehingga potongan iuran BPJS dapat dihitung secara otomatis dan akurat setiap periode penggajian.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Setting BPJS',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik tombol pencarian dan ketik “Setting BPJS”.',
            'Klik hasil pencarian yang muncul untuk masuk ke dalam Dashboard Setting BPJS.',
            'Atau, buka melalui menu Pengaturan Backoffice, kemudian pilih Setting BPJS dari daftar modul yang tersedia.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard Setting BPJS',
        'steps' => [
            [
                'main' => 'Pada dashboard ini terdapat dua jenis BPJS yang dapat diatur:',
                'sub' => [
                    'BPJS Kesehatan',
                    'BPJS Ketenagakerjaan'
                ]
            ],
            [
                'main' => 'Fitur Pendukung pada Dashboard:',
                'sub' => [
                    'Tools Show Entries: Mengatur jumlah data yang ingin ditampilkan (10/25/50/All).',
                    'Kolom Search: Memudahkan pencarian data berdasarkan kata kunci tertentu.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Mengatur Data BPJS',
        'steps' => [
            [
                'main' => 'Input data sesuai dengan ketentuan perusahaan dan peraturan yang berlaku:',
                'sub' => [
                    'Minimum & Maksimal Gaji: Masukkan batas bawah dan batas atas gaji yang menjadi dasar perhitungan iuran BPJS.',
                    'Iuran Karyawan (%): Masukkan persentase potongan iuran BPJS yang dibebankan kepada karyawan.',
                    'Iuran Perusahaan (%): Masukkan persentase iuran yang ditanggung oleh perusahaan sesuai ketentuan perundang-undangan.'
                ]
            ],
            'Setelah seluruh data diinput dengan benar, klik tombol Simpan (💾) untuk menyimpan pengaturan BPJS.',
            'Setelah tersimpan, sistem akan menampilkan notifikasi konfirmasi bahwa pengaturan BPJS berhasil disimpan.',
            'Klik tombol OK (✔️) untuk melanjutkan dan kembali ke dashboard utama.'
        ]
    ])

</div>
@endsection

@section('contoh-tampilan')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Dashboard Setting BPJS',
            'imageSrc' => 'images/kb/setting-bpjs/dashboard.png',
            'imageAlt' => 'Tampilan Dashboard Setting BPJS',
            'description' => 'Menampilkan daftar pengaturan BPJS Kesehatan dan BPJS Ketenagakerjaan beserta opsi pengelolaan iuran dan batas gaji.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Formulir Pengaturan BPJS',
            'imageSrc' => 'images/kb/setting-bpjs/form-setting-bpjs.png',
            'imageAlt' => 'Formulir Pengaturan BPJS',
            'description' => 'Form input untuk menetapkan batas gaji, persentase iuran karyawan dan perusahaan sesuai ketentuan BPJS.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Pastikan data persentase iuran dan batas gaji mengikuti regulasi terbaru dari BPJS Kesehatan dan BPJS Ketenagakerjaan.</li>
        <li>• Perbarui data secara berkala apabila terdapat perubahan kebijakan pemerintah mengenai tarif iuran atau batas upah.</li>
        <li>• Pastikan seluruh karyawan telah terdaftar agar sistem dapat menghitung potongan dan kontribusi BPJS dengan akurat.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Jika mengalami kendala dalam pengaturan atau integrasi data BPJS, silakan hubungi Administrator HR atau Tim Payroll untuk bantuan teknis lebih lanjut.
        </p>
    </div>
</div>
@endsection

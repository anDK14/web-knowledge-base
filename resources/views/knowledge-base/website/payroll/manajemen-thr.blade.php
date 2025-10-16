@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Pengelolaan THR Terpusat dan Transparan',
                'description' => 'Memudahkan perusahaan dalam mengatur proses pemberian Tunjangan Hari Raya kepada seluruh karyawan secara terstruktur dan sesuai kebijakan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Perhitungan dan Persetujuan Otomatis',
                'description' => 'Sistem membantu menghitung nominal THR berdasarkan data karyawan, masa kerja, dan jabatan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Monitoring dan Riwayat Pembayaran',
                'description' => 'Menampilkan seluruh data THR yang telah diinput, termasuk status pembayaran, agar proses lebih akurat dan terdokumentasi.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen THR',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen THR”.',
                'Pilih hasil pencarian yang muncul untuk membuka Dashboard Daftar THR.',
                'Alternatif lain, buka menu Modul Payroll, lalu pilih Manajemen THR dari daftar menu yang tersedia.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Daftar THR',
            'steps' => [
                'Dashboard ini menampilkan daftar seluruh data pengelolaan THR karyawan.',
                [
                    'main' => 'Fitur utama yang tersedia:',
                    'sub' => [
                        'Show Entries: Mengatur jumlah data yang ditampilkan (10/25/50/All).',
                        'Search: Memudahkan pencarian informasi berdasarkan cabang atau nama karyawan.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambah Informasi THR',
            'steps' => [
                'Untuk menambah data baru terkait THR:',
                'Klik tombol Tambah (+) pada halaman Daftar THR.',
                'Akan muncul halaman Tambah THR dengan beberapa step pengisian, yaitu:',
                [
                    'main' => 'Step 1 — Assigned THR:',
                    'sub' => [
                        'Tanggal Cut Off: Klik dropdown tanggal dan pilih tanggal masa berlaku THR.',
                        'Assign THR: Pilih kategori penerima THR — Semua Karyawan atau Karyawan Tertentu.',
                        'Jika memilih Karyawan Tertentu, akan muncul kolom untuk memilih nama karyawan yang akan diinput.',
                        'Setelah semua data terisi, klik tombol Next untuk melanjutkan ke step berikutnya.'
                    ]
                ],
                [
                    'main' => 'Step 2 — Review THR:',
                    'sub' => [
                        'Pada tabel Review THR, input nominal THR sesuai ketentuan jabatan atau kebijakan perusahaan.',
                        'Klik Previous untuk kembali ke langkah sebelumnya jika perlu koreksi.',
                        'Klik Next untuk melanjutkan ke langkah berikutnya.'
                    ]
                ],
                [
                    'main' => 'Step 3 — Summary THR:',
                    'sub' => [
                        'Tinjau seluruh data yang telah diinput untuk memastikan kelengkapan dan kebenaran informasi.',
                        'Klik Previous jika perlu melakukan revisi.',
                        'Klik Simpan (Save) untuk menyimpan data THR.',
                        'Setelah tersimpan, sistem akan otomatis kembali ke halaman Dashboard Daftar THR dan menampilkan data baru di tabel daftar.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Mengelola Data THR',
            'steps' => [
                [
                    'main' => 'Pada tabel Daftar THR, klik tombol Aksi (⋮) di sisi kanan untuk membuka menu berikut:',
                    'sub' => [
                        'Detail: Melihat informasi lengkap THR dan daftar penerima.',
                        'Edit: Mengubah data atau nominal THR yang telah diinput sebelumnya.',
                        'Hapus: Menghapus data THR yang tidak diperlukan.'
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
                'title' => 'Dashboard Daftar THR',
                'imageSrc' => 'images/kb/thr/dashboard-thr.png',
                'imageAlt' => 'Dashboard Daftar THR',
                'description' => 'Menampilkan daftar lengkap data THR karyawan beserta status pencairan dan periode pembayaran.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah THR',
                'imageSrc' => 'images/kb/thr/form-tambah-thr.png',
                'imageAlt' => 'Form Tambah THR',
                'description' => 'Berisi kolom input dan step pengisian THR mulai dari tanggal cut off, penerima, hingga nominal akhir.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <h4 class="font-semibold text-green-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-green-700 space-y-1 text-sm">
            <li>• Pastikan tanggal cut off dan daftar penerima THR telah disesuaikan dengan kebijakan perusahaan sebelum menyimpan data.</li>
            <li>• Gunakan fitur Review THR untuk memeriksa kembali nominal yang diinput sebelum finalisasi.</li>
            <li>• Semua data THR yang tersimpan akan otomatis tercatat dalam sistem payroll dan siap untuk proses pencairan.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-green-200">
            <h4 class="font-semibold text-green-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-green-700 text-sm">
                Apabila terdapat kendala dalam pengelolaan Manajemen THR, silakan hubungi Tim HR atau Payroll Administrator perusahaan Anda untuk bantuan lebih lanjut.
            </p>
        </div>
    </div>
@endsection

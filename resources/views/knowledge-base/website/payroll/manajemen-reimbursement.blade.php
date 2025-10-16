@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Pengajuan dan Persetujuan Reimbursement Terintegrasi',
                'description' => 'Memudahkan pengelolaan proses klaim penggantian biaya karyawan, mulai dari pengajuan, verifikasi, hingga pembayaran.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Pemantauan Status Reimbursement Secara Real-Time',
                'description' => 'Menyediakan tampilan status setiap pengajuan — Menunggu, Disetujui, atau Ditolak — untuk memastikan transparansi proses.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Filter dan Pencarian Data Cepat',
                'description' => 'Dilengkapi fitur pencarian dan filter agar pengguna dapat meninjau data pengajuan reimbursement dengan mudah dan efisien.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Reimbursement',
            'steps' => [
                'Dari Home Page, klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian, lalu ketik: “Manajemen Reimbursement”.',
                'Pilih hasil pencarian yang muncul untuk membuka Dashboard Manajemen Reimbursement.',
                'Alternatif lain, buka menu Modul Payroll, lalu pilih Manajemen Reimbursement dari daftar menu yang tersedia.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Manajemen Reimbursement',
            'steps' => [
                'Dashboard ini menampilkan seluruh daftar pengajuan reimbursement karyawan beserta statusnya.',
                [
                    'main' => 'Fitur utama yang tersedia:',
                    'sub' => [
                        'Show Entries: Mengatur jumlah data yang ditampilkan (10/25/50/All).',
                        'Search: Memudahkan pencarian data berdasarkan nama karyawan, cabang, atau kategori reimbursement.'
                    ]
                ]
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Filter Data Reimbursement',
            'steps' => [
                'Untuk menampilkan data sesuai kategori status reimbursement:',
                'Klik dropdown Status di bagian atas tabel.',
                [
                    'main' => 'Pilih salah satu kategori berikut:',
                    'sub' => [
                        'Semua — Menampilkan seluruh data reimbursement.',
                        'Menunggu — Menampilkan pengajuan yang belum diproses.',
                        'Disetujui — Menampilkan reimbursement yang telah disetujui.',
                        'Ditolak — Menampilkan pengajuan yang tidak disetujui.'
                    ]
                ],
                'Klik tombol Filter untuk menampilkan data sesuai pilihan.',
                'Data hasil filter akan muncul secara otomatis pada tabel List Reimbursement.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Melihat Detail Pengajuan Reimbursement',
            'steps' => [
                'Pada kolom Aksi (⋮) di sebelah kanan tabel, klik tombol Detail.',
                [
                    'main' => 'Akan muncul halaman Detail Reimbursement yang menampilkan informasi lengkap pengajuan, seperti:',
                    'sub' => [
                        'Nama karyawan',
                        'Tanggal pengajuan',
                        'Jenis biaya yang diajukan',
                        'Nominal klaim',
                        'Bukti pembayaran atau struk pendukung'
                    ]
                ]
            ]
        ])

        <!-- Langkah 5 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 5,
            'title' => 'Menyetujui atau Menolak Pengajuan Reimbursement',
            'steps' => [
                'Setelah memeriksa detail pengajuan:',
                'Klik tombol Approve ✅ untuk menyetujui pengajuan reimbursement.',
                'Klik tombol Reject ❌ jika pengajuan tidak memenuhi ketentuan perusahaan.',
                'Setelah tindakan dilakukan, status reimbursement akan otomatis berubah sesuai keputusan yang diambil dan tercatat dalam sistem.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Manajemen Reimbursement',
                'imageSrc' => 'images/kb/reimbursement/dashboard-reimbursement.png',
                'imageAlt' => 'Dashboard Manajemen Reimbursement',
                'description' => 'Menampilkan daftar pengajuan reimbursement lengkap dengan kolom nama karyawan, tanggal pengajuan, nominal, dan status persetujuan.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Detail Reimbursement',
                'imageSrc' => 'images/kb/reimbursement/detail-reimbursement.png',
                'imageAlt' => 'Detail Reimbursement',
                'description' => 'Menampilkan rincian lengkap pengajuan reimbursement termasuk jenis biaya, nominal klaim, dan bukti pembayaran.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Pastikan bukti pendukung (struk, nota, atau invoice) telah diverifikasi sebelum melakukan persetujuan.</li>
            <li>• Gunakan fitur filter status untuk mempercepat proses peninjauan massal.</li>
            <li>• Data reimbursement yang sudah disetujui akan otomatis masuk ke dalam proses pembayaran oleh bagian finance.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika mengalami kendala dalam proses Manajemen Reimbursement, silakan hubungi Tim HR atau Finance perusahaan Anda untuk bantuan lebih lanjut.
            </p>
        </div>
    </div>
@endsection

@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Tambah Data Karyawan Baru',
                'description' => 'Menambahkan data karyawan baru dengan informasi lengkap biodata, kontak, pendidikan, penempatan, dan rekening'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Edit Data Karyawan',
                'description' => 'Mengubah atau memperbarui informasi data karyawan yang sudah ada'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Detail Data Karyawan',
                'description' => 'Melihat informasi lengkap karyawan melalui berbagai tab (Data Diri, Kuota Cuti, BPJS, Payroll, dll)'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Reset Password & UUID',
                'description' => 'Mereset password dan device login karyawan melalui email perusahaan'
            ])
            
            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Kelola Data Payroll & PPh 21',
                'description' => 'Mengatur komponen payroll dan perhitungan PPh 21 karyawan'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Akses Menu -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Manajemen Karyawan',
            'steps' => [
                'Buka halaman utama (Home Page)',
                'Klik ikon Menu di kiri atas',
                'Ketik "Manajemen Karyawan" pada kolom pencarian sidebar',
                'Pilih hasil pencarian untuk masuk ke halaman Dashboard Manajemen Karyawan'
            ]
        ])

        <!-- Tampilan Dashboard -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Manajemen Karyawan',
            'steps' => [
                'Show Entries: Pilih jumlah data yang ditampilkan (10/25/50/All)',
                'Search Bar: Pencarian cepat berdasarkan kata kunci',
                'Tabel Data Karyawan: Menampilkan data karyawan yang sudah diinput',
                'Tersedia tombol aksi seperti Detail, Edit, Reset Password, dan Reset UUID'
            ]
        ])

        <!-- Menambahkan Data Karyawan Baru -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Menambahkan Data Karyawan Baru',
            'steps' => [
                'Klik tombol Tambah',
                [
                    'main' => 'Isi seluruh formulir biodata karyawan yang meliputi:',
                    'sub' => [
                        'Identitas dasar: NIP, Nama, KTP, KK, NPWP',
                        'Informasi pribadi: Tempat/Tanggal lahir, Gender, Status Pernikahan, Jumlah Anak',
                        'Kontak: No. HP, Email Pribadi, Email Perusahaan, Kontak Darurat',
                        'Pendidikan: Jenjang, Institusi, Tahun Lulus',
                        'Penempatan: Cabang, Lokasi, Divisi, Jabatan, Role Aplikasi, Jenis Karyawan',
                        'Rekening: Nama Bank, Nomor Rekening, Atas Nama',
                        'Alamat: KTP, Domisili, Kecamatan, Kota, Provinsi, Kode Pos',
                        'Foto Karyawan'
                    ]
                ],
                'Klik Simpan'
            ]
        ])

        <!-- Detail Karyawan -->
@include('knowledge-base.website.[partials].step-guide', [
    'number' => 4,
    'title' => 'Detail Karyawan',
    'steps' => [
        'Klik tombol Detail untuk membuka halaman data lengkap karyawan',
        [
            'main' => 'Terdiri dari beberapa tab halaman:',
            'sub' => [
                'Tab Data Diri: Menampilkan semua data personal dan kontak karyawan',
                'Tab Kuota Cuti Tahunan: Menampilkan kuota, sisa, dan riwayat cuti. Fitur: Tombol Tambah Kuota (Input Periode, Kuota Tahunan, Sisa Kuota) dan Tombol Edit (Ubah status dan sisa kuota)',
                'Tab BPJS: Data BPJS Kesehatan dan Ketenagakerjaan. Tabel Informasi (Nomor BPJS, Tanggal Efektif, Tanggungan Keluarga) dan Nominal Iuran (Gaji dilaporkan, Iuran BPJS, JHT, JKM, JKK, JP). Fitur: Tambah Keluarga, Centang Suami/Istri, Tambah Anak, Hapus Field Tambahan',
                'Tab Payroll: Tabel Payroll Karyawan (Nama, Divisi, Gaji Pokok, Tanggal Berlaku) dan Tabel Komponen Payroll (Tunjangan, Potongan, Periode, Nominal). Fitur: Tambah Komponen, Hapus Komponen',
                'Tab PPh 21: Metode Perhitungan Otomatis (KelolaHR - Ambil data dari Payroll, Isi status pernikahan, anak, dan tunjangan PPh, Klik Hitung Otomatis → Simpan) dan Manual (Input Nominal - Input Gaji, Tunjangan, dan Nominal PPh langsung). Tabel Ringkasan: Info Payroll (Gaji Pokok, Tunjangan, Tanggal), Komponen Payroll, Riwayat Perubahan PPh',
                'Tab Mutasi Karyawan: Catatan riwayat mutasi jabatan/divisi/cabang. Tombol Tambah Mutasi dengan Input: Cabang, Lokasi, Divisi, Sub Divisi, Jabatan, Tipe Mutasi, Tanggal, File Dokumen',
                'Tab Kontrak Kerja: Menampilkan dan menambah riwayat kontrak kerja. Tombol Tambah Kontrak dengan Input: Kode Kontrak, Nomor, Tanggal Mulai/Selesai, Jenis Kontrak, File',
                'Tab History Pelatihan: Riwayat training/pelatihan yang pernah diikuti. Tombol Detail: Lihat rincian pelatihan',
                'Tab Jadwal Aktif: Informasi shift kerja dan penugasan. Tombol Tambah Jadwal Aktif dengan Input: Pilih Jadwal & Tanggal, Jam Masuk, Jam Keluar, Break Time, Toleransi'
            ]
        ]
    ]
])

        <!-- Fitur Tambahan -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 5,
            'title' => 'Fitur Tambahan',
            'steps' => [
                'Edit: Mengubah data diri karyawan',
                'Reset UUID: Mereset device login karyawan',
                'Reset Password: Mengirim email reset password ke alamat email perusahaan karyawan'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Manajemen Karyawan',
                'imageSrc' => 'images/kb/manajemen-karyawan/dashboard-karyawan.png',
                'imageAlt' => 'Dashboard Manajemen Karyawan',
                'description' => 'Tampilan daftar karyawan dengan fitur pencarian, show entries, dan tombol aksi'
            ])
            
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Form Tambah Karyawan',
                'imageSrc' => 'images/kb/manajemen-karyawan/form-tambah-karyawan.png',
                'imageAlt' => 'Form Tambah Karyawan',
                'description' => 'Form lengkap untuk menambah karyawan baru dengan berbagai section data'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Detail Data Karyawan',
                'imageSrc' => 'images/kb/manajemen-karyawan/detail-karyawan.png',
                'imageAlt' => 'Detail Data Karyawan',
                'description' => 'Halaman detail dengan multiple tab untuk informasi lengkap karyawan'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Menu Aksi Karyawan',
                'imageSrc' => 'images/kb/manajemen-karyawan/menu-aksi.png',
                'imageAlt' => 'Menu Aksi Karyawan',
                'description' => 'Tombol aksi untuk detail, edit, reset password, dan reset UUID'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan fitur pencarian dan filter untuk mempercepat navigasi</li>
            <li>• Pastikan pengisian data dilakukan secara lengkap agar integrasi ke modul lain berjalan optimal</li>
            <li>• Cek kembali sebelum menyimpan data, terutama informasi penting seperti kontrak, payroll, dan BPJS</li>
            <li>• Manfaatkan berbagai tab pada halaman detail untuk mengelola data karyawan secara komprehensif</li>
        </ul>
        
        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kendala atau pertanyaan teknis terkait fitur Manajemen Karyawan, hubungi:<br>
                • Admin HR di perusahaan Anda<br>
                • Atau Tim Support KelolaHR
            </p>
        </div>
    </div>
@endsection
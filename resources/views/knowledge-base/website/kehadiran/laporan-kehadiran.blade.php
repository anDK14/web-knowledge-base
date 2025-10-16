@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.website.[partials].card', [
                'number' => 1,
                'title' => 'Rekap Data Kehadiran Karyawan',
                'description' => 'Menampilkan data kehadiran harian, mingguan, dan bulanan seluruh karyawan perusahaan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 2,
                'title' => 'Analisis Kehadiran Real-Time dan Historis',
                'description' => 'Memantau aktivitas kehadiran secara langsung maupun berdasarkan periode tertentu.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 3,
                'title' => 'Filter Laporan Berdasarkan Periode dan Cabang',
                'description' => 'Menyaring data kehadiran berdasarkan tanggal, bulan, tahun, atau lokasi kerja karyawan.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 4,
                'title' => 'Visualisasi Data Kehadiran',
                'description' => 'Menyajikan data absensi dalam bentuk tabel dan grafik untuk mempermudah analisis.'
            ])

            @include('knowledge-base.website.[partials].card', [
                'number' => 5,
                'title' => 'Unduh Laporan Kehadiran',
                'description' => 'Mengunduh data laporan absensi dalam format tertentu sesuai dengan hasil filter yang diterapkan.'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 1,
            'title' => 'Akses Menu Laporan Absensi',
            'steps' => [
                'Pada halaman utama (Home Page), klik ikon menu di pojok kiri atas platform.',
                'Sidebar akan muncul di sisi kiri layar.',
                'Klik kolom pencarian, lalu ketik: “Laporan Absensi”.',
                'Pilih hasil pencarian yang muncul untuk masuk ke halaman Laporan Absensi.',
                'Atau, buka Modul Kehadiran di sidebar, lalu pilih menu Laporan Absensi dari daftar yang tersedia.'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 2,
            'title' => 'Tampilan Dashboard Laporan Absensi',
            'steps' => [
                'Halaman Laporan Absensi menampilkan data kehadiran karyawan lengkap dengan opsi filter dan tabel rekap absensi.',
                'Dashboard ini memudahkan Anda dalam memantau dan menganalisis tingkat kehadiran karyawan berdasarkan periode tertentu.'
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 3,
            'title' => 'Mencari dan Menampilkan Laporan Absensi',
            'steps' => [
                'Klik kolom Masukkan Periode Absensi, lalu pilih bulan dan tahun laporan yang ingin ditampilkan.',
                'Klik kolom Masukkan Tanggal Mulai, lalu pilih tanggal awal periode absensi.',
                'Klik kolom Masukkan Tanggal Selesai, lalu pilih tanggal akhir periode absensi.',
                'Klik Semua pada pilihan Cabang, kemudian pilih cabang yang ingin ditampilkan datanya.',
                'Setelah semua filter diisi, klik tombol Filter untuk menampilkan data laporan sesuai kriteria yang telah dipilih.',
                'Data kehadiran karyawan akan muncul dalam tabel laporan sesuai periode dan cabang yang telah ditentukan.'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.website.[partials].step-guide', [
            'number' => 4,
            'title' => 'Mengunduh Data Laporan Absensi',
            'steps' => [
                'Setelah data laporan tampil, klik tombol Download yang berada di bagian atas atau bawah tabel laporan.',
                'Sistem akan mengunduh data absensi berdasarkan filter yang telah Anda tentukan (periode, tanggal, dan cabang).',
                'File laporan dapat digunakan untuk kebutuhan analisis lanjutan, dokumentasi, atau laporan manajemen.'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Dashboard Laporan Absensi',
                'imageSrc' => 'images/kb/laporan-absensi/dashboard-laporan-absensi.png',
                'imageAlt' => 'Dashboard Laporan Absensi',
                'description' => 'Menampilkan tabel dan grafik kehadiran berdasarkan periode serta filter cabang.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Filter Data Absensi',
                'imageSrc' => 'images/kb/laporan-absensi/filter-data-absensi.png',
                'imageAlt' => 'Filter Data Absensi',
                'description' => 'Opsi input periode, tanggal mulai–selesai, dan pilihan cabang yang akan ditampilkan.'
            ])

            @include('knowledge-base.website.[partials].image-showcase', [
                'title' => 'Tabel Rekap Absensi',
                'imageSrc' => 'images/kb/laporan-absensi/tabel-rekap-absensi.png',
                'imageAlt' => 'Tabel Rekap Absensi',
                'description' => 'Memuat data absensi karyawan secara detail, termasuk kehadiran, izin, cuti, dan keterlambatan.'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Gunakan filter periode untuk membatasi rentang waktu laporan agar hasil analisis lebih fokus.</li>
            <li>• Pastikan memilih cabang yang sesuai untuk menampilkan data absensi spesifik per lokasi.</li>
            <li>• Unduh laporan secara berkala agar data historis tetap terdokumentasi dengan baik.</li>
            <li>• Data laporan ini dapat dijadikan acuan dalam evaluasi disiplin kehadiran karyawan dan perhitungan kinerja.</li>
        </ul>

        <div class="mt-4 pt-4 border-t border-blue-200">
            <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
            <p class="text-blue-700 text-sm">
                Jika Anda mengalami kendala dalam penggunaan fitur Laporan Absensi, silakan hubungi tim HR atau admin sistem perusahaan Anda untuk mendapatkan bantuan lebih lanjut.
            </p>
        </div>
    </div>
@endsection

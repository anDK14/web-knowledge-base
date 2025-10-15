@extends('knowledge-base.mobile.feature-base')

@section('fitur-utama')
    <div class="space-y-6">
        <div class="grid gap-4">
            @include('knowledge-base.mobile.[partials].card', [
                'number' => 1,
                'title' => 'Rekam Kehadiran',
                'description' => 'Merekam aktivitas kehadiran karyawan secara real-time dengan sistem check-in'
            ])
            
            @include('knowledge-base.mobile.[partials].card', [
                'number' => 2,
                'title' => 'Verifikasi Lokasi',
                'description' => 'Sistem dapat menandai dan memverifikasi lokasi check-in karyawan'
            ])
            
            @include('knowledge-base.mobile.[partials].card', [
                'number' => 3,
                'title' => 'Foto Selfie Identifikasi',
                'description' => 'Fitur pengambilan foto selfie untuk identifikasi wajah saat check-in'
            ])
            
            @include('knowledge-base.mobile.[partials].card', [
                'number' => 4,
                'title' => 'Validasi Jadwal Kerja',
                'description' => 'Sistem memvalidasi check-in berdasarkan jadwal kerja yang telah ditentukan'
            ])
            
            @include('knowledge-base.mobile.[partials].card', [
                'number' => 5,
                'title' => 'Konfirmasi Check-in Berhasil',
                'description' => 'Notifikasi dan tampilan konfirmasi ketika check-in berhasil dilakukan'
            ])
        </div>
    </div>
@endsection

@section('panduan-langkah')
    <div class="space-y-8">
        <!-- Langkah 1 -->
        @include('knowledge-base.mobile.[partials].step-guide', [
            'number' => 1,
            'title' => 'Persiapan Check-in',
            'steps' => [
                'Pada halaman Beranda, pastikan Anda memiliki jadwal kerja',
                'Pastikan waktu saat ini sudah memasuki jadwal kerja yang ditentukan',
                'Pastikan koneksi internet stabil untuk proses check-in'
            ]
        ])

        <!-- Langkah 2 -->
        @include('knowledge-base.mobile.[partials].step-guide', [
            'number' => 2,
            'title' => 'Memulai Check-in',
            'steps' => [
                'Klik tombol "Check in" atau "Diluar Jadwal" pada halaman beranda',
                'Tombol akan tersedia sesuai dengan jadwal kerja Anda',
                'Sistem akan membuka halaman check-in secara otomatis'
            ]
        ])

        <!-- Langkah 3 -->
        @include('knowledge-base.mobile.[partials].step-guide', [
            'number' => 3,
            'title' => 'Halaman Check-in',
            'steps' => [
                'Akan muncul halaman Check-in dengan berbagai alat yang perlu diisi',
                'Lokasi Anda: Fitur untuk menandai lokasi yang dapat disesuaikan dengan lokasi saat ini',
                'Ambil Foto: Fitur check-in dengan mengambil foto selfie di tempat yang telah ditentukan'
            ]
        ])

        <!-- Langkah 4 -->
        @include('knowledge-base.mobile.[partials].step-guide', [
            'number' => 4,
            'title' => 'Memperbarui Lokasi',
            'steps' => [
                'Klik tombol "Perbarui Lokasi" untuk mengubah lokasi jika tidak sesuai',
                'Tombol dapat ditekan berulang kali hingga posisi sesuai dengan titik tempat bekerja',
                'Pastikan lokasi yang terdeteksi sesuai dengan area kerja yang seharusnya'
            ]
        ])

        <!-- Langkah 5 -->
        @include('knowledge-base.mobile.[partials].step-guide', [
            'number' => 5,
            'title' => 'Pengambilan Foto Selfie',
            'steps' => [
                'Klik tombol "Ambil Foto" untuk melakukan selfie identifikasi',
                'Pastikan Anda memberikan izin akses kamera ketika diminta',
                'Siapkan diri untuk pengambilan foto wajah'
            ]
        ])

        <!-- Langkah 6 -->
        @include('knowledge-base.mobile.[partials].step-guide', [
            'number' => 6,
            'title' => 'Proses Foto Selfie',
            'steps' => [
                'Pastikan wajah berada di dalam lingkaran yang disediakan',
                'Wajah harus terlihat jelas dan tidak tertutup di depan kamera',
                'Klik tombol "Kamera" untuk menyimpan foto selfie',
                'Tombol di sebelah kanan dan kiri ikon Kamera berfungsi untuk mengganti antara kamera depan dan belakang'
            ]
        ])

        <!-- Langkah 7 -->
        @include('knowledge-base.mobile.[partials].step-guide', [
            'number' => 7,
            'title' => 'Konfirmasi Data Check-in',
            'steps' => [
                'Tampilan akan kembali ke halaman Check-in',
                'Data lokasi dan foto selfie yang terinput akan muncul pada halaman',
                'Pastikan foto selfie terlihat jelas karena mempengaruhi kevalidan data check-in',
                'Klik tombol "Check In" untuk menyelesaikan proses'
            ]
        ])

        <!-- Langkah 8 -->
        @include('knowledge-base.mobile.[partials].step-guide', [
            'number' => 8,
            'title' => 'Konfirmasi Berhasil',
            'steps' => [
                'Jika check-in berhasil, akan muncul tampilan konfirmasi',
                'Pastikan tampilan konfirmasi sudah muncul setelah check-in',
                'Jika belum muncul, periksa jaringan internet secara berkala',
                'Simpan bukti check-in yang berhasil'
            ]
        ])

        <!-- Langkah 9 -->
        @include('knowledge-base.mobile.[partials].step-guide', [
            'number' => 9,
            'title' => 'Tampilan Setelah Check-in',
            'steps' => [
                'Tampilan akan menampilkan aktivitas terbaru setelah check-in berhasil',
                'Waktu check-in akan otomatis terupdate sesuai jam check-in Anda',
                'Status kehadiran akan berubah menjadi "Checked In"',
                'Data kehadiran tersimpan dalam sistem dan dapat dilihat di riwayat absensi'
            ]
        ])
    </div>
@endsection

@section('contoh-tampilan')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @include('knowledge-base.mobile.[partials].image-showcase', [
                'title' => 'Tombol Check-in di Beranda',
                'imageSrc' => 'images/kb/check-in/tombol-checkin.png',
                'imageAlt' => 'Tombol Check-in di Halaman Beranda',
                'description' => 'Tampilan tombol check-in yang tersedia sesuai jadwal kerja'
            ])
            
            @include('knowledge-base.mobile.[partials].image-showcase', [
                'title' => 'Halaman Check-in',
                'imageSrc' => 'images/kb/check-in/halaman-checkin.png',
                'imageAlt' => 'Halaman Form Check-in',
                'description' => 'Form check-in dengan fitur lokasi dan pengambilan foto selfie'
            ])

            @include('knowledge-base.mobile.[partials].image-showcase', [
                'title' => 'Pengambilan Foto Selfie',
                'imageSrc' => 'images/kb/check-in/foto-selfie.png',
                'imageAlt' => 'Interface Pengambilan Foto Selfie',
                'description' => 'Tampilan pengambilan foto selfie dengan panduan lingkaran wajah'
            ])

            @include('knowledge-base.mobile.[partials].image-showcase', [
                'title' => 'Konfirmasi Check-in Berhasil',
                'imageSrc' => 'images/kb/check-in/konfirmasi-berhasil.png',
                'imageAlt' => 'Konfirmasi Check-in Berhasil',
                'description' => 'Tampilan konfirmasi ketika check-in berhasil dilakukan'
            ])
        </div>
    </div>
@endsection

@section('tip-box')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="font-semibold text-blue-800 mb-2">Tips Penting Check-in:</h4>
        <ul class="text-blue-700 space-y-1 text-sm">
            <li>• Pastikan jadwal kerja sudah sesuai sebelum melakukan check-in</li>
            <li>• Periksa koneksi internet sebelum memulai proses check-in</li>
            <li>• Pastikan wajah terlihat jelas dan tidak tertutup saat foto selfie</li>
            <li>• Verifikasi lokasi bekerja sebelum menyelesaikan check-in</li>
            <li>• Simpan bukti check-in untuk referensi jika diperlukan</li>
            <li>• Jika mengalami kendala, periksa jaringan dan coba lagi</li>
            <li>• Pastikan baterai device cukup untuk menyelesaikan proses check-in</li>
        </ul>
    </div>
@endsection
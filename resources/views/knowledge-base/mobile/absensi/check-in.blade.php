@extends('knowledge-base.mobile.feature-base')

@section('fitur-utama')
    <h3>Fitur Check-In</h3>
    <ul>
        <li><strong>Check-In Otomatis</strong>: Sistem mendeteksi lokasi dan waktu secara otomatis</li>
        <li><strong>GPS Tracking</strong>: Pencatatan lokasi saat check-in dengan akurasi tinggi</li>
        <li><strong>Selfie Verification</strong>: Validasi kehadiran dengan foto selfie</li>
        <li><strong>Notifikasi Real-time</strong>: Konfirmasi check-in berhasil</li>
        <li><strong>Riwayat Kehadiran</strong>: Akses cepat ke history check-in</li>
    </ul>
    
    <div class="bg-blue-50 p-4 rounded-lg mt-4">
        <p class="text-sm text-blue-800">
            <strong>Catatan:</strong> Pastikan GPS dan kamera aktif untuk pengalaman check-in yang optimal.
        </p>
    </div>
@endsection

@section('panduan-langkah')
    <h3>Langkah-langkah Check-In</h3>
    
    <h4>1. Persiapan Sebelum Check-In</h4>
    <ol>
        <li>Pastikan koneksi internet stabil</li>
        <li>Aktifkan GPS/lokasi di smartphone</li>
        <li>Buka aplikasi KeloHR Mobile</li>
        <li>Login dengan akun Anda</li>
    </ol>

    <h4>2. Proses Check-In</h4>
    <ol>
        <li>Tap tombol "Check-In" di dashboard utama</li>
        <li>Tunggu sistem mendeteksi lokasi Anda</li>
        <li>Ambil foto selfie ketika diminta</li>
        <li>Tap "Konfirmasi Check-In"</li>
        <li>Tunggu notifikasi berhasil</li>
    </ol>

    <h4>3. Setelah Check-In</h4>
    <ol>
        <li>Periksa notifikasi konfirmasi</li>
        <li>Catat waktu check-in untuk referensi</li>
        <li>Lanjutkan aktivitas kerja Anda</li>
    </ol>
@endsection

@section('contoh-tampilan')
    <h3>Contoh Tampilan Aplikasi</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
        <div>
            <h4 class="font-semibold mb-2">Dashboard Check-In</h4>
            <div class="bg-gray-100 p-4 rounded-lg border">
                <p class="text-sm text-gray-600 text-center">
                    [Gambar: Tampilan dashboard dengan tombol check-in besar]
                </p>
            </div>
        </div>
        <div>
            <h4 class="font-semibold mb-2">Form Selfie Check-In</h4>
            <div class="bg-gray-100 p-4 rounded-lg border">
                <p class="text-sm text-gray-600 text-center">
                    [Gambar: Tampilan kamera untuk selfie verification]
                </p>
            </div>
        </div>
    </div>

    <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
        <p class="text-sm text-green-800">
            <strong>Tips:</strong> Lakukan check-in dalam radius yang ditentukan perusahaan untuk menghindari status terlambat.
        </p>
    </div>
@endsection
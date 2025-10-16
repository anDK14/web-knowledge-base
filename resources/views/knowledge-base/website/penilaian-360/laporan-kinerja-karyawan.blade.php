@extends('knowledge-base.website.submodule-base')

@section('fitur-utama')
<div class="space-y-6">
    <div class="grid gap-4">

        @include('knowledge-base.website.[partials].card', [
            'number' => 1,
            'title' => 'Analisis Hasil Penilaian Kinerja',
            'description' => 'Dashboard Laporan Kinerja Karyawan berfungsi sebagai pusat analisis hasil penilaian kinerja 360°. Tools ini memungkinkan perusahaan untuk meninjau dan membandingkan hasil evaluasi karyawan secara menyeluruh dari berbagai perspektif — atasan, rekan kerja, bawahan, dan penilaian diri sendiri (self-assessment).'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 2,
            'title' => 'Evaluasi Menyeluruh dan Transparan',
            'description' => 'Dengan menggabungkan berbagai sumber penilaian, dashboard ini membantu perusahaan memperoleh gambaran yang objektif tentang performa, kompetensi, dan potensi pengembangan setiap karyawan.'
        ])

        @include('knowledge-base.website.[partials].card', [
            'number' => 3,
            'title' => 'Dukungan Pengambilan Keputusan HR',
            'description' => 'Hasil laporan dapat dijadikan acuan oleh HR dan pimpinan dalam menyusun strategi pengembangan SDM, pelatihan, promosi jabatan, maupun program peningkatan kinerja individu maupun tim.'
        ])

    </div>
</div>
@endsection

@section('panduan-langkah')
<div class="space-y-8">

    {{-- Langkah 1 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 1,
        'title' => 'Akses Menu Laporan Kinerja Karyawan',
        'steps' => [
            'Dari Home Page, klik ikon menu di pojok kiri atas platform untuk menampilkan Sidebar.',
            'Klik tombol pencarian dan ketik “Laporan Kinerja Karyawan”.',
            'Klik hasil pencarian yang muncul untuk membuka Dashboard Laporan Kinerja Karyawan.',
            'Alternatif lain, buka melalui Modul Penilaian 360, kemudian pilih Laporan Kinerja Karyawan dari daftar menu.'
        ]
    ])

    {{-- Langkah 2 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 2,
        'title' => 'Tampilan Dashboard',
        'steps' => [
            'Pada halaman Laporan Kinerja Karyawan, pengguna akan melihat tampilan utama berupa tabel laporan hasil penilaian kinerja.',
            [
                'main' => 'Fitur Pendukung pada Dashboard:',
                'sub' => [
                    'Show Entries: Menentukan jumlah data yang ingin ditampilkan (10/25/50/All).',
                    'Search: Memudahkan pencarian data cabang atau karyawan berdasarkan kata kunci tertentu.'
                ]
            ]
        ]
    ])

    {{-- Langkah 3 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 3,
        'title' => 'Melihat Detail Laporan Kinerja',
        'steps' => [
            'Pada tabel Laporan Kinerja Karyawan, klik tombol Aksi (⋮) di sisi kanan setiap baris data.',
            'Pilih tombol Detail untuk menampilkan informasi lengkap hasil penilaian karyawan yang dipilih.',
            [
                'main' => 'Sistem akan menampilkan Page Detail Data Penilaian Total Measurement, yang berisi:',
                'sub' => [
                    'Persentase Total Performance: Nilai total kinerja karyawan berdasarkan seluruh aspek penilaian.',
                    'Tabel Data Penilaian Berdasarkan Asesmen: Menampilkan detail hasil dari tiap sumber penilai (atasan, rekan, bawahan, dan diri sendiri).'
                ]
            ]
        ]
    ])

    {{-- Langkah 4 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 4,
        'title' => 'Melihat dan Mengunduh Detail Penilaian',
        'steps' => [
            'Klik tombol Detail (🔍) pada tabel Data Penilaian Berdasarkan Asesmen untuk melihat rincian setiap aspek penilaian.',
            'Klik tombol Unduh (⬇️) untuk mengunduh dan menyimpan laporan dalam format PDF.',
            'Pada bagian bawah Tabel Total Measurement, terdapat tabel Standard Score sebagai acuan interpretasi hasil kinerja (misalnya: Sangat Baik, Baik, Cukup, atau Perlu Perbaikan).'
        ]
    ])

    {{-- Langkah 5 --}}
    @include('knowledge-base.website.[partials].step-guide', [
        'number' => 5,
        'title' => 'Menambahkan Catatan Penilaian',
        'steps' => [
            'Klik tombol Tambah Catatan (📝) di bagian bawah halaman Detail Penilaian untuk menambahkan komentar atau catatan tambahan terkait hasil penilaian karyawan.',
            'Catatan ini dapat berisi rekomendasi perbaikan, umpan balik tambahan, atau rencana pengembangan karyawan.'
        ]
    ])

</div>
@endsection

@section('contoh-tampilan')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Dashboard Laporan Kinerja Karyawan',
            'imageSrc' => 'images/kb/report-360/performance-dashboard.png',
            'imageAlt' => 'Dashboard Laporan Kinerja Karyawan',
            'description' => 'Menampilkan tabel hasil evaluasi kinerja karyawan berdasarkan hasil penilaian 360°.'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Detail Data Penilaian Total Measurement',
            'imageSrc' => 'images/kb/report-360/detail-measurement.png',
            'imageAlt' => 'Detail Data Penilaian Total Measurement',
            'description' => 'Menampilkan nilai total performa dan hasil penilaian dari berbagai sumber (atasan, rekan, bawahan, diri sendiri).'
        ])

        @include('knowledge-base.website.[partials].image-showcase', [
            'title' => 'Tabel Standard Score',
            'imageSrc' => 'images/kb/report-360/standard-score.png',
            'imageAlt' => 'Tabel Standard Score',
            'description' => 'Menampilkan acuan nilai kinerja seperti Sangat Baik, Baik, Cukup, dan Perlu Perbaikan.'
        ])

    </div>
</div>
@endsection

@section('tip-box')
<div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="font-semibold text-blue-800 mb-2">Tips Penggunaan:</h4>
    <ul class="text-blue-700 space-y-1 text-sm">
        <li>• Gunakan fitur Detail Penilaian untuk memahami kekuatan dan area pengembangan setiap karyawan.</li>
        <li>• Unduh laporan dalam format PDF sebagai dokumentasi resmi hasil evaluasi kinerja tahunan atau periode tertentu.</li>
        <li>• Jadikan Standard Score sebagai pedoman dalam proses promosi, pelatihan, atau pengambilan keputusan HR lainnya.</li>
    </ul>

    <div class="mt-4 pt-4 border-t border-blue-200">
        <h4 class="font-semibold text-blue-800 mb-2">Kontak Bantuan:</h4>
        <p class="text-blue-700 text-sm">
            Jika mengalami kendala dalam mengakses atau menampilkan data pada Dashboard Laporan Kinerja Karyawan, hubungi Tim HR Development atau Administrator Modul Penilaian 360° untuk mendapatkan panduan lebih lanjut.
        </p>
    </div>
</div>
@endsection

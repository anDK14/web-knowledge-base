<?php

namespace App\Services;

class SlugService
{
    // Mapping nama module ke slug
    private $moduleSlugMap = [
        'Modul Master Data' => 'master-data',
        'Modul Kehadiran' => 'kehadiran',
        'Modul Pemberitahuan' => 'pemberitahuan',
        'Modul Payroll' => 'payroll',
        'Modul Inventory' => 'inventory',
        'Modul Surat' => 'surat',
        'Modul Manpower' => 'manpower',
        'Modul Pelanggaran' => 'pelanggaran',
        'Modul Task' => 'task',
        'Modul Logbook' => 'logbook',
        'Modul Penilaian 360' => 'penilaian-360',
        'Modul Pengaturan' => 'pengaturan'
    ];

    // Mapping nama submodule ke slug
    private $submoduleSlugMap = [
        // Master Data
        'Manajemen Lokasi' => 'manajemen-lokasi',
        'Manajemen Cabang' => 'manajemen-cabang',
        'Manajemen Divisi' => 'manajemen-divisi',
        'Manajemen Jabatan' => 'manajemen-jabatan',
        'Manajemen Karyawan' => 'manajemen-karyawan',
        
        // Kehadiran
        'Hari Kerja Bulanan' => 'hari-kerja-bulanan',
        'Manajemen Jadwal' => 'manajemen-jadwal',
        'Assignment Jadwal' => 'assignment-jadwal',
        'Manajemen Koreksi Kehadiran' => 'koreksi-kehadiran',
        'Manajemen Cuti Alasan Penting' => 'cuti-alasan-penting',
        'Manajemen Leave' => 'leave',
        'Manajemen Lembur' => 'lembur',
        'Laporan Kehadiran' => 'laporan-kehadiran',
        'Perjalanan Dinas' => 'perjalanan-dinas',
        
        // Pemberitahuan
        'Manajemen Pengumuman' => 'manajemen-pengumuman',
        
        // Payroll
        'Manajemen Reimbursement' => 'manajemen-reimbursement',
        'Manajemen Bonus' => 'manajemen-bonus',
        'Manajemen THR' => 'manajemen-thr',
        'Manajemen Kategori Bonus' => 'manajemen-kategori-bonus',
        'Laporan Payroll' => 'laporan-payroll',
        
        // Inventory
        'Master Jenis Inventori' => 'master-jenis-inventori',
        'Manajemen Inventori' => 'manajemen-inventori',
        'Manajemen Handover Inventori' => 'manajemen-handover-inventori',
        
        // Surat
        'Manajemen Master Surat' => 'manajemen-master-surat',
        'Manajemen Surat' => 'manajemen-surat',
        
        // Manpower
        'Manajemen Tahapan Hire' => 'manajemen-tahapan-hire',
        'Manajemen Manpower Planning' => 'manajemen-manpower-planning',
        'Manajemen Pelatihan' => 'manajemen-pelatihan',
        
        // Pelanggaran
        'Master Jenis Pelanggaran' => 'master-jenis-pelanggaran',
        'Manajemen Pelanggaran' => 'manajemen-pelanggaran',
        
        // Task
        'Manajemen Tugas' => 'manajemen-tugas',
        
        // Logbook
        'Manajemen Indikator Kuantitas' => 'manajemen-indikator-kuantitas',
        'Manajemen Logbook' => 'manajemen-logbook',
        'Validasi Logbook' => 'validasi-logbook',
        'Laporan Logbook Karyawan' => 'laporan-logbook-karyawan',
        
        // Penilaian 360
        'Manajemen Core Competency' => 'manajemen-core-competency',
        'Manajemen Role Competency' => 'manajemen-role-competency',
        'Manajemen Kompetensi Teknis' => 'manajemen-kompetensi-teknis',
        'Penilaian 360°' => 'penilaian-360',
        'Assign Penilaian 360°' => 'assign-penilaian-360',
        'Laporan Kinerja Karyawan' => 'laporan-kinerja-karyawan',
        
        // Pengaturan
        'Manajemen Role' => 'manajemen-role',
        'Setting Absen' => 'setting-absen',
        'Setting Payroll' => 'setting-payroll',
        'Setting BPJS' => 'setting-bpjs',
        'Setting Indeks Penilaian' => 'setting-indeks-penilaian',
        'Setting Fitur Rekan Kerja' => 'setting-fitur-rekan-kerja'
    ];

    // Mapping nama mobile module ke slug
    private $mobileModuleSlugMap = [
        'Absensi' => 'absensi',
        'Koreksi Kehadiran' => 'koreksi-kehadiran',
        'Lembur' => 'lembur',
        'Pengajuan Perizinan' => 'pengajuan-perizinan',
        'Fitur Lainnya' => 'fitur-lainnya',
        'Menu Pengaturan' => 'menu-pengaturan'
    ];

    // Mapping nama mobile feature ke slug
    private $mobileFeatureSlugMap = [
        // Absensi
        'Check In' => 'check-in',
        'Check Out' => 'check-out',
        
        // Koreksi Kehadiran
        'Koreksi Kehadiran' => 'koreksi-kehadiran',
        
        // Lembur
        'Pengajuan Form Lembur' => 'pengajuan-form-lembur',
        'Check In dan Check Out Lembur Sebelum Jadwal Kerja' => 'check-in-dan-check-out-lembur-sebelum-jadwal-kerja',
        'Check In dan Check Out Lembur Setelah Jadwal Kerja' => 'check-in-dan-check-out-lembur-setelah-Jadwal-kerja',
        
        // Pengajuan Perizinan
        'Pengajuan Perizinan' => 'pengajuan-perizinan',
        
        // Fitur Lainnya
        'Fitur Rekan Kerja' => 'fitur-rekan-kerja',
        'Fitur Perjanjian Kerja' => 'fitur-perjanjian-kerja',
        'Fitur Slip Gaji' => 'fitur-slip-gaji',
        'Fitur Reimbursement' => 'fitur-reimbursement',
        'Fitur Aset Dibawa' => 'fitur-aset-dibawa',
        'Fitur Permintaan Surat' => 'fitur-permintaan-surat',
        'Fitur Kompensasi & Benefit' => 'fitur-kompensasi-benefit',
        'Fitur Pelatihan' => 'fitur-pelatihan',
        'Fitur Pelanggaran' => 'fitur-pelanggaran',
        
        // Menu Pengaturan
        'Login Biometrik' => 'login-biometrik',
        'Alarm / Pengingat Jadwal Kerja' => 'alarm-pengingat-jadwal-kerja',
        'Ganti Kata Sandi' => 'ganti-kata-sandi',
        'Pilih Bahasa Aplikasi' => 'pilih-bahasa'
    ];

    // ============================ METHOD GETTER SLUG ============================

    /**
     * Dapatkan slug untuk module website
     */
    public function getModuleSlug($moduleName)
    {
        return $this->moduleSlugMap[$moduleName] ?? $this->generateSlug($moduleName);
    }

    /**
     * Dapatkan slug untuk submodule website
     */
    public function getSubmoduleSlug($submoduleName)
    {
        return $this->submoduleSlugMap[$submoduleName] ?? $this->generateSlug($submoduleName);
    }

    /**
     * Dapatkan slug untuk mobile module
     */
    public function getMobileModuleSlug($moduleName)
    {
        return $this->mobileModuleSlugMap[$moduleName] ?? $this->generateSlug($moduleName);
    }

    /**
     * Dapatkan slug untuk mobile feature
     */
    public function getMobileFeatureSlug($featureName)
    {
        return $this->mobileFeatureSlugMap[$featureName] ?? $this->generateSlug($featureName);
    }

    // ============================ METHOD GETTER NAME ============================

    /**
     * Dapatkan nama module dari slug
     */
    public function getModuleName($moduleSlug)
    {
        $reverseMap = array_flip($this->moduleSlugMap);
        return $reverseMap[$moduleSlug] ?? 'Modul ' . ucfirst(str_replace('-', ' ', $moduleSlug));
    }

    /**
     * Dapatkan nama mobile module dari slug
     */
    public function getMobileModuleName($moduleSlug)
    {
        $reverseMap = array_flip($this->mobileModuleSlugMap);
        return $reverseMap[$moduleSlug] ?? ucfirst(str_replace('-', ' ', $moduleSlug));
    }

    /**
     * Dapatkan nama submodule dari module slug dan submodule slug
     */
    public function getSubmoduleName($moduleSlug, $submoduleSlug)
    {
        $moduleSubmoduleMap = [
            'master-data' => [
                'manajemen-lokasi' => 'Manajemen Lokasi',
                'manajemen-cabang' => 'Manajemen Cabang', 
                'manajemen-divisi' => 'Manajemen Divisi',
                'manajemen-jabatan' => 'Manajemen Jabatan',
                'manajemen-karyawan' => 'Manajemen Karyawan'
            ],
            'kehadiran' => [
                'hari-kerja-bulanan' => 'Hari Kerja Bulanan',
                'manajemen-jadwal' => 'Manajemen Jadwal',
                'assignment-jadwal' => 'Assignment Jadwal',
                'koreksi-kehadiran' => 'Manajemen Koreksi Kehadiran',
                'cuti-alasan-penting' => 'Manajemen Cuti Alasan Penting',
                'leave' => 'Manajemen Leave',
                'lembur' => 'Manajemen Lembur',
                'laporan-kehadiran' => 'Laporan Kehadiran',
                'perjalanan-dinas' => 'Perjalanan Dinas'
            ],
            'pemberitahuan' => [
                'manajemen-pengumuman' => 'Manajemen Pengumuman'
            ],
            'payroll' => [
                'manajemen-reimbursement' => 'Manajemen Reimbursement',
                'manajemen-bonus' => 'Manajemen Bonus',
                'manajemen-thr' => 'Manajemen THR',
                'manajemen-kategori-bonus' => 'Manajemen Kategori Bonus',
                'laporan-payroll' => 'Laporan Payroll'
            ],
            'inventory' => [
                'master-jenis-inventori' => 'Master Jenis Inventori',
                'manajemen-inventori' => 'Manajemen Inventori',
                'manajemen-handover-inventori' => 'Manajemen Handover Inventori'
            ],
            'surat' => [
                'manajemen-master-surat' => 'Manajemen Master Surat',
                'manajemen-surat' => 'Manajemen Surat'
            ],
            'manpower' => [
                'manajemen-tahapan-hire' => 'Manajemen Tahapan Hire',
                'manajemen-manpower-planning' => 'Manajemen Manpower Planning',
                'manajemen-pelatihan' => 'Manajemen Pelatihan'
            ],
            'pelanggaran' => [
                'master-jenis-pelanggaran' => 'Master Jenis Pelanggaran',
                'manajemen-pelanggaran' => 'Manajemen Pelanggaran'
            ],
            'task' => [
                'manajemen-tugas' => 'Manajemen Tugas'
            ],
            'logbook' => [
                'manajemen-indikator-kuantitas' => 'Manajemen Indikator Kuantitas',
                'manajemen-logbook' => 'Manajemen Logbook',
                'validasi-logbook' => 'Validasi Logbook',
                'laporan-logbook-karyawan' => 'Laporan Logbook Karyawan'
            ],
            'penilaian-360' => [
                'manajemen-core-competency' => 'Manajemen Core Competency',
                'manajemen-role-competency' => 'Manajemen Role Competency',
                'manajemen-kompetensi-teknis' => 'Manajemen Kompetensi Teknis',
                'penilaian-360' => 'Penilaian 360°',
                'assign-penilaian-360' => 'Assign Penilaian 360°',
                'laporan-kinerja-karyawan' => 'Laporan Kinerja Karyawan'
            ],
            'pengaturan' => [
                'manajemen-role' => 'Manajemen Role',
                'setting-absen' => 'Setting Absen',
                'setting-payroll' => 'Setting Payroll',
                'setting-bpjs' => 'Setting BPJS',
                'setting-indeks-penilaian' => 'Setting Indeks Penilaian',
                'setting-fitur-rekan-kerja' => 'Setting Fitur Rekan Kerja'
            ]
        ];

        return $moduleSubmoduleMap[$moduleSlug][$submoduleSlug] ?? ucfirst(str_replace('-', ' ', $submoduleSlug));
    }

    /**
     * Dapatkan nama mobile feature dari module slug dan feature slug
     */
    public function getMobileFeatureName($moduleSlug, $featureSlug)
    {
        $moduleFeatureMap = [
            'absensi' => [
                'check-in' => 'Check In',
                'check-out' => 'Check Out'
            ],
            'koreksi-kehadiran' => [
                'koreksi-kehadiran' => 'Koreksi Kehadiran'
            ],
            'lembur' => [
                'pengajuan-form-lembur' => 'Pengajuan Form Lembur',
                'lembur-sebelum-jadwal' => 'Check In dan Check Out Lembur Sebelum Jadwal Kerja',
                'lembur-setelah-jadwal' => 'Check In dan Check Out Lembur Setelah Jadwal Kerja'
            ],
            'pengajuan-perizinan' => [
                'pengajuan-perizinan' => 'Pengajuan Perizinan'
            ],
            'fitur-lainnya' => [
                'rekan-kerja' => 'Fitur Rekan Kerja',
                'perjanjian-kerja' => 'Fitur Perjanjian Kerja',
                'slip-gaji' => 'Fitur Slip Gaji',
                'reimbursement' => 'Fitur Reimbursement',
                'aset-dibawa' => 'Fitur Aset Dibawa',
                'permintaan-surat' => 'Fitur Permintaan Surat',
                'kompensasi-benefit' => 'Fitur Kompensasi & Benefit',
                'pelatihan' => 'Fitur Pelatihan',
                'pelanggaran' => 'Fitur Pelanggaran'
            ],
            'menu-pengaturan' => [
                'login-biometrik' => 'Login Biometrik',
                'alarm-pengingat-jadwal-kerja' => 'Alarm / Pengingat Jadwal Kerja',
                'ganti-kata-sandi' => 'Ganti Kata Sandi',
                'pilih-bahasa' => 'Pilih Bahasa Aplikasi'
            ]
        ];

        return $moduleFeatureMap[$moduleSlug][$featureSlug] ?? ucfirst(str_replace('-', ' ', $featureSlug));
    }

    // ============================ METHOD PRIVATE ============================

    /**
     * Generate slug otomatis dari nama
     */
    private function generateSlug($name)
    {
        // Hapus prefix 'Modul ' dan ganti spasi dengan hyphen
        $cleanedName = str_replace('Modul ', '', $name);
        return strtolower(str_replace(' ', '-', $cleanedName));
    }
}
// app\Services\SlugService.php
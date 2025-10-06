<?php

namespace App\Services;

class SlugService
{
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

    public function getModuleSlug($moduleName)
    {
        return $this->moduleSlugMap[$moduleName] ?? $this->generateSlug($moduleName);
    }

    public function getSubmoduleSlug($submoduleName)
    {
        return $this->submoduleSlugMap[$submoduleName] ?? $this->generateSlug($submoduleName);
    }

    public function getModuleName($moduleSlug)
    {
        $reverseMap = array_flip($this->moduleSlugMap);
        return $reverseMap[$moduleSlug] ?? 'Modul ' . ucfirst(str_replace('-', ' ', $moduleSlug));
    }

    public function getSubmoduleName($moduleSlug, $submoduleSlug)
    {
        $moduleSubmoduleMap = [
            'master-data' => [
                'manajemen-lokasi'   => 'Manajemen Lokasi',
                'manajemen-cabang'   => 'Manajemen Cabang',
                'manajemen-divisi'   => 'Manajemen Divisi',
                'manajemen-karyawan' => 'Manajemen Karyawan',
                'manajemen-jabatan'  => 'Manajemen Jabatan'
            ],
            'kehadiran' => [
                'hari-kerja-bulanan' => 'Hari Kerja Bulanan',
                'manajemen-jadwal'   => 'Manajemen Jadwal',
                'assignment-jadwal'  => 'Assignment Jadwal',
                'koreksi-kehadiran'  => 'Manajemen Koreksi Kehadiran',
                'cuti-alasan-penting'=> 'Manajemen Cuti Alasan Penting',
                'leave'              => 'Manajemen Leave',
                'lembur'             => 'Manajemen Lembur',
                'laporan-kehadiran'  => 'Laporan Kehadiran',
                'perjalanan-dinas'   => 'Perjalanan Dinas'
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
            ]
            // Tambahkan mapping untuk module lainnya sesuai kebutuhan
        ];

        return $moduleSubmoduleMap[$moduleSlug][$submoduleSlug] ?? ucfirst(str_replace('-', ' ', $submoduleSlug));
    }

    private function generateSlug($name)
    {
        // Remove 'Modul ' prefix and replace spaces with hyphens
        $cleanedName = str_replace('Modul ', '', $name);
        return strtolower(str_replace(' ', '-', $cleanedName));
    }
}
// app/Services/SlugService.php
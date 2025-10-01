<?php
// app/Http/Controllers/KnowledgeBaseController.php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Submodule;
use Illuminate\Http\Request;

class KnowledgeBaseController extends Controller
{
    public function websiteIndex()
    {
        $modules = Module::all();
        return view('knowledge-base.website.index', compact('modules'));
    }

    public function moduleDetail($moduleSlug)
    {
        // Mapping slug ke nama modul
        $moduleMap = [
            'master-data' => 'Modul Master Data',
            'kehadiran' => 'Modul Kehadiran',
            'pemberitahuan' => 'Modul Pemberitahuan',
            'payroll' => 'Modul Payroll',
            'inventory' => 'Modul Inventory',
            'surat' => 'Modul Surat',
            'manpower' => 'Modul Manpower',
            'pelanggaran' => 'Modul Pelanggaran',
            'task' => 'Modul Task',
            'logbook' => 'Modul Logbook',
            'penilaian-360' => 'Modul Penilaian 360',
            'pengaturan' => 'Modul Pengaturan'
        ];

        $moduleName = $moduleMap[$moduleSlug] ?? 'Modul ' . ucfirst(str_replace('-', ' ', $moduleSlug));
        $module = Module::where('name', $moduleName)->first();

        if (!$module) {
            abort(404, 'Module not found');
        }

        $submodules = Submodule::where('module_id', $module->id)->get();

        return view('knowledge-base.website.module-detail', compact('module', 'submodules'));
    }

    public function submoduleDetail($moduleSlug, $submoduleSlug)
    {
        // Cari modul
        $moduleMap = [
            'master-data' => 'Modul Master Data',
            'kehadiran' => 'Modul Kehadiran',
            // ... tambahkan mapping lainnya
        ];

        $moduleName = $moduleMap[$moduleSlug] ?? 'Modul ' . ucfirst(str_replace('-', ' ', $moduleSlug));
        $module = Module::where('name', $moduleName)->first();

        if (!$module) {
            abort(404, 'Module not found');
        }

        // Cari submodul
        $submoduleMap = [
            'master-data' => [
                'manajemen-lokasi' => 'Manajemen Lokasi',
                'manajemen-cabang' => 'Manajemen Cabang',
                'manajemen-divisi' => 'Manajemen Divisi',
                'manajemen-karyawan' => 'Manajemen Karyawan',
                'manajemen-jabatan' => 'Manajemen Jabatan'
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
            ]
            // ... tambahkan mapping untuk modul lainnya
        ];

        $submoduleName = $submoduleMap[$moduleSlug][$submoduleSlug] ?? ucfirst(str_replace('-', ' ', $submoduleSlug));
        $submodule = Submodule::where('module_id', $module->id)
                            ->where('name', $submoduleName)
                            ->first();

        $viewPath = "knowledge-base.website.{$moduleSlug}.{$submoduleSlug}";

        if (!view()->exists($viewPath)) {
            abort(404, 'View not found');
        }

        return view($viewPath, compact('module', 'submodule'));
    }
}
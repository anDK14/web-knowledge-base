<?php

namespace App\Services;

class ModuleStyleService
{
    /**
     * Get module color for UI consistency
     */
    public function getModuleColor($moduleName)
    {
        $colorMap = [
            'Modul Master Data' => 'blue',
            'Modul Kehadiran' => 'green',
            'Modul Pemberitahuan' => 'purple',
            'Modul Payroll' => 'yellow',
            'Modul Inventory' => 'indigo',
            'Modul Surat' => 'red',
            'Modul Manpower' => 'orange',
            'Modul Pelanggaran' => 'pink',
            'Modul Task' => 'teal',
            'Modul Logbook' => 'cyan',
            'Modul Penilaian 360' => 'lime',
            'Modul Pengaturan' => 'gray'
        ];

        return $colorMap[$moduleName] ?? 'blue';
    }

    /**
     * Get module icon for UI consistency
     */
    public function getModuleIcon($moduleName)
    {
        $iconMap = [
            'Modul Master Data' => '📊',
            'Modul Kehadiran' => '⏰',
            'Modul Pemberitahuan' => '🔔',
            'Modul Payroll' => '💰',
            'Modul Inventory' => '📦',
            'Modul Surat' => '📄',
            'Modul Manpower' => '👥',
            'Modul Pelanggaran' => '⚠️',
            'Modul Task' => '✅',
            'Modul Logbook' => '📝',
            'Modul Penilaian 360' => '🔄',
            'Modul Pengaturan' => '⚙️'
        ];

        return $iconMap[$moduleName] ?? '📊';
    }

    /**
     * Get mobile module color for UI consistency
     */
    public function getMobileModuleColor($moduleName)
    {
        $colorMap = [
            'Absensi' => 'blue',
            'Koreksi Kehadiran' => 'green',
            'Lembur' => 'yellow',
            'Pengajuan Perizinan' => 'purple',
            'Fitur Lainnya' => 'indigo',
            'Menu Pengaturan' => 'gray'
        ];

        return $colorMap[$moduleName] ?? 'blue';
    }

    /**
     * Get mobile module icon for UI consistency
     */
    public function getMobileModuleIcon($moduleName)
    {
        $iconMap = [
            'Absensi' => '📱',
            'Koreksi Kehadiran' => '✏️',
            'Lembur' => '💼',
            'Pengajuan Perizinan' => '📋',
            'Fitur Lainnya' => '🔧',
            'Menu Pengaturan' => '⚙️'
        ];

        return $iconMap[$moduleName] ?? '📱';
    }

    /**
     * Get all module styles (color and icon) in one call
     */
    public function getModuleStyles($moduleName)
    {
        return [
            'color' => $this->getModuleColor($moduleName),
            'icon' => $this->getModuleIcon($moduleName)
        ];
    }

    /**
     * Get all mobile module styles (color and icon) in one call
     */
    public function getMobileModuleStyles($moduleName)
    {
        return [
            'color' => $this->getMobileModuleColor($moduleName),
            'icon' => $this->getMobileModuleIcon($moduleName)
        ];
    }
}
// app\Services\ModuleStyleService.php
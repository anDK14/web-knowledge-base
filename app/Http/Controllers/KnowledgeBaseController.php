<?php
// app/Http\Controllers\KnowledgeBaseController.php

namespace App\Http\Controllers;

use App\Services\SearchService;
use App\Services\SlugService;
use App\Repositories\ModuleRepository;
use App\Repositories\SubmoduleRepository;
use Illuminate\Http\Request;

class KnowledgeBaseController extends Controller
{
    protected $searchService;
    protected $slugService;
    protected $moduleRepo;
    protected $submoduleRepo;

    public function __construct(
        SearchService $searchService,
        SlugService $slugService,
        ModuleRepository $moduleRepo,
        SubmoduleRepository $submoduleRepo
    ) {
        $this->searchService = $searchService;
        $this->slugService = $slugService;
        $this->moduleRepo = $moduleRepo;
        $this->submoduleRepo = $submoduleRepo;
    }

    public function index()
    {
        $popularSubmodules = $this->submoduleRepo->getPopularSubmodules(3);
        
        // Process data dengan slug service dan mapping yang konsisten
        $processedSubmodules = $popularSubmodules->map(function($submodule) {
            return [
                'submodule' => $submodule,
                'module' => $submodule->module,
                'module_slug' => $this->slugService->getModuleSlug($submodule->module->name),
                'submodule_slug' => $this->slugService->getSubmoduleSlug($submodule->name),
                'color' => $this->getModuleColor($submodule->module->name),
                'icon' => $this->getModuleIcon($submodule->module->name)
            ];
        });

        // Fallback jika tidak ada data populer
        if ($processedSubmodules->isEmpty()) {
            $fallbackSubmodules = $this->submoduleRepo->getRandomSubmodules(3);
            $processedSubmodules = $fallbackSubmodules->map(function($submodule) {
                return [
                    'submodule' => $submodule,
                    'module' => $submodule->module,
                    'module_slug' => $this->slugService->getModuleSlug($submodule->module->name),
                    'submodule_slug' => $this->slugService->getSubmoduleSlug($submodule->name),
                    'color' => $this->getModuleColor($submodule->module->name),
                    'icon' => $this->getModuleIcon($submodule->module->name)
                ];
            });
        }

        return view('knowledge-base.index', compact('processedSubmodules'));
    }

    public function websiteIndex()
    {
        $modules = $this->moduleRepo->getAllModulesWithSubmodulesCount();
        
        // Process modules dengan data yang lengkap dan konsisten
        $processedModules = $modules->map(function($module) {
            return [
                'module' => $module,
                'slug' => $this->slugService->getModuleSlug($module->name),
                'icon' => $this->getModuleIcon($module->name),
                'color' => $this->getModuleColor($module->name),
                'display_name' => str_replace('Modul ', '', $module->name),
                'submodules_count' => $module->submodules_count
            ];
        });

        return view('knowledge-base.website.index', compact('processedModules'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $results = $this->searchService->searchSubmodules($query);
        return response()->json($results);
    }

    public function moduleDetail($moduleSlug)
    {
        $module = $this->moduleRepo->getModuleBySlug($moduleSlug);
        
        if (!$module) {
            abort(404, 'Module not found');
        }

        $submodules = $this->submoduleRepo->getSubmodulesByModule($module->id);
        
        // Process submodules untuk view yang konsisten
        $processedSubmodules = $submodules->map(function($submodule) use ($moduleSlug) {
            return [
                'submodule' => $submodule,
                'slug' => $this->slugService->getSubmoduleSlug($submodule->name),
                'color' => $this->getModuleColor($submodule->module->name),
                'icon' => $this->getModuleIcon($submodule->module->name)
            ];
        });

        return view('knowledge-base.website.module-detail', [
            'module' => $module,
            'processedSubmodules' => $processedSubmodules,
            'moduleSlug' => $moduleSlug
        ]);
    }

    public function submoduleDetail($moduleSlug, $submoduleSlug)
    {
        $module = $this->moduleRepo->getModuleBySlug($moduleSlug);
        
        if (!$module) {
            abort(404, 'Module not found');
        }

        $submodule = $this->submoduleRepo->getSubmoduleBySlug($module->id, $submoduleSlug);
        
        if (!$submodule) {
            abort(404, 'Submodule not found');
        }

        // Increment view count
        $this->submoduleRepo->incrementViewCount($submodule->id);

        $viewPath = "knowledge-base.website.{$moduleSlug}.{$submoduleSlug}";

        if (!view()->exists($viewPath)) {
            abort(404, 'View not found');
        }

        return view($viewPath, compact('module', 'submodule'));
    }

    /**
     * Get module color for UI consistency
     */
    private function getModuleColor($moduleName)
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
    private function getModuleIcon($moduleName)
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
}
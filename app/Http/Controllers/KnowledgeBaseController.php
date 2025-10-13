<?php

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
    // Get popular submodules (website) and mobile features
    $popularSubmodules = $this->submoduleRepo->getPopularSubmodules(4);
    $popularMobileFeatures = $this->submoduleRepo->getPopularMobileFeatures(4);
    
    // Process website submodules
    $processedSubmodules = $popularSubmodules->map(function($submodule) {
        return [
            'type' => 'website',
            'submodule' => $submodule,
            'module' => $submodule->module,
            'module_slug' => $this->slugService->getModuleSlug($submodule->module->name),
            'submodule_slug' => $this->slugService->getSubmoduleSlug($submodule->name),
            'view_count' => $submodule->view_count,
            'display_name' => $submodule->name,
            'description' => $submodule->description ?? 'Learn more about this feature'
        ];
    });
    
    // Process mobile features
    $processedMobileFeatures = $popularMobileFeatures->map(function($feature) {
        $module = $this->moduleRepo->getMobileModuleById($feature->mobile_module_id);
        return [
            'type' => 'mobile',
            'feature' => $feature,
            'module' => $module,
            'module_slug' => $this->slugService->getMobileModuleSlug($module->name),
            'feature_slug' => $this->slugService->getMobileFeatureSlug($feature->name),
            'view_count' => $feature->view_count,
            'display_name' => $feature->name,
            'description' => $feature->description ?? 'Learn more about this mobile feature'
        ];
    });
    
    // Merge and sort by view_count
    $allItems = $processedSubmodules->merge($processedMobileFeatures)
        ->sortByDesc('view_count')
        ->take(6);
    
    // Fallback jika tidak ada data populer
    if ($allItems->isEmpty()) {
        $fallbackSubmodules = $this->submoduleRepo->getRandomSubmodules(4);
        $fallbackMobileFeatures = $this->submoduleRepo->getRandomMobileFeatures(4);
        
        $processedFallbackSubmodules = $fallbackSubmodules->map(function($submodule) {
            return [
                'type' => 'website',
                'submodule' => $submodule,
                'module' => $submodule->module,
                'module_slug' => $this->slugService->getModuleSlug($submodule->module->name),
                'submodule_slug' => $this->slugService->getSubmoduleSlug($submodule->name),
                'view_count' => $submodule->view_count,
                'display_name' => $submodule->name,
                'description' => $submodule->description ?? 'Learn more about this feature'
            ];
        });
        
        $processedFallbackMobile = $fallbackMobileFeatures->map(function($feature) {
            $module = $this->moduleRepo->getMobileModuleById($feature->mobile_module_id);
            return [
                'type' => 'mobile',
                'feature' => $feature,
                'module' => $module,
                'module_slug' => $this->slugService->getMobileModuleSlug($module->name),
                'feature_slug' => $this->slugService->getMobileFeatureSlug($feature->name),
                'view_count' => $feature->view_count,
                'display_name' => $feature->name,
                'description' => $feature->description ?? 'Learn more about this mobile feature'
            ];
        });
        
        $allItems = $processedFallbackSubmodules->merge($processedFallbackMobile)
            ->shuffle()
            ->take(6);
    }

    return view('knowledge-base.index', compact('allItems'));
}

    public function websiteIndex()
    {
        $modules = $this->moduleRepo->getAllModulesWithSubmodulesCount();
        
        // Process modules dengan data yang lengkap dan konsisten
        $processedModules = $modules->map(function($module) {
            return [
                'module' => $module,
                'slug' => $this->slugService->getModuleSlug($module->name),
                'display_name' => str_replace('Modul ', '', $module->name),
                'submodules_count' => $module->submodules_count
            ];
        });

        return view('knowledge-base.website.index', compact('processedModules'));
    }

    public function mobileIndex()
    {
        $mobileModules = $this->moduleRepo->getAllMobileModulesWithFeaturesCount();
        
        // Process modules dengan data yang lengkap dan konsisten
        $processedModules = $mobileModules->map(function($module) {
            return [
                'module' => $module,
                'slug' => $this->slugService->getMobileModuleSlug($module->name),
                'display_name' => $module->name, // Tidak perlu replace 'Modul ' karena nama mobile sudah clean
                'features_count' => $module->features_count
            ];
        });

        return view('knowledge-base.mobile.index', compact('processedModules'));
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
                'slug' => $this->slugService->getSubmoduleSlug($submodule->name)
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

    // Get all submodules for navigation
    $allSubmodules = $this->submoduleRepo->getSubmodulesByModule($module->id);
    $processedSubmodules = $allSubmodules->map(function($sub) {
        return [
            'id' => $sub->id,
            'name' => $sub->name,
            'slug' => $this->slugService->getSubmoduleSlug($sub->name)
        ];
    });

    // Find current index for navigation
    $currentIndex = $processedSubmodules->search(function($item) use ($submodule) {
        return $item['id'] === $submodule->id;
    });

    // Get previous and next submodules
    $previousSubmodule = $currentIndex > 0 ? $processedSubmodules[$currentIndex - 1] : null;
    $nextSubmodule = $currentIndex < $processedSubmodules->count() - 1 ? $processedSubmodules[$currentIndex + 1] : null;

    $viewPath = "knowledge-base.website.{$moduleSlug}.{$submoduleSlug}";

    if (!view()->exists($viewPath)) {
        abort(404, 'View not found');
    }

    return view($viewPath, compact('module', 'submodule', 'moduleSlug', 'previousSubmodule', 'nextSubmodule'));
}

    public function mobileModuleDetail($moduleSlug)
    {
        $module = $this->moduleRepo->getMobileModuleBySlug($moduleSlug);
        
        if (!$module) {
            abort(404, 'Mobile module not found');
        }

        $features = $this->submoduleRepo->getFeaturesByMobileModule($module->id);
        
        // Process features untuk view yang konsisten
        $processedFeatures = $features->map(function($feature) use ($moduleSlug) {
            return [
                'feature' => $feature,
                'slug' => $this->slugService->getMobileFeatureSlug($feature->name)
            ];
        });

        return view('knowledge-base.mobile.module-detail', [
            'module' => $module,
            'processedFeatures' => $processedFeatures,
            'moduleSlug' => $moduleSlug
        ]);
    }

    public function mobileFeatureDetail($moduleSlug, $featureSlug)
{
    $module = $this->moduleRepo->getMobileModuleBySlug($moduleSlug);
    
    if (!$module) {
        abort(404, 'Mobile module not found');
    }

    $feature = $this->submoduleRepo->getFeatureBySlug($module->id, $featureSlug);
    
    if (!$feature) {
        abort(404, 'Mobile feature not found');
    }

    // Increment view count
    $this->submoduleRepo->incrementMobileFeatureViewCount($feature->id);

    // Get all features for navigation
    $allFeatures = $this->submoduleRepo->getFeaturesByMobileModule($module->id);
    $processedFeatures = $allFeatures->map(function($feat) {
        return [
            'id' => $feat->id,
            'name' => $feat->name,
            'slug' => $this->slugService->getMobileFeatureSlug($feat->name)
        ];
    });

    // Find current index for navigation
    $currentIndex = $processedFeatures->search(function($item) use ($feature) {
        return $item['id'] === $feature->id;
    });

    // Get previous and next features
    $previousFeature = $currentIndex > 0 ? $processedFeatures[$currentIndex - 1] : null;
    $nextFeature = $currentIndex < $processedFeatures->count() - 1 ? $processedFeatures[$currentIndex + 1] : null;

    $viewPath = "knowledge-base.mobile.{$moduleSlug}.{$featureSlug}";

    if (!view()->exists($viewPath)) {
        abort(404, 'Mobile feature view not found');
    }

    return view($viewPath, compact('module', 'feature', 'moduleSlug', 'previousFeature', 'nextFeature'));
}
}
// app\Http\Controllers\KnowledgeBaseController.php
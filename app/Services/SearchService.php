<?php

namespace App\Services;

use App\Models\Submodule;
use Illuminate\Support\Facades\DB;
use App\Services\SlugService;

class SearchService
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    /**
     * Pencarian gabungan dari Submodule (website) dan MobileFeature (mobile)
     */
    public function searchAll($query)
    {
        $submodules = $this->searchSubmodules($query);
        $mobileFeatures = $this->searchMobileFeatures($query);

        // Gabungkan hasil keduanya
        return collect($submodules)
            ->merge($mobileFeatures)
            ->values();
    }

    /**
     * Pencarian di tabel submodules (website)
     */
    public function searchSubmodules($query)
    {
        return Submodule::with('module')
            ->where('name', 'LIKE', "%{$query}%")
            ->get()
            ->map(function ($submodule) {
                return [
                    'type' => 'web',
                    'id' => $submodule->id,
                    'name' => $submodule->name,
                    'description' => $submodule->description,
                    'module_name' => $submodule->module->name ?? '-',
                    'view_count' => $submodule->view_count,
                    'module_slug' => $this->slugService->getModuleSlug($submodule->module->name ?? ''),
                    'submodule_slug' => $this->slugService->getSubmoduleSlug($submodule->name),
                ];
            });
    }

    /**
     * Pencarian di tabel mobile_features (mobile) tanpa model
     */
    public function searchMobileFeatures($query)
    {
        $features = DB::table('mobile_features')
            ->join('mobile_modules', 'mobile_features.mobile_module_id', '=', 'mobile_modules.id')
            ->where('mobile_features.name', 'LIKE', "%{$query}%")
            ->select(
                'mobile_features.id',
                'mobile_features.name',
                'mobile_features.description',
                'mobile_features.view_count',
                'mobile_modules.name as module_name'
            )
            ->get();

        return $features->map(function ($feature) {
            return [
                'type' => 'mobile',
                'id' => $feature->id,
                'name' => $feature->name,
                'description' => $feature->description,
                'module_name' => $feature->module_name,
                'view_count' => $feature->view_count ?? 0,
                'module_slug' => $this->slugService->getMobileModuleSlug($feature->module_name),
                'feature_slug' => $this->slugService->getMobileFeatureSlug($feature->name),
            ];
        });
    }
}
// app\Services\SearchService.php
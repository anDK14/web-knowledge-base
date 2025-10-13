<?php

namespace App\Repositories;

use App\Models\Submodule;
use App\Services\SlugService;
use Illuminate\Support\Facades\DB;

class SubmoduleRepository
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    public function getPopularSubmodules($limit = 6)
    {
        return Submodule::with('module')
                        ->orderBy('view_count', 'desc')
                        ->take($limit)
                        ->get();
    }

    public function getRandomSubmodules($limit = 6)
    {
        return Submodule::with('module')
                        ->inRandomOrder()
                        ->take($limit)
                        ->get();
    }

    public function getSubmodulesByModule($moduleId)
    {
        return Submodule::where('module_id', $moduleId)->get();
    }

    public function getSubmoduleBySlug($moduleId, $submoduleSlug)
    {
        $moduleName = \App\Models\Module::find($moduleId)->name;
        $moduleSlug = $this->slugService->getModuleSlug($moduleName);
        $submoduleName = $this->slugService->getSubmoduleName($moduleSlug, $submoduleSlug);

        return Submodule::where('module_id', $moduleId)
                       ->where('name', $submoduleName)
                       ->first();
    }

    public function incrementViewCount($submoduleId)
    {
        return Submodule::where('id', $submoduleId)->increment('view_count');
    }

    public function searchByName($query)
    {
        return Submodule::with('module')
                       ->where('name', 'LIKE', "%{$query}%")
                       ->get();
    }

    public function getFeaturesByMobileModule($moduleId)
    {
        return DB::table('mobile_features')
                ->where('mobile_module_id', $moduleId)
                ->get();
    }

    public function getFeatureBySlug($moduleId, $featureSlug)
    {
        $module = DB::table('mobile_modules')->where('id', $moduleId)->first();
        if (!$module) {
            return null;
        }

        $moduleSlug = $this->slugService->getMobileModuleSlug($module->name);
        $featureName = $this->slugService->getMobileFeatureName($moduleSlug, $featureSlug);

        return DB::table('mobile_features')
                ->where('mobile_module_id', $moduleId)
                ->where('name', $featureName)
                ->first();
    }

    public function incrementMobileFeatureViewCount($featureId)
    {
        return DB::table('mobile_features')
                ->where('id', $featureId)
                ->increment('view_count');
    }

    public function getPopularMobileFeatures($limit = 6)
    {
        return DB::table('mobile_features')
                ->orderBy('view_count', 'desc')
                ->take($limit)
                ->get();
    }

    public function getRandomMobileFeatures($limit = 6)
    {
        return DB::table('mobile_features')
                ->inRandomOrder()
                ->take($limit)
                ->get();
    }

}
// app\Repositories\SubmoduleRepository.php
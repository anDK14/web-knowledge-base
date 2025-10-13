<?php

namespace App\Repositories;

use App\Models\Module;
use App\Services\SlugService;
use Illuminate\Support\Facades\DB;

class ModuleRepository
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    public function getModuleBySlug($slug)
    {
        $moduleName = $this->slugService->getModuleName($slug);
        return Module::where('name', $moduleName)->first();
    }

    public function getAllModules()
    {
        return Module::all();
    }

    public function getAllModulesWithSubmodulesCount()
    {
        return Module::withCount('submodules')->get();
    }

    public function getPopularModules($limit = 5)
    {
        return Module::orderBy('view_count', 'desc')
                    ->take($limit)
                    ->get();
    }

    public function incrementViewCount($moduleId)
    {
        return Module::where('id', $moduleId)->increment('view_count');
    }

    public function getMobileModuleBySlug($slug)
    {
        $moduleName = $this->slugService->getMobileModuleName($slug);
        return DB::table('mobile_modules')
                ->where('name', $moduleName)
                ->first();
    }

    public function getAllMobileModules()
    {
        return DB::table('mobile_modules')->get();
    }

    public function getAllMobileModulesWithFeaturesCount()
{
    return DB::table('mobile_modules')
            ->leftJoin('mobile_features', 'mobile_modules.id', '=', 'mobile_features.mobile_module_id')
            ->select(
                'mobile_modules.id',
                'mobile_modules.name', 
                'mobile_modules.description',
                DB::raw('COUNT(mobile_features.id) as features_count')
            )
            ->groupBy('mobile_modules.id', 'mobile_modules.name', 'mobile_modules.description')
            ->get();
}

    public function getPopularMobileModules($limit = 5)
    {
        return DB::table('mobile_modules')
                ->orderBy('view_count', 'desc')
                ->take($limit)
                ->get();
    }

    public function incrementMobileModuleViewCount($moduleId)
    {
        return DB::table('mobile_modules')
                ->where('id', $moduleId)
                ->increment('view_count');
    }

    public function getMobileModuleById($moduleId)
    {
        return DB::table('mobile_modules')
                ->where('id', $moduleId)
                ->first();
    }
}
// app\Repositories\ModuleRepository.php
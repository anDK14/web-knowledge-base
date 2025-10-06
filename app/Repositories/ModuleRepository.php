<?php

namespace App\Repositories;

use App\Models\Module;
use App\Services\SlugService;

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
}
// app/Repositories/ModuleRepository.php
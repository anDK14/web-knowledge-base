<?php
// app/Repositories/SubmoduleRepository.php

namespace App\Repositories;

use App\Models\Submodule;
use App\Services\SlugService;

class SubmoduleRepository
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    public function getPopularSubmodules($limit = 3)
    {
        return Submodule::with('module')
                        ->orderBy('view_count', 'desc')
                        ->take($limit)
                        ->get();
    }

    public function getRandomSubmodules($limit = 3)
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
}
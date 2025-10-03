<?php
// app/Services/SearchService.php

namespace App\Services;

use App\Models\Submodule;
use App\Services\SlugService;

class SearchService
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    public function searchSubmodules($query)
    {
        return Submodule::with('module')
            ->where('name', 'LIKE', "%{$query}%")
            ->get()
            ->map(function($submodule) {
                return $this->formatSearchResult($submodule);
            });
    }

    private function formatSearchResult($submodule)
    {
        return [
            'id' => $submodule->id,
            'name' => $submodule->name,
            'description' => $submodule->description,
            'module_name' => $submodule->module->name,
            'view_count' => $submodule->view_count,
            'module_slug' => $this->slugService->getModuleSlug($submodule->module->name),
            'submodule_slug' => $this->slugService->getSubmoduleSlug($submodule->name)
        ];
    }
}
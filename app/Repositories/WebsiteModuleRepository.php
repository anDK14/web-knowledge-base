<?php

namespace App\Repositories;

use App\Models\WebsiteModule;
use App\Services\SlugService;

class WebsiteModuleRepository
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    /**
     * Ambil WebsiteModule berdasarkan slug
     */
    public function getModuleBySlug($slug)
    {
        $moduleName = $this->slugService->getModuleName($slug);
        return WebsiteModule::where('name', $moduleName)->first();
    }

    /**
     * Ambil semua WebsiteModule
     */
    public function getAllModules()
    {
        return WebsiteModule::all();
    }

    /**
     * Ambil semua WebsiteModule dengan jumlah WebsiteFeature
     */
    public function getAllModulesWithFeaturesCount()
    {
        return WebsiteModule::withCount('websiteFeatures')->get();
    }

    /**
     * Ambil WebsiteModule populer
     */
    public function getPopularModules($limit = 5)
    {
        return WebsiteModule::orderBy('view_count', 'desc')
                    ->take($limit)
                    ->get();
    }

    /**
     * Tingkatkan view count WebsiteModule
     */
    public function incrementViewCount($moduleId)
    {
        return WebsiteModule::where('id', $moduleId)->increment('view_count');
    }
}
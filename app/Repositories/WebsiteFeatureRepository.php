<?php

namespace App\Repositories;

use App\Models\WebsiteModule;
use App\Models\WebsiteFeature;
use App\Services\SlugService;

class WebsiteFeatureRepository
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    /**
     * Ambil WebsiteFeature populer
     */
    public function getPopularFeatures($limit = 6)
    {
        return WebsiteFeature::with('websiteModule')
                        ->orderBy('view_count', 'desc')
                        ->take($limit)
                        ->get();
    }

    /**
     * Ambil WebsiteFeature random
     */
    public function getRandomFeatures($limit = 6)
    {
        return WebsiteFeature::with('websiteModule')
                        ->inRandomOrder()
                        ->take($limit)
                        ->get();
    }

    /**
     * Ambil WebsiteFeature berdasarkan module
     */
    public function getFeaturesByModule($moduleId)
    {
        return WebsiteFeature::where('module_id', $moduleId)->get();
    }

    /**
     * Ambil WebsiteFeature berdasarkan slug
     */
    public function getFeatureBySlug($moduleId, $featureSlug)
    {
        $module = WebsiteModule::find($moduleId);
        $moduleSlug = $this->slugService->getModuleSlug($module->name);
        $featureName = $this->slugService->getSubmoduleName($moduleSlug, $featureSlug);

        return WebsiteFeature::where('module_id', $moduleId)
                       ->where('name', $featureName)
                       ->first();
    }

    /**
     * Tingkatkan view count WebsiteFeature
     */
    public function incrementViewCount($featureId)
    {
        return WebsiteFeature::where('id', $featureId)->increment('view_count');
    }

    /**
     * Cari WebsiteFeature berdasarkan nama
     */
    public function searchByName($query)
    {
        return WebsiteFeature::with('websiteModule')
                       ->where('name', 'LIKE', "%{$query}%")
                       ->get();
    }
}
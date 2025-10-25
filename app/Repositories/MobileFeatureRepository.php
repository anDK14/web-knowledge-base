<?php

namespace App\Repositories;

use App\Models\MobileModule;
use App\Models\MobileFeature;
use App\Services\SlugService;

class MobileFeatureRepository
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    /**
     * Ambil MobileFeature berdasarkan MobileModule
     */
    public function getFeaturesByModule($moduleId)
    {
        return MobileFeature::where('mobile_module_id', $moduleId)->get();
    }

    /**
     * Ambil MobileFeature berdasarkan slug
     */
    public function getFeatureBySlug($moduleId, $featureSlug)
    {
        $module = MobileModule::find($moduleId);
        
        if (!$module) {
            return null;
        }

        $moduleSlug = $this->slugService->getMobileModuleSlug($module->name);
        $featureName = $this->slugService->getMobileFeatureName($moduleSlug, $featureSlug);

        return MobileFeature::where('mobile_module_id', $moduleId)
                ->where('name', $featureName)
                ->first();
    }

    /**
     * Tingkatkan view count MobileFeature
     */
    public function incrementViewCount($featureId)
    {
        return MobileFeature::where('id', $featureId)->increment('view_count');
    }

    /**
     * Ambil MobileFeature populer
     */
    public function getPopularFeatures($limit = 6)
    {
        return MobileFeature::orderBy('view_count', 'desc')
                ->take($limit)
                ->get();
    }

    /**
     * Ambil MobileFeature random
     */
    public function getRandomFeatures($limit = 6)
    {
        return MobileFeature::inRandomOrder()
                ->take($limit)
                ->get();
    }
}
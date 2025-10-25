<?php

namespace App\Repositories;

use App\Models\MobileModule;
use App\Services\SlugService;

class MobileModuleRepository
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    /**
     * Ambil MobileModule berdasarkan slug
     */
    public function getModuleBySlug($slug)
    {
        $moduleName = $this->slugService->getMobileModuleName($slug);
        return MobileModule::where('name', $moduleName)->first();
    }

    /**
     * Ambil semua MobileModule
     */
    public function getAllModules()
    {
        return MobileModule::all();
    }

    /**
     * Ambil semua MobileModule dengan jumlah MobileFeature
     */
    public function getAllModulesWithFeaturesCount()
    {
        return MobileModule::withCount('mobileFeatures')->get();
    }

    /**
     * Ambil MobileModule populer
     */
    public function getPopularModules($limit = 5)
    {
        return MobileModule::orderBy('view_count', 'desc')
                    ->take($limit)
                    ->get();
    }

    /**
     * Tingkatkan view count MobileModule
     */
    public function incrementViewCount($moduleId)
    {
        return MobileModule::where('id', $moduleId)->increment('view_count');
    }

    /**
     * Ambil MobileModule berdasarkan ID
     */
    public function getModuleById($moduleId)
    {
        return MobileModule::find($moduleId);
    }
}
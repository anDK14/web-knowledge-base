<?php

namespace App\Services;

use App\Models\WebsiteFeature;
use App\Models\MobileFeature;

class SearchService
{
    protected $slugService;

    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }

    /**
     * Pencarian gabungan dari WebsiteFeature dan MobileFeature
     */
    public function searchAll($query)
    {
        $websiteFeatures = $this->searchWebsiteFeatures($query);
        $mobileFeatures = $this->searchMobileFeatures($query);

        // Gabungkan hasil keduanya
        return collect($websiteFeatures)
            ->merge($mobileFeatures)
            ->values();
    }

    /**
     * Pencarian di tabel WebsiteFeature
     */
    public function searchWebsiteFeatures($query)
    {
        return WebsiteFeature::with('websiteModule')
            ->where('name', 'LIKE', "%{$query}%")
            ->get()
            ->map(function ($feature) {
                return [
                    'type' => 'web',
                    'id' => $feature->id,
                    'name' => $feature->name,
                    'description' => $feature->description,
                    'module_name' => $feature->websiteModule->name ?? '-',
                    'view_count' => $feature->view_count,
                    'module_slug' => $this->slugService->getModuleSlug($feature->websiteModule->name ?? ''),
                    'feature_slug' => $this->slugService->getSubmoduleSlug($feature->name),
                ];
            });
    }

    /**
     * Pencarian di tabel MobileFeature
     */
    public function searchMobileFeatures($query)
    {
        return MobileFeature::with('mobileModule')
            ->where('name', 'LIKE', "%{$query}%")
            ->get()
            ->map(function ($feature) {
                return [
                    'type' => 'mobile',
                    'id' => $feature->id,
                    'name' => $feature->name,
                    'description' => $feature->description,
                    'module_name' => $feature->mobileModule->name ?? '-',
                    'view_count' => $feature->view_count ?? 0,
                    'module_slug' => $this->slugService->getMobileModuleSlug($feature->mobileModule->name ?? ''),
                    'feature_slug' => $this->slugService->getMobileFeatureSlug($feature->name),
                ];
            });
    }
}
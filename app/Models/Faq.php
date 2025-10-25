<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Services\SlugService;

class Faq extends Model
{
    use HasFactory;

    protected $table = 'faq';

    protected $fillable = [
        'submodule_id',
        'mobile_feature_id',
        'question',
        'answer'
    ];

    /**
     * Scope untuk mengambil FAQ berdasarkan jenis (website/mobile)
     */
    public function scopeByType($query, $type)
    {
        if ($type === 'website') {
            return $query->whereNotNull('submodule_id');
        } elseif ($type === 'mobile') {
            return $query->whereNotNull('mobile_feature_id');
        }
        
        return $query;
    }

    /**
     * Scope untuk mengambil FAQ berdasarkan view_count tertinggi dari related features
     */
    public function scopePopularByFeatureViews($query, $limit = 5)
    {
        return $query->with(['websiteFeature.websiteModule', 'mobileFeature.mobileModule'])
            ->select('faq.*')
            ->leftJoin('submodules', 'faq.submodule_id', '=', 'submodules.id')
            ->leftJoin('mobile_features', 'faq.mobile_feature_id', '=', 'mobile_features.id')
            ->orderByRaw('
                GREATEST(
                    COALESCE(submodules.view_count, 0),
                    COALESCE(mobile_features.view_count, 0)
                ) DESC
            ')
            ->limit($limit);
    }

    /**
     * Scope untuk mengambil FAQ random (fallback)
     */
    public function scopeRandom($query, $limit = 5)
    {
        return $query->inRandomOrder()->limit($limit);
    }

    /**
     * Scope untuk mengambil FAQ berdasarkan submodule_id (website)
     */
    public function scopeByWebsiteFeature($query, $submoduleId)
    {
        return $query->where('submodule_id', $submoduleId);
    }

    /**
     * Scope untuk mengambil FAQ berdasarkan mobile_feature_id
     */
    public function scopeByMobileFeature($query, $mobileFeatureId)
    {
        return $query->where('mobile_feature_id', $mobileFeatureId);
    }

    /**
     * Relationship dengan WebsiteFeature
     */
    public function websiteFeature()
    {
        return $this->belongsTo(WebsiteFeature::class, 'submodule_id');
    }

    /**
     * Relationship dengan MobileFeature
     */
    public function mobileFeature()
    {
        return $this->belongsTo(MobileFeature::class, 'mobile_feature_id');
    }

    /**
     * Method untuk mendapatkan jenis FAQ
     */
    public function getTypeAttribute()
    {
        if (!empty($this->submodule_id)) {
            return 'website';
        } elseif (!empty($this->mobile_feature_id)) {
            return 'mobile';
        }
        
        return null;
    }

    /**
     * Method untuk mendapatkan feature terkait
     */
    public function getRelatedFeatureAttribute()
    {
        if ($this->type === 'website') {
            return $this->websiteFeature;
        } elseif ($this->type === 'mobile') {
            return $this->mobileFeature;
        }
        
        return null;
    }

    /**
     * Method untuk mendapatkan view_count dari feature terkait
     */
    public function getRelatedViewCountAttribute()
    {
        if ($this->type === 'website' && $this->websiteFeature) {
            return $this->websiteFeature->view_count;
        } 
        
        if ($this->type === 'mobile' && $this->mobileFeature) {
            return $this->mobileFeature->view_count;
        }
        
        return 0;
    }

    /**
     * Method static untuk mengambil FAQ populer berdasarkan view_count
     */
    public static function getPopularFaqs($limit = 5)
    {
        $popularFaqs = static::popularByFeatureViews($limit)->get();
        
        // Fallback jika tidak ada FAQ populer
        if ($popularFaqs->isEmpty()) {
            return static::random($limit)->get();
        }
        
        return $popularFaqs;
    }

    /**
     * Method static untuk mengambil FAQ random berdasarkan jenis
     */
    public static function getRandomFaqsByType($type, $limit = 5)
    {
        return static::byType($type)->random($limit)->get();
    }

    /**
     * Method static untuk mengambil semua FAQ dengan relationship
     */
    public static function getAllFaqsWithRelations()
    {
        return static::with(['websiteFeature', 'mobileFeature'])->get();
    }

    /**
     * Method untuk mengelompokkan FAQ berdasarkan feature
     */
    public static function getGroupedFaqs()
    {
        $faqs = static::getAllFaqsWithRelations();
        
        $grouped = [
            'website' => [],
            'mobile' => []
        ];

        foreach ($faqs as $faq) {
            if ($faq->type === 'website' && $faq->websiteFeature) {
                $featureName = $faq->websiteFeature->name;
                if (!isset($grouped['website'][$featureName])) {
                    $grouped['website'][$featureName] = [];
                }
                $grouped['website'][$featureName][] = $faq;
            } elseif ($faq->type === 'mobile' && $faq->mobileFeature) {
                $featureName = $faq->mobileFeature->name;
                if (!isset($grouped['mobile'][$featureName])) {
                    $grouped['mobile'][$featureName] = [];
                }
                $grouped['mobile'][$featureName][] = $faq;
            }
        }

        return $grouped;
    }

    /**
     * Method untuk mendapatkan URL halaman terkait
     */
    public function getRelatedPageUrl()
    {
        $slugService = app(SlugService::class);
        
        if ($this->type === 'website' && $this->websiteFeature && $this->websiteFeature->websiteModule) {
            $moduleSlug = $slugService->getModuleSlug($this->websiteFeature->websiteModule->name);
            $featureSlug = $slugService->getSubmoduleSlug($this->websiteFeature->name);
            return route('kb.website.feature.detail', [$moduleSlug, $featureSlug]);
        } 
        
        if ($this->type === 'mobile' && $this->mobileFeature && $this->mobileFeature->mobileModule) {
            $moduleSlug = $slugService->getMobileModuleSlug($this->mobileFeature->mobileModule->name);
            $featureSlug = $slugService->getMobileFeatureSlug($this->mobileFeature->name);
            return route('kb.mobile.feature.detail', [$moduleSlug, $featureSlug]);
        }
        
        return null;
    }

    /**
     * Method untuk mengecek apakah memiliki halaman terkait
     */
    public function hasRelatedPage()
    {
        return !is_null($this->getRelatedPageUrl());
    }

    /**
     * Method untuk mendapatkan nama halaman terkait
     */
    public function getRelatedPageName()
    {
        if ($this->type === 'website' && $this->websiteFeature) {
            return $this->websiteFeature->name . ' (Website)';
        } 
        
        if ($this->type === 'mobile' && $this->mobileFeature) {
            return $this->mobileFeature->name . ' (Mobile)';
        }
        
        return null;
    }
}
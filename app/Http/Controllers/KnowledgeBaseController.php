<?php

namespace App\Http\Controllers;

use App\Services\SearchService;
use App\Services\SlugService;
use App\Repositories\WebsiteModuleRepository;
use App\Repositories\WebsiteFeatureRepository;
use App\Repositories\MobileModuleRepository;
use App\Repositories\MobileFeatureRepository;
use App\Models\Faq;
use App\Models\WebsiteFeatureContent;
use App\Models\MobileFeatureContent;
use Illuminate\Http\Request;

class KnowledgeBaseController extends Controller
{
    protected $searchService;
    protected $slugService;
    protected $websiteModuleRepo;
    protected $websiteFeatureRepo;
    protected $mobileModuleRepo;
    protected $mobileFeatureRepo;

    public function __construct(
        SearchService $searchService,
        SlugService $slugService,
        WebsiteModuleRepository $websiteModuleRepo,
        WebsiteFeatureRepository $websiteFeatureRepo,
        MobileModuleRepository $mobileModuleRepo,
        MobileFeatureRepository $mobileFeatureRepo
    ) {
        $this->searchService = $searchService;
        $this->slugService = $slugService;
        $this->websiteModuleRepo = $websiteModuleRepo;
        $this->websiteFeatureRepo = $websiteFeatureRepo;
        $this->mobileModuleRepo = $mobileModuleRepo;
        $this->mobileFeatureRepo = $mobileFeatureRepo;
    }

    /**
     * Menampilkan halaman utama knowledge base
     */
    public function index()
    {
        // Ambil WebsiteFeature populer dan MobileFeature populer
        $popularWebsiteFeatures = $this->websiteFeatureRepo->getPopularFeatures(6);
        $popularMobileFeatures = $this->mobileFeatureRepo->getPopularFeatures(6);
        
        // Proses WebsiteFeature
        $processedWebsiteFeatures = $popularWebsiteFeatures->map(function($feature) {
            return [
                'type' => 'website',
                'feature' => $feature,
                'module' => $feature->websiteModule,
                'module_slug' => $this->slugService->getModuleSlug($feature->websiteModule->name),
                'feature_slug' => $this->slugService->getSubmoduleSlug($feature->name),
                'view_count' => $feature->view_count,
                'display_name' => $feature->name,
                'description' => $feature->description ?? 'Pelajari lebih lanjut tentang fitur ini'
            ];
        });
        
        // Proses MobileFeature
        $processedMobileFeatures = $popularMobileFeatures->map(function($feature) {
            $module = $this->mobileModuleRepo->getModuleById($feature->mobile_module_id);
            return [
                'type' => 'mobile',
                'feature' => $feature,
                'module' => $module,
                'module_slug' => $this->slugService->getMobileModuleSlug($module->name),
                'feature_slug' => $this->slugService->getMobileFeatureSlug($feature->name),
                'view_count' => $feature->view_count,
                'display_name' => $feature->name,
                'description' => $feature->description ?? 'Pelajari lebih lanjut tentang fitur mobile ini'
            ];
        });
        
        // Gabungkan dan urutkan berdasarkan view_count
        $allItems = $processedWebsiteFeatures->merge($processedMobileFeatures)
            ->sortByDesc('view_count')
            ->take(6);
        
        // Fallback jika tidak ada data populer
        if ($allItems->isEmpty()) {
            $fallbackWebsiteFeatures = $this->websiteFeatureRepo->getRandomFeatures(4);
            $fallbackMobileFeatures = $this->mobileFeatureRepo->getRandomFeatures(4);
            
            $processedFallbackWebsite = $fallbackWebsiteFeatures->map(function($feature) {
                return [
                    'type' => 'website',
                    'feature' => $feature,
                    'module' => $feature->websiteModule,
                    'module_slug' => $this->slugService->getModuleSlug($feature->websiteModule->name),
                    'feature_slug' => $this->slugService->getSubmoduleSlug($feature->name),
                    'view_count' => $feature->view_count,
                    'display_name' => $feature->name,
                    'description' => $feature->description ?? 'Pelajari lebih lanjut tentang fitur ini'
                ];
            });
            
            $processedFallbackMobile = $fallbackMobileFeatures->map(function($feature) {
                $module = $this->mobileModuleRepo->getModuleById($feature->mobile_module_id);
                return [
                    'type' => 'mobile',
                    'feature' => $feature,
                    'module' => $module,
                    'module_slug' => $this->slugService->getMobileModuleSlug($module->name),
                    'feature_slug' => $this->slugService->getMobileFeatureSlug($feature->name),
                    'view_count' => $feature->view_count,
                    'display_name' => $feature->name,
                    'description' => $feature->description ?? 'Pelajari lebih lanjut tentang fitur mobile ini'
                ];
            });
            
            $allItems = $processedFallbackWebsite->merge($processedFallbackMobile)
                ->shuffle()
                ->take(6);
        }

        // AMBIL FAQ BERDASARKAN VIEW_COUNT - PERUBAHAN UTAMA DI SINI
        $faqs = Faq::getPopularFaqs(6);

        return view('knowledge-base.index', compact('allItems', 'faqs'));
    }

    /**
     * Menampilkan halaman FAQ lengkap
     */
    public function faqIndex(Request $request)
    {
        $search = $request->input('search');
        
        // Query dasar FAQ dengan relasi
        $faqsQuery = Faq::with(['websiteFeature', 'mobileFeature']);
        
        // Jika ada pencarian
        if ($search) {
            $faqsQuery->where(function($query) use ($search) {
                $query->where('question', 'LIKE', "%{$search}%")
                      ->orWhere('answer', 'LIKE', "%{$search}%")
                      ->orWhereHas('websiteFeature', function($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('mobileFeature', function($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }
        
        $faqs = $faqsQuery->get();
        
        // Group FAQ berdasarkan type dan feature menggunakan method dari model
        $groupedFaqs = [
            'website' => [],
            'mobile' => []
        ];

        foreach ($faqs as $faq) {
            if ($faq->type === 'website' && $faq->websiteFeature) {
                $featureName = $faq->websiteFeature->name;
                if (!isset($groupedFaqs['website'][$featureName])) {
                    $groupedFaqs['website'][$featureName] = [];
                }
                $groupedFaqs['website'][$featureName][] = $faq;
            } elseif ($faq->type === 'mobile' && $faq->mobileFeature) {
                $featureName = $faq->mobileFeature->name;
                if (!isset($groupedFaqs['mobile'][$featureName])) {
                    $groupedFaqs['mobile'][$featureName] = [];
                }
                $groupedFaqs['mobile'][$featureName][] = $faq;
            }
        }

        // Hitung total FAQ untuk masing-masing tab
        $websiteFaqCount = collect($groupedFaqs['website'])->flatten(1)->count();
        $mobileFaqCount = collect($groupedFaqs['mobile'])->flatten(1)->count();
        $allFaqCount = $faqs->count();

        return view('knowledge-base.faq.index', compact(
            'faqs', 
            'groupedFaqs', 
            'search',
            'websiteFaqCount',
            'mobileFaqCount',
            'allFaqCount'
        ));
    }

    /**
     * Menampilkan halaman indeks website
     */
    public function websiteIndex()
    {
        $modules = $this->websiteModuleRepo->getAllModulesWithFeaturesCount();
        
        // Proses modules dengan data lengkap dan konsisten
        $processedModules = $modules->map(function($module) {
            return [
                'module' => $module,
                'slug' => $this->slugService->getModuleSlug($module->name),
                'display_name' => str_replace('Modul ', '', $module->name),
                'features_count' => $module->website_features_count
            ];
        });

        return view('knowledge-base.website.index', compact('processedModules'));
    }

    /**
     * Menampilkan halaman indeks mobile
     */
    public function mobileIndex()
    {
        $mobileModules = $this->mobileModuleRepo->getAllModulesWithFeaturesCount();
        
        // Proses modules dengan data lengkap dan konsisten
        $processedModules = $mobileModules->map(function($module) {
            return [
                'module' => $module,
                'slug' => $this->slugService->getMobileModuleSlug($module->name),
                'display_name' => $module->name,
                'features_count' => $module->mobile_features_count
            ];
        });

        return view('knowledge-base.mobile.index', compact('processedModules'));
    }

    /**
     * Fungsi pencarian
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        $results = $this->searchService->searchAll($query);
        return response()->json($results);
    }

    /**
     * Menampilkan detail module website
     */
    public function websiteModuleDetail($moduleSlug)
    {
        $module = $this->websiteModuleRepo->getModuleBySlug($moduleSlug);
        
        if (!$module) {
            abort(404, 'Module tidak ditemukan');
        }

        $features = $this->websiteFeatureRepo->getFeaturesByModule($module->id);
        
        // Proses features untuk view yang konsisten
        $processedFeatures = $features->map(function($feature) use ($moduleSlug) {
            return [
                'feature' => $feature,
                'slug' => $this->slugService->getSubmoduleSlug($feature->name)
            ];
        });

        return view('knowledge-base.website.module-detail', [
            'module' => $module,
            'processedFeatures' => $processedFeatures,
            'moduleSlug' => $moduleSlug
        ]);
    }

    /**
     * Menampilkan detail WebsiteFeature
     */
    public function websiteFeatureDetail($moduleSlug, $featureSlug)
    {
        $module = $this->websiteModuleRepo->getModuleBySlug($moduleSlug);
        
        if (!$module) {
            abort(404, 'Module tidak ditemukan');
        }

        $feature = $this->websiteFeatureRepo->getFeatureBySlug($module->id, $featureSlug);
        
        if (!$feature) {
            abort(404, 'Fitur tidak ditemukan');
        }

        // Increment view count
        $this->websiteFeatureRepo->incrementViewCount($feature->id);

        // Ambil konten dari database
        $fiturUtama = WebsiteFeatureContent::getFiturUtama($feature->id);
        $panduanLangkah = WebsiteFeatureContent::getPanduanLangkah($feature->id);
        $contohTampilan = WebsiteFeatureContent::getContohTampilan($feature->id);
        $tipBox = WebsiteFeatureContent::getTipBox($feature->id);

        // Get all features untuk navigation
        $allFeatures = $this->websiteFeatureRepo->getFeaturesByModule($module->id);
        $processedFeatures = $allFeatures->map(function($feat) {
            return [
                'id' => $feat->id,
                'name' => $feat->name,
                'slug' => $this->slugService->getSubmoduleSlug($feat->name)
            ];
        });

        // Find current index untuk navigation
        $currentIndex = $processedFeatures->search(function($item) use ($feature) {
            return $item['id'] === $feature->id;
        });

        // Get previous and next features
        $previousFeature = $currentIndex > 0 ? $processedFeatures[$currentIndex - 1] : null;
        $nextFeature = $currentIndex < $processedFeatures->count() - 1 ? $processedFeatures[$currentIndex + 1] : null;

        $viewPath = "knowledge-base.website.{$moduleSlug}.{$featureSlug}";

        if (!view()->exists($viewPath)) {
            abort(404, 'View tidak ditemukan');
        }

        return view($viewPath, compact(
            'module', 
            'feature', 
            'moduleSlug', 
            'previousFeature', 
            'nextFeature',
            'fiturUtama',
            'panduanLangkah', 
            'contohTampilan',
            'tipBox'
        ));
    }

    /**
     * Menampilkan detail module mobile
     */
    public function mobileModuleDetail($moduleSlug)
    {
        $module = $this->mobileModuleRepo->getModuleBySlug($moduleSlug);
        
        if (!$module) {
            abort(404, 'Module mobile tidak ditemukan');
        }

        $features = $this->mobileFeatureRepo->getFeaturesByModule($module->id);
        
        // Proses features untuk view yang konsisten
        $processedFeatures = $features->map(function($feature) use ($moduleSlug) {
            return [
                'feature' => $feature,
                'slug' => $this->slugService->getMobileFeatureSlug($feature->name)
            ];
        });

        return view('knowledge-base.mobile.module-detail', [
            'module' => $module,
            'processedFeatures' => $processedFeatures,
            'moduleSlug' => $moduleSlug
        ]);
    }

    /**
     * Menampilkan detail MobileFeature
     */
    public function mobileFeatureDetail($moduleSlug, $featureSlug)
    {
        $module = $this->mobileModuleRepo->getModuleBySlug($moduleSlug);
        
        if (!$module) {
            abort(404, 'Module mobile tidak ditemukan');
        }

        $feature = $this->mobileFeatureRepo->getFeatureBySlug($module->id, $featureSlug);
        
        if (!$feature) {
            abort(404, 'Fitur mobile tidak ditemukan');
        }

        // Tingkatkan view count
        $this->mobileFeatureRepo->incrementViewCount($feature->id);

        $fiturUtama = MobileFeatureContent::getFiturUtama($feature->id);
        $panduanLangkah = MobileFeatureContent::getPanduanLangkah($feature->id);
        $contohTampilan = MobileFeatureContent::getContohTampilan($feature->id);
        $tipBox = MobileFeatureContent::getTipBox($feature->id);

        // Ambil semua features untuk navigasi
        $allFeatures = $this->mobileFeatureRepo->getFeaturesByModule($module->id);
        $processedFeatures = $allFeatures->map(function($feat) {
            return [
                'id' => $feat->id,
                'name' => $feat->name,
                'slug' => $this->slugService->getMobileFeatureSlug($feat->name)
            ];
        });

        // Cari index saat ini untuk navigasi
        $currentIndex = $processedFeatures->search(function($item) use ($feature) {
            return $item['id'] === $feature->id;
        });

        // Ambil feature sebelumnya dan berikutnya
        $previousFeature = $currentIndex > 0 ? $processedFeatures[$currentIndex - 1] : null;
        $nextFeature = $currentIndex < $processedFeatures->count() - 1 ? $processedFeatures[$currentIndex + 1] : null;

        $viewPath = "knowledge-base.mobile.{$moduleSlug}.{$featureSlug}";

        if (!view()->exists($viewPath)) {
            abort(404, 'View fitur mobile tidak ditemukan');
        }

        return view($viewPath, compact(
            'module', 
            'feature', 
            'moduleSlug', 
            'previousFeature', 
            'nextFeature',
            'fiturUtama',
            'panduanLangkah',
            'contohTampilan',
            'tipBox'
        ));
    }
}
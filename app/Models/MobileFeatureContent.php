<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobileFeatureContent extends Model
{
    use HasFactory;

    protected $table = 'mobilefeature_contents';

    protected $fillable = [
        'mobile_feature_id', 
        'content_type',
        'title',
        'description',
        'image_path',
        'content_order'
    ];

    protected $casts = [
        'content_order' => 'integer'
    ];

    /**
     * Relasi ke MobileFeature
     */
    public function mobileFeature()
    {
        return $this->belongsTo(MobileFeature::class, 'mobile_feature_id');
    }

    /**
     * Relasi ke MobileModule melalui MobileFeature
     */
    public function mobileModule()
    {
        return $this->hasOneThrough(
            MobileModule::class,
            MobileFeature::class,
            'id',
            'id',  
            'mobile_feature_id',
            'mobile_module_id'
        );
    }

    /**
     * Scope untuk konten berdasarkan type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('content_type', $type);
    }

    /**
     * Scope untuk konten berdasarkan mobile feature
     */
    public function scopeByMobileFeature($query, $featureId)
    {
        return $query->where('mobile_feature_id', $featureId);
    }

    /**
     * Ambil konten fitur utama
     */
    public static function getFiturUtama($featureId)
    {
        return static::byMobileFeature($featureId)
                    ->byType('fitur_utama')
                    ->orderBy('content_order')
                    ->get();
    }

    /**
     * Ambil konten panduan langkah
     */
    public static function getPanduanLangkah($featureId)
    {
        return static::byMobileFeature($featureId)
                    ->byType('panduan_langkah')
                    ->orderBy('content_order')
                    ->get();
    }

    /**
     * Ambil konten contoh tampilan
     */
    public static function getContohTampilan($featureId)
    {
        return static::byMobileFeature($featureId)
                    ->byType('contoh_tampilan')
                    ->orderBy('content_order')
                    ->get();
    }

    /**
     * Ambil konten tip box
     */
    public static function getTipBox($featureId)
    {
        return static::byMobileFeature($featureId)
                    ->byType('tip_box')
                    ->orderBy('content_order')
                    ->first();
    }

    /**
     * Process step data dari format teks khusus untuk panduan langkah
     */
    public function getProcessedSteps()
    {
        if (empty($this->description)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $this->description);
        $steps = [];
        $currentStep = null;

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Check jika line adalah MAIN_STEP
            if (str_starts_with($line, 'MAIN_STEP:')) {
                // Simpan step sebelumnya jika ada
                if ($currentStep !== null) {
                    $steps[] = $currentStep;
                }
                $currentStep = ['main' => substr($line, 10)]; // Remove 'MAIN_STEP:'
            }
            // Check jika line adalah SUB_STEP
            elseif (str_starts_with($line, 'SUB_STEP:')) {
                if ($currentStep !== null) {
                    if (!isset($currentStep['sub'])) {
                        $currentStep['sub'] = [];
                    }
                    $currentStep['sub'][] = substr($line, 9); // Remove 'SUB_STEP:'
                }
            }
            // Line biasa (tanpa prefix) - treat as MAIN_STEP
            else {
                if ($currentStep !== null) {
                    $steps[] = $currentStep;
                }
                $currentStep = ['main' => $line];
            }
        }

        // Tambahkan step terakhir
        if ($currentStep !== null) {
            $steps[] = $currentStep;
        }

        return $steps;
    }

    /**
     * Ambil URL gambar untuk contoh tampilan
     */
    public function getImageUrl()
    {
        if ($this->content_type !== 'contoh_tampilan' || empty($this->image_path)) {
            return null;
        }
        
        $imagePath = $this->image_path;
        
        // Convert storage path ke public URL
        if (str_starts_with($imagePath, 'storage/app/public/')) {
            $publicPath = str_replace('storage/app/public/', 'storage/', $imagePath);
            return asset($publicPath);
        }
        
        if (str_starts_with($imagePath, 'storage/')) {
            return asset($imagePath);
        }
        
        return asset($imagePath);
    }

    /**
     * Ambil alt text untuk gambar
     */
    public function getImageAlt()
    {
        return $this->title . ' - Contoh Tampilan Mobile';
    }

    /**
     * Ambil deskripsi gambar (untuk contoh tampilan)
     */
    public function getImageDescription()
    {
        return $this->description;
    }

    /**
     * Process tip box content
     */
    public function getTipBoxContent()
    {
        if (empty($this->description)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $this->description);
        $tips = [];
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line)) {
                $tips[] = $line;
            }
        }
        
        return $tips;
    }

    /**
     * Ambil semua konten untuk mobile feature tertentu
     */
    public static function getAllContentByFeature($featureId)
    {
        return static::byMobileFeature($featureId)
                    ->orderBy('content_type')
                    ->orderBy('content_order')
                    ->get()
                    ->groupBy('content_type');
    }

    /**
     * Ambil daftar content types yang tersedia untuk mobile feature
     */
    public static function getAvailableContentTypes($featureId)
    {
        return static::byMobileFeature($featureId)
                    ->select('content_type')
                    ->distinct()
                    ->pluck('content_type')
                    ->toArray();
    }
}
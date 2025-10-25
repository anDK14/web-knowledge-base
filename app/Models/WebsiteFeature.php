<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteFeature extends Model
{
    use HasFactory;

    protected $table = 'submodules';

    protected $fillable = [
        'module_id',
        'name',
        'description',
        'view_count',
    ];

    // Nonaktifkan timestamps
    public $timestamps = false;

    /**
     * Relasi ke tabel WebsiteModule
     */
    public function websiteModule()
    {
        return $this->belongsTo(WebsiteModule::class, 'module_id');
    }

    /**
     * Static helper untuk pencarian WebsiteFeature
     */
    public static function searchByName($query)
    {
        return self::with('websiteModule')
            ->where('name', 'LIKE', "%{$query}%")
            ->get();
    }
}
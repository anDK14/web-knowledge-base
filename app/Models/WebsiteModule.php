<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteModule extends Model
{
    use HasFactory;

    protected $table = 'modules';
    
    protected $fillable = [
        'name', 
        'description'
    ];
    
    // Nonaktifkan timestamps
    public $timestamps = false;

    /**
     * Definisikan relationship ke WebsiteFeature
     */
    public function websiteFeatures()
    {
        return $this->hasMany(WebsiteFeature::class, 'module_id');
    }
}
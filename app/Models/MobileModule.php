<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobileModule extends Model
{
    use HasFactory;

    protected $table = 'mobile_modules';

    protected $fillable = [
        'name',
        'description'
    ];

    // Nonaktifkan timestamps
    public $timestamps = false;

    /**
     * Definisikan relationship ke MobileFeature
     */
    public function mobileFeatures()
    {
        return $this->hasMany(MobileFeature::class, 'mobile_module_id');
    }
}
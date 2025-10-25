<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobileFeature extends Model
{
    use HasFactory;

    protected $table = 'mobile_features';

    protected $fillable = [
        'mobile_module_id',
        'name',
        'description',
        'view_count',
    ];

    // Nonaktifkan timestamps
    public $timestamps = false;

    /**
     * Relasi ke tabel MobileModule
     */
    public function mobileModule()
    {
        return $this->belongsTo(MobileModule::class, 'mobile_module_id');
    }

    /**
     * Static helper untuk pencarian MobileFeature
     */
    public static function searchByName($query)
    {
        return self::with('mobileModule')
            ->where('name', 'LIKE', "%{$query}%")
            ->get();
    }
}
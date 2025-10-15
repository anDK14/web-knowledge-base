<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $table = 'faq';

    protected $fillable = [
        'submodule_id',
        'question',
        'answer'
    ];

    /**
     * Scope untuk mengambil FAQ random
     */
    public function scopeRandom($query, $limit = 10)
    {
        return $query->inRandomOrder()->limit($limit);
    }

    /**
     * Relationship dengan submodule
     */
    public function submodule()
    {
        return $this->belongsTo(Submodule::class);
    }

    /**
     * Method static untuk mengambil FAQ random
     */
    public static function getRandomFaqs($limit = 10)
    {
        return static::random($limit)->get();
    }
}
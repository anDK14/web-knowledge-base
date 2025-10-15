<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submodule extends Model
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
     * Relasi ke tabel modules
     */
    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

    /**
     * (Opsional) Static helper untuk pencarian submodule
     * -> bisa dipanggil langsung dari controller atau service
     */
    public static function searchByName($query)
    {
        return self::with('module')
            ->where('name', 'LIKE', "%{$query}%")
            ->get();
    }
}
// app\Models\Submodule.php
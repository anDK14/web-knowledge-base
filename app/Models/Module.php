<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $table = 'modules';
    protected $fillable = ['name', 'description', 'icon', 'view_count'];
    
    // Nonaktifkan timestamps
    public $timestamps = false;

    // Definisikan relationship ke Submodule
    public function submodules()
    {
        return $this->hasMany(Submodule::class, 'module_id');
    }
}
// app/Http\Models\Module.php
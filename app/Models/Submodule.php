<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submodule extends Model
{
    use HasFactory;

    protected $table = 'submodules';
    protected $fillable = ['module_id', 'name', 'description', 'view_count'];
    
    // Nonaktifkan timestamps
    public $timestamps = false;

    // Definisikan relationship ke Module
    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id');
    }
}
// app/Http\Models\Submodule.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = [
        'name',
        'unit',
        'current_stock',
        'threshold_level',
    ];

    protected $casts = [
        'current_stock' => 'decimal:3',
        'threshold_level' => 'decimal:3',
    ];

    public function recipes()
    {
        return $this->hasMany(\App\Models\Recipe::class);
    }

    public function logs()
    {
        return $this->hasMany(\App\Models\InventoryLog::class);
    }
}

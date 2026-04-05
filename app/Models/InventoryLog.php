<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLog extends Model
{
    protected $fillable = [
        'ingredient_id',
        'ingredient_name',
        'user_id',
        'movement_type',
        'qty',
        'reference_type',
        'reference_id',
        'remarks',
    ];

    protected $casts = [
        'qty' => 'decimal:3',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
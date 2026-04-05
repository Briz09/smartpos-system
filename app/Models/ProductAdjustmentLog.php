<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductAdjustmentLog extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'adjustment_type',
        'qty',
        'old_stock',
        'new_stock',
        'remarks',
    ];

    protected $casts = [
        'product_id' => 'integer',
        'user_id' => 'integer',
        'qty' => 'integer',
        'old_stock' => 'integer',
        'new_stock' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SaleItem;

class Sale extends Model
{
    protected $fillable = [
        'cashier_id',
        'total_amount',
        'payment_method',
        'amount_paid',
        'change_amount',
        'sale_datetime',
    ];

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}
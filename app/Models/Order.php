<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'total',
        'payment_location',
        'payment_method',
        'payment_status',
        'order_status',
    ];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }
}   
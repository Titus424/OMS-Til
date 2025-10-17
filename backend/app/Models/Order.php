<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'source',
        'shopify_order_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'items',
        'total_price',
        'currency',
        'payment_method',
        'shipping_address',
        'status',
        'shopify_tags',
        'ordered_at',
    ];

    protected $casts = [
        'items' => 'array',
        'shipping_address' => 'array',
        'ordered_at' => 'datetime',
        'total_price' => 'decimal:2',
    ];

    public function actions(): HasMany
    {
        return $this->hasMany(OrderAction::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(OrderAssignment::class);
    }
}

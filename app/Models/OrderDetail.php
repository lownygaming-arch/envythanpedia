<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderDetail extends Model
{
protected $fillable = [
    'order_id',
    'game_product_id',
    'game_name',
    'product_name',
    'game_user_id',
    'server_id',
    'price',
    'quantity',
    'subtotal',
    'currency_code',
    'account_data',
];

    protected $casts = [
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'quantity' => 'integer',
        'account_data' => 'array',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

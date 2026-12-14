<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameProduct extends Model
{
    use HasFactory;

    protected $table = 'game_products';

    protected $fillable = [
        'game_id',
        'name',
        'sku',
        'provider_product_code',
        'price',
        'category',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function regionalPrices(): HasMany
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function getPriceForCountry(string $countryCode): ?ProductPrice
    {
        return $this->regionalPrices()
            ->where('country_code', strtolower($countryCode))
            ->where('is_active', true)
            ->first();
    }
}
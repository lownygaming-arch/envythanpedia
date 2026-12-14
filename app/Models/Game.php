<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    use HasFactory;

    protected $table = 'games';

    protected $fillable = [
        'name',
        'slug',
        'publisher',
        'description',
        'image',
        'category',
        'initial',
        'is_hot',
        'account_fields',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_hot' => 'boolean',
        'account_fields' => 'array',
    ];

    public function servers(): HasMany
    {
        return $this->hasMany(GameServer::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(GameProduct::class);
    }
}

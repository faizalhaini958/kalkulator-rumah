<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class HouseType extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'thumbnail',
        'min_sqft',
        'max_sqft',
        'default_rooms',
        'default_bathrooms',
        'floors',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'min_sqft' => 'integer',
        'max_sqft' => 'integer',
        'default_rooms' => 'integer',
        'default_bathrooms' => 'integer',
        'floors' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function floorPlans(): HasMany
    {
        return $this->hasMany(FloorPlan::class);
    }

    public function costRates(): HasMany
    {
        return $this->hasMany(CostRate::class);
    }

    public function materialFormulas(): HasMany
    {
        return $this->hasMany(MaterialFormula::class);
    }

    public function estimates(): HasMany
    {
        return $this->hasMany(Estimate::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeCompatibleWith(Builder $query, int $sqft): Builder
    {
        return $query->where('min_sqft', '<=', $sqft)->where('max_sqft', '>=', $sqft);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

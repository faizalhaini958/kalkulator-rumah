<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class CostRate extends Model
{
    protected $fillable = [
        'state_id',
        'cost_category_id',
        'house_type_id',
        'rate_per_sqft',
        'effective_date',
    ];

    protected $casts = [
        'rate_per_sqft' => 'decimal:2',
        'effective_date' => 'date',
    ];

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function costCategory(): BelongsTo
    {
        return $this->belongsTo(CostCategory::class);
    }

    public function houseType(): BelongsTo
    {
        return $this->belongsTo(HouseType::class);
    }

    public function scopeLatestEffective(Builder $query): Builder
    {
        return $query->orderByDesc('effective_date');
    }

    public function scopeForState(Builder $query, int $stateId): Builder
    {
        return $query->where('state_id', $stateId);
    }

    public function scopeForHouseType(Builder $query, ?int $houseTypeId): Builder
    {
        return $query->where(function (Builder $q) use ($houseTypeId) {
            $q->where('house_type_id', $houseTypeId)
              ->orWhereNull('house_type_id');
        });
    }
}

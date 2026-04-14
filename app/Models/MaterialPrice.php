<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class MaterialPrice extends Model
{
    protected $fillable = [
        'material_id',
        'state_id',
        'price_per_unit',
        'effective_date',
    ];

    protected $casts = [
        'price_per_unit' => 'decimal:2',
        'effective_date' => 'date',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function scopeLatestEffective(Builder $query): Builder
    {
        return $query->orderByDesc('effective_date');
    }

    public function scopeForState(Builder $query, int $stateId): Builder
    {
        return $query->where('state_id', $stateId);
    }
}

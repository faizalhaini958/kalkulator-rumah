<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class FloorPlan extends Model
{
    protected $fillable = [
        'house_type_id',
        'variant_name',
        'image_path',
        'rooms',
        'sqft_min',
        'sqft_max',
        'is_default',
    ];

    protected $casts = [
        'rooms' => 'array',
        'sqft_min' => 'integer',
        'sqft_max' => 'integer',
        'is_default' => 'boolean',
    ];

    public function houseType(): BelongsTo
    {
        return $this->belongsTo(HouseType::class);
    }
}

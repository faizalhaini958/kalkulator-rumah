<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Estimate extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'session_id',
        'house_type_id',
        'state_id',
        'built_up_sqft',
        'floors',
        'lot_width',
        'lot_depth',
        'total_cost',
        'cost_breakdown',
        'material_breakdown',
    ];

    protected $casts = [
        'built_up_sqft' => 'integer',
        'floors' => 'integer',
        'lot_width' => 'decimal:2',
        'lot_depth' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'cost_breakdown' => 'array',
        'material_breakdown' => 'array',
        'created_at' => 'datetime',
    ];

    public function houseType(): BelongsTo
    {
        return $this->belongsTo(HouseType::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }
}

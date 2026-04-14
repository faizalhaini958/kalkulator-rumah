<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class MaterialFormula extends Model
{
    protected $fillable = [
        'material_id',
        'house_type_id',
        'quantity_per_sqft',
        'notes',
    ];

    protected $casts = [
        'quantity_per_sqft' => 'decimal:4',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function houseType(): BelongsTo
    {
        return $this->belongsTo(HouseType::class);
    }
}

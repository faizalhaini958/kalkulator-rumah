<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class CostCategory extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'sort_order'];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function costRates(): HasMany
    {
        return $this->hasMany(CostRate::class);
    }
}

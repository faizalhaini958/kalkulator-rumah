<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Material extends Model
{
    protected $fillable = ['name', 'slug', 'unit', 'description'];

    public function prices(): HasMany
    {
        return $this->hasMany(MaterialPrice::class);
    }

    public function formulas(): HasMany
    {
        return $this->hasMany(MaterialFormula::class);
    }
}

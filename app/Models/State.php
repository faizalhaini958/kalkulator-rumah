<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $code
 */
final class State extends Model
{
    protected $fillable = ['name', 'code'];

    public function costRates(): HasMany
    {
        return $this->hasMany(CostRate::class);
    }

    public function materialPrices(): HasMany
    {
        return $this->hasMany(MaterialPrice::class);
    }

    public function estimates(): HasMany
    {
        return $this->hasMany(Estimate::class);
    }
}

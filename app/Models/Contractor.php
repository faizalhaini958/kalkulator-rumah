<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ContractorStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Contractor extends Model
{
    protected $fillable = [
        'user_id',
        'state_id',
        'company_name',
        'registration_no',
        'phone',
        'whatsapp',
        'email',
        'district',
        'postcode',
        'latitude',
        'longitude',
        'bio',
        'logo',
        'specializations',
        'status',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'specializations' => 'array',
        'status' => ContractorStatus::class,
    ];

    // ── Relationships ──

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // ── Scopes ──

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', ContractorStatus::Approved);
    }

    public function scopeInState(Builder $query, int $stateId): Builder
    {
        return $query->where('state_id', $stateId);
    }

    public function scopeNearby(Builder $query, float $lat, float $lng, int $radiusKm = 50): Builder
    {
        $haversine = '(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))';

        return $query
            ->selectRaw("*, {$haversine} AS distance_km", [$lat, $lng, $lat])
            ->whereRaw("{$haversine} <= ?", [$lat, $lng, $lat, $radiusKm])
            ->orderByRaw("{$haversine} ASC", [$lat, $lng, $lat]);
    }

    // ── Accessors ──

    public function whatsappUrl(?string $message = null): string
    {
        $phone = $this->whatsapp ?? $this->phone;
        $number = '6' . ltrim($phone, '0');
        $url = "https://wa.me/{$number}";

        if ($message) {
            $url .= '?text=' . urlencode($message);
        }

        return $url;
    }

    public function formattedPhone(): string
    {
        $phone = $this->phone;
        if (strlen($phone) === 10) {
            return substr($phone, 0, 3) . '-' . substr($phone, 3, 3) . ' ' . substr($phone, 6);
        }
        if (strlen($phone) === 11) {
            return substr($phone, 0, 3) . '-' . substr($phone, 3, 4) . ' ' . substr($phone, 7);
        }
        return $phone;
    }
}

<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\State;

final class GeoLocationService
{
    /**
     * Pantai Timur postcode prefix => approximate coordinates.
     * @var array<string, array{lat: float, lng: float, area: string}>
     */
    private const POSTCODE_MAP = [
        // Kelantan
        '15' => ['lat' => 6.1254, 'lng' => 102.2381, 'area' => 'Kota Bharu'],
        '16' => ['lat' => 6.0500, 'lng' => 102.1400, 'area' => 'Pasir Mas / Tumpat'],
        '17' => ['lat' => 5.8300, 'lng' => 102.4100, 'area' => 'Pasir Puteh / Machang'],
        '18' => ['lat' => 5.8100, 'lng' => 102.1500, 'area' => 'Tanah Merah / Jeli'],

        // Terengganu
        '20' => ['lat' => 5.3117, 'lng' => 103.1324, 'area' => 'Kuala Terengganu'],
        '21' => ['lat' => 5.2100, 'lng' => 103.2100, 'area' => 'Marang / Hulu Terengganu'],
        '22' => ['lat' => 5.0800, 'lng' => 103.1200, 'area' => 'Besut / Setiu'],
        '23' => ['lat' => 4.7600, 'lng' => 103.4200, 'area' => 'Dungun'],
        '24' => ['lat' => 4.2300, 'lng' => 103.4200, 'area' => 'Kemaman'],

        // Pahang
        '25' => ['lat' => 3.8077, 'lng' => 103.3260, 'area' => 'Kuantan'],
        '26' => ['lat' => 3.4900, 'lng' => 103.3800, 'area' => 'Pekan / Rompin'],
        '27' => ['lat' => 3.9400, 'lng' => 102.3900, 'area' => 'Jerantut / Temerloh'],
        '28' => ['lat' => 3.5200, 'lng' => 101.9100, 'area' => 'Bentong / Raub'],
    ];

    private const STATE_CENTROIDS = [
        'KN' => ['lat' => 5.8943, 'lng' => 102.1411],
        'TG' => ['lat' => 5.3117, 'lng' => 103.1324],
        'PH' => ['lat' => 3.8077, 'lng' => 103.3260],
    ];

    /**
     * Convert Malaysia postcode to approximate lat/lng.
     *
     * @return array{lat: float, lng: float}|null
     */
    public function postcodeToCoordinates(string $postcode): ?array
    {
        $prefix = substr($postcode, 0, 2);

        if (isset(self::POSTCODE_MAP[$prefix])) {
            return [
                'lat' => self::POSTCODE_MAP[$prefix]['lat'],
                'lng' => self::POSTCODE_MAP[$prefix]['lng'],
            ];
        }

        return null;
    }

    /**
     * Get approximate area name for a postcode.
     */
    public function postcodeToArea(string $postcode): ?string
    {
        $prefix = substr($postcode, 0, 2);
        return self::POSTCODE_MAP[$prefix]['area'] ?? null;
    }

    /**
     * Get centroid coordinates for a state.
     *
     * @return array{lat: float, lng: float}
     */
    public function getStateCentroid(int $stateId): array
    {
        $state = State::find($stateId);
        $code = $state?->code ?? 'KN';

        return self::STATE_CENTROIDS[$code] ?? self::STATE_CENTROIDS['KN'];
    }

    /**
     * Calculate distance between two points in km using Haversine formula.
     */
    public function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 1);
    }

    /**
     * Format distance for display.
     */
    public static function formatDistance(float $km): string
    {
        if ($km < 1) {
            return '< 1 km';
        }

        return number_format($km, 0) . ' km';
    }
}

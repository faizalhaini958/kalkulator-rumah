<?php

declare(strict_types=1);

namespace App\Actions\Contractor;

use App\DTOs\ContractorSearch;
use App\Models\Contractor;
use App\Services\GeoLocationService;
use Illuminate\Support\Collection;

final class FindNearestContractors
{
    public function __construct(
        private readonly GeoLocationService $geoService,
    ) {}

    public function execute(ContractorSearch $search): Collection
    {
        // If coordinates provided directly or can be derived from postcode
        $lat = $search->latitude;
        $lng = $search->longitude;

        if (! $lat && $search->postcode) {
            $coords = $this->geoService->postcodeToCoordinates($search->postcode);
            if ($coords) {
                $lat = $coords['lat'];
                $lng = $coords['lng'];
            }
        }

        if ($lat && $lng) {
            try {
                $query = $this->baseQuery($search);

                return $query
                    ->nearby($lat, $lng, $search->radiusKm)
                    ->limit($search->limit)
                    ->get();
            } catch (\Illuminate\Database\QueryException) {
                // Haversine not supported (e.g. SQLite) — fall through to postcode search
            }
        }

        $query = $this->baseQuery($search);

        // Fallback: postcode prefix matching
        if ($search->postcode) {
            return $this->postcodeSearch($query, $search->postcode, $search->limit);
        }

        // No location info — just return approved contractors
        return $query->latest()->limit($search->limit)->get();
    }

    private function baseQuery(ContractorSearch $search): \Illuminate\Database\Eloquent\Builder
    {
        $query = Contractor::approved()->with('state');

        if ($search->stateId) {
            $query->inState($search->stateId);
        }

        return $query;
    }

    private function postcodeSearch(mixed $query, string $postcode, int $limit): Collection
    {
        $prefix2 = substr($postcode, 0, 2);

        // Exact postcode → same prefix → same state (ordered)
        return $query
            ->orderByRaw("CASE WHEN postcode = ? THEN 0 WHEN postcode LIKE ? THEN 1 ELSE 2 END", [$postcode, $prefix2 . '%'])
            ->limit($limit)
            ->get();
    }
}

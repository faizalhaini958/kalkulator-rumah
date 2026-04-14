<?php

namespace Tests\Unit;

use App\Services\GeoLocationService;
use PHPUnit\Framework\TestCase;

class GeoLocationServiceTest extends TestCase
{
    private GeoLocationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new GeoLocationService();
    }

    public function test_postcode_to_coordinates_returns_coords_for_known_prefix(): void
    {
        $coords = $this->service->postcodeToCoordinates('15000');

        $this->assertNotNull($coords);
        $this->assertArrayHasKey('lat', $coords);
        $this->assertArrayHasKey('lng', $coords);
        $this->assertEqualsWithDelta(6.1254, $coords['lat'], 0.01);
        $this->assertEqualsWithDelta(102.2381, $coords['lng'], 0.01);
    }

    public function test_postcode_to_coordinates_returns_null_for_unknown_prefix(): void
    {
        $this->assertNull($this->service->postcodeToCoordinates('50000'));
    }

    public function test_postcode_to_area_returns_area_name(): void
    {
        $this->assertSame('Kota Bharu', $this->service->postcodeToArea('15000'));
        $this->assertSame('Kuantan', $this->service->postcodeToArea('25200'));
    }

    public function test_postcode_to_area_returns_null_for_unknown(): void
    {
        $this->assertNull($this->service->postcodeToArea('99000'));
    }

    public function test_distance_km_calculation(): void
    {
        // Kota Bharu to Kuala Terengganu ~ 134 km
        $distance = $this->service->distanceKm(6.1254, 102.2381, 5.3117, 103.1324);
        $this->assertGreaterThan(100, $distance);
        $this->assertLessThan(200, $distance);
    }

    public function test_distance_same_point_is_zero(): void
    {
        $distance = $this->service->distanceKm(6.1254, 102.2381, 6.1254, 102.2381);
        $this->assertSame(0.0, $distance);
    }

    public function test_format_distance_less_than_1km(): void
    {
        $this->assertSame('< 1 km', GeoLocationService::formatDistance(0.3));
        $this->assertSame('< 1 km', GeoLocationService::formatDistance(0.9));
    }

    public function test_format_distance_above_1km(): void
    {
        $this->assertSame('5 km', GeoLocationService::formatDistance(5.2));
        $this->assertSame('23 km', GeoLocationService::formatDistance(23.0));
    }
}

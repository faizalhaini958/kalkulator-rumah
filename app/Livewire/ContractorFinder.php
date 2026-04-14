<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Actions\Contractor\FindNearestContractors;
use App\DTOs\ContractorSearch;
use App\Models\State;
use App\Services\GeoLocationService;
use Illuminate\Support\Collection;
use Livewire\Attributes\Url;
use Livewire\Component;

final class ContractorFinder extends Component
{
    #[Url]
    public string $postcode = '';

    #[Url]
    public ?int $stateId = null;

    public ?float $lat = null;
    public ?float $lng = null;
    public bool $searching = false;
    public bool $hasSearched = false;

    // Estimate context (passed from estimate page)
    public ?string $houseTypeName = null;
    public ?int $sqft = null;
    public ?int $floors = null;
    public ?string $stateName = null;
    public ?float $totalCost = null;

    public function mount(
        ?int $stateId = null,
        ?string $postcode = null,
        ?string $houseTypeName = null,
        ?int $sqft = null,
        ?int $floors = null,
        ?string $stateName = null,
        ?float $totalCost = null,
    ): void {
        $this->stateId = $stateId;
        $this->postcode = $postcode ?? '';
        $this->houseTypeName = $houseTypeName;
        $this->sqft = $sqft;
        $this->floors = $floors;
        $this->stateName = $stateName;
        $this->totalCost = $totalCost;
    }

    public function search(): void
    {
        $this->hasSearched = true;
    }

    public function useMyLocation(): void
    {
        // Triggered from JS after browser geolocation
        $this->hasSearched = true;
    }

    public function setCoordinates(float $lat, float $lng): void
    {
        $this->lat = $lat;
        $this->lng = $lng;
        $this->hasSearched = true;
    }

    public function getContractorsProperty(): Collection
    {
        if (! $this->hasSearched && ! $this->stateId && ! $this->postcode) {
            return collect();
        }

        $search = new ContractorSearch(
            stateId: $this->stateId,
            postcode: $this->postcode ?: null,
            latitude: $this->lat,
            longitude: $this->lng,
        );

        return app(FindNearestContractors::class)->execute($search);
    }

    public function getStatesProperty(): Collection
    {
        return State::all();
    }

    public function whatsappMessage(string $contractorName): string
    {
        $lines = ["Assalamualaikum {$contractorName},", '', 'Saya berminat untuk membina rumah dan ingin mendapatkan sebut harga.'];

        if ($this->houseTypeName) {
            $lines[] = '';
            $lines[] = 'Butiran anggaran:';
            $lines[] = "🏠 Jenis: {$this->houseTypeName}";
            if ($this->sqft) {
                $lines[] = "📐 Keluasan: {$this->sqft} kaki persegi";
            }
            if ($this->floors) {
                $floorLabel = $this->floors === 1 ? 'Setingkat' : 'Dua Tingkat';
                $lines[] = "🏗️ Tingkat: {$floorLabel}";
            }
            if ($this->stateName) {
                $lines[] = "📍 Negeri: {$this->stateName}";
            }
            if ($this->totalCost) {
                $lines[] = '💰 Anggaran kos: RM ' . number_format($this->totalCost, 2);
            }
        }

        $lines[] = '';
        $lines[] = 'Boleh bincang lanjut?';
        $lines[] = '';
        $lines[] = '(Dijana oleh Builder Cost Calculator)';

        return implode("\n", $lines);
    }

    public function render()
    {
        return view('livewire.contractor-finder');
    }
}

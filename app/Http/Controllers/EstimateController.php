<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Estimate\GenerateEstimatePdf;
use App\DTOs\BuildingInput;
use App\Http\Requests\EstimateStartRequest;
use App\Models\HouseType;
use App\Models\State;
use App\Services\EstimationService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

final class EstimateController extends Controller
{
    public function __construct(
        private readonly EstimationService $estimationService,
    ) {}

    public function index(): View
    {
        $states = State::all();
        $defaultState = State::where('code', config('estimation.default_state', 'KN'))->first();

        return view('pages.home', [
            'states' => $states,
            'defaultStateId' => $defaultState?->id,
        ]);
    }

    public function show(HouseType $houseType, Request $request): View
    {
        $request->validate([
            'sqft' => ['required', 'integer', 'min:400', 'max:10000'],
            'floors' => ['required', 'integer', 'in:1,2'],
            'state' => ['required', 'integer', 'exists:states,id'],
        ]);

        $sqft = (int) $request->query('sqft');
        $floors = (int) $request->query('floors');
        $stateId = (int) $request->query('state');

        $input = new BuildingInput(
            builtUpSqft: $sqft,
            floors: $floors,
            stateId: $stateId,
            houseTypeId: $houseType->id,
        );

        $result = $this->estimationService->calculate($input);

        $floorPlans = $houseType->floorPlans()
            ->orderByDesc('is_default')
            ->get();

        $state = State::findOrFail($stateId);

        return view('pages.estimate.show', [
            'houseType' => $houseType,
            'floorPlans' => $floorPlans,
            'cost' => $result['cost'],
            'materials' => $result['materials'],
            'sqft' => $sqft,
            'floors' => $floors,
            'state' => $state,
        ]);
    }

    public function pdf(HouseType $houseType, Request $request, GenerateEstimatePdf $generatePdf): Response
    {
        $request->validate([
            'sqft' => ['required', 'integer', 'min:400', 'max:10000'],
            'floors' => ['required', 'integer', 'in:1,2'],
            'state' => ['required', 'integer', 'exists:states,id'],
        ]);

        $input = new BuildingInput(
            builtUpSqft: (int) $request->query('sqft'),
            floors: (int) $request->query('floors'),
            stateId: (int) $request->query('state'),
            houseTypeId: $houseType->id,
        );

        $result = $this->estimationService->calculate($input);

        $pdf = $generatePdf->execute($input, $result['cost'], $result['materials'], $houseType);

        $filename = "anggaran-{$houseType->slug}-{$input->builtUpSqft}kps.pdf";

        return $pdf->download($filename);
    }

    public function compare(Request $request): View
    {
        $request->validate([
            'types' => ['required', 'array', 'min:2', 'max:3'],
            'types.*' => ['required', 'string', 'exists:house_types,slug'],
            'sqft' => ['required', 'integer', 'min:400', 'max:10000'],
            'floors' => ['required', 'integer', 'in:1,2'],
            'state' => ['required', 'integer', 'exists:states,id'],
        ]);

        $sqft = (int) $request->query('sqft');
        $floors = (int) $request->query('floors');
        $stateId = (int) $request->query('state');
        $slugs = $request->query('types');

        $houseTypes = HouseType::whereIn('slug', $slugs)->where('is_active', true)->get();

        $comparisons = $houseTypes->map(function (HouseType $ht) use ($sqft, $floors, $stateId) {
            $input = new BuildingInput(
                builtUpSqft: $sqft,
                floors: $floors,
                stateId: $stateId,
                houseTypeId: $ht->id,
            );
            $result = $this->estimationService->calculate($input);

            return [
                'houseType' => $ht,
                'cost' => $result['cost'],
                'materials' => $result['materials'],
            ];
        });

        $state = State::findOrFail($stateId);

        return view('pages.estimate.compare', [
            'comparisons' => $comparisons,
            'sqft' => $sqft,
            'floors' => $floors,
            'state' => $state,
        ]);
    }
}

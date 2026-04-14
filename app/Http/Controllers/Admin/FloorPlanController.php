<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFloorPlanRequest;
use App\Models\FloorPlan;
use App\Models\HouseType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

final class FloorPlanController extends Controller
{
    public function create(HouseType $houseType): View
    {
        return view('admin.floor-plans.create', compact('houseType'));
    }

    public function store(StoreFloorPlanRequest $request, HouseType $houseType): RedirectResponse
    {
        $data = $request->validated();
        $data['house_type_id'] = $houseType->id;
        $data['is_default'] = $request->boolean('is_default');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store("floor-plans/{$houseType->id}", 'public');
        }

        unset($data['image']);

        if ($data['is_default']) {
            $houseType->floorPlans()->update(['is_default' => false]);
        }

        FloorPlan::create($data);

        return redirect()->route('admin.house-types.edit', $houseType)
            ->with('success', 'Pelan lantai berjaya ditambah.');
    }

    public function edit(FloorPlan $floorPlan): View
    {
        $floorPlan->load('houseType');

        return view('admin.floor-plans.edit', compact('floorPlan'));
    }

    public function update(StoreFloorPlanRequest $request, FloorPlan $floorPlan): RedirectResponse
    {
        $data = $request->validated();
        $data['is_default'] = $request->boolean('is_default');

        if ($request->hasFile('image')) {
            if ($floorPlan->image_path) {
                Storage::disk('public')->delete($floorPlan->image_path);
            }
            $data['image_path'] = $request->file('image')->store("floor-plans/{$floorPlan->house_type_id}", 'public');
        }

        unset($data['image']);

        if ($data['is_default']) {
            FloorPlan::where('house_type_id', $floorPlan->house_type_id)
                ->where('id', '!=', $floorPlan->id)
                ->update(['is_default' => false]);
        }

        $floorPlan->update($data);

        return redirect()->route('admin.house-types.edit', $floorPlan->house_type_id)
            ->with('success', 'Pelan lantai berjaya dikemas kini.');
    }

    public function destroy(FloorPlan $floorPlan): RedirectResponse
    {
        $houseTypeId = $floorPlan->house_type_id;

        if ($floorPlan->image_path) {
            Storage::disk('public')->delete($floorPlan->image_path);
        }

        $floorPlan->delete();

        return redirect()->route('admin.house-types.edit', $houseTypeId)
            ->with('success', 'Pelan lantai berjaya dipadam.');
    }
}

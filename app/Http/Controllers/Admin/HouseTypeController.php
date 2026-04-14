<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHouseTypeRequest;
use App\Http\Requests\UpdateHouseTypeRequest;
use App\Models\HouseType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

final class HouseTypeController extends Controller
{
    public function index(): View
    {
        $houseTypes = HouseType::orderBy('sort_order')->get();

        return view('admin.house-types.index', compact('houseTypes'));
    }

    public function create(): View
    {
        return view('admin.house-types.create');
    }

    public function store(StoreHouseTypeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = HouseType::max('sort_order') + 1;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('house-types', 'public');
        }

        HouseType::create($data);

        return redirect()->route('admin.house-types.index')
            ->with('success', 'Jenis rumah berjaya ditambah.');
    }

    public function edit(HouseType $houseType): View
    {
        $houseType->load('floorPlans', 'materialFormulas.material');

        return view('admin.house-types.edit', compact('houseType'));
    }

    public function update(UpdateHouseTypeRequest $request, HouseType $houseType): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('thumbnail')) {
            if ($houseType->thumbnail) {
                Storage::disk('public')->delete($houseType->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('house-types', 'public');
        }

        $houseType->update($data);

        return redirect()->route('admin.house-types.index')
            ->with('success', 'Jenis rumah berjaya dikemas kini.');
    }

    public function destroy(HouseType $houseType): RedirectResponse
    {
        $linked = $houseType->costRates()->exists()
            || $houseType->materialFormulas()->exists()
            || $houseType->estimates()->exists();

        if ($linked) {
            return back()->with('error', "Tidak boleh padam '{$houseType->name}' kerana masih ada data berkaitan.");
        }

        if ($houseType->thumbnail) {
            Storage::disk('public')->delete($houseType->thumbnail);
        }

        $houseType->floorPlans()->delete();
        $houseType->delete();

        return redirect()->route('admin.house-types.index')
            ->with('success', 'Jenis rumah berjaya dipadam.');
    }

    public function toggleActive(HouseType $houseType): RedirectResponse
    {
        $houseType->update(['is_active' => ! $houseType->is_active]);

        return back()->with('success', $houseType->is_active ? 'Diaktifkan.' : 'Dinyahaktifkan.');
    }
}

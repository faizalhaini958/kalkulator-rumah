<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ContractorStatus;
use App\Http\Controllers\Controller;
use App\Models\Contractor;
use App\Models\State;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ContractorController extends Controller
{
    public function index(Request $request): View
    {
        $query = Contractor::with('state')->latest();

        if ($request->filled('state')) {
            $query->where('state_id', $request->input('state'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $contractors = $query->paginate(20)->withQueryString();
        $states = State::orderBy('name')->get();

        return view('admin.contractors.index', compact('contractors', 'states'));
    }

    public function edit(Contractor $contractor): View
    {
        $contractor->load('state', 'reviews');
        $states = State::orderBy('name')->get();

        return view('admin.contractors.edit', compact('contractor', 'states'));
    }

    public function update(Request $request, Contractor $contractor): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'registration_no' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'state_id' => ['required', 'exists:states,id'],
            'district' => ['required', 'string', 'max:100'],
            'postcode' => ['required', 'string', 'max:10'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'specializations' => ['nullable', 'array'],
            'specializations.*' => ['string', 'max:100'],
        ]);

        $contractor->update($data);

        return redirect()->route('admin.contractors.index')
            ->with('success', 'Kontraktor berjaya dikemas kini.');
    }

    public function approve(Contractor $contractor): RedirectResponse
    {
        $contractor->update(['status' => ContractorStatus::Approved]);

        return back()->with('success', "'{$contractor->company_name}' berjaya diluluskan.");
    }

    public function suspend(Contractor $contractor): RedirectResponse
    {
        $contractor->update(['status' => ContractorStatus::Suspended]);

        return back()->with('success', "'{$contractor->company_name}' telah digantung.");
    }

    public function destroy(Contractor $contractor): RedirectResponse
    {
        $contractor->reviews()->delete();
        $contractor->delete();

        return redirect()->route('admin.contractors.index')
            ->with('success', 'Kontraktor berjaya dipadam.');
    }
}

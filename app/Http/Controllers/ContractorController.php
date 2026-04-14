<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Contractor\RegisterContractor;
use App\Enums\ContractorStatus;
use App\Http\Requests\ContractorRegisterRequest;
use App\Models\Contractor;
use App\Models\State;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class ContractorController extends Controller
{
    public function index(): View
    {
        $states = State::all();

        return view('pages.contractors.index', [
            'states' => $states,
        ]);
    }

    public function show(Contractor $contractor): View
    {
        if ($contractor->status !== ContractorStatus::Approved) {
            abort(404);
        }

        $contractor->load('state');

        $reviews = $contractor->reviews()
            ->where('status', 'approved')
            ->latest()
            ->get();

        $avgRating = $reviews->avg('rating');
        $reviewCount = $reviews->count();

        return view('pages.contractors.show', [
            'contractor' => $contractor,
            'reviews' => $reviews,
            'avgRating' => $avgRating ? round($avgRating, 1) : null,
            'reviewCount' => $reviewCount,
        ]);
    }

    public function create(): View
    {
        $states = State::all();

        return view('pages.contractors.register', [
            'states' => $states,
        ]);
    }

    public function store(ContractorRegisterRequest $request, RegisterContractor $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()
            ->route('contractors.index')
            ->with('success', 'Pendaftaran berjaya! Menunggu kelulusan admin.');
    }
}

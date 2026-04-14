<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Contractor;
use Illuminate\Http\RedirectResponse;

final class ReviewController extends Controller
{
    public function store(Contractor $contractor, ReviewRequest $request): RedirectResponse
    {
        $contractor->reviews()->create([
            'reviewer_name' => $request->validated('reviewer_name'),
            'rating' => $request->validated('rating'),
            'comment' => $request->validated('comment'),
            'status' => 'pending',
        ]);

        return redirect()
            ->route('contractors.show', $contractor)
            ->with('success', 'Terima kasih! Ulasan anda sedang disemak oleh admin.');
    }
}

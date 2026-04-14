<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contractor;
use App\Models\Estimate;
use App\Models\HouseType;
use App\Models\State;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $estimatesToday = Estimate::whereDate('created_at', today())->count();
        $estimatesMonth = Estimate::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $estimatesTotal = Estimate::count();

        $popularTypes = HouseType::withCount('estimates')
            ->orderByDesc('estimates_count')
            ->limit(5)
            ->get(['id', 'name', 'slug']);

        $topState = State::withCount('estimates')
            ->orderByDesc('estimates_count')
            ->first();

        $contractorsTotal = Contractor::count();
        $contractorsPending = Contractor::where('status', 'pending')->count();
        $contractorsApproved = Contractor::where('status', 'approved')->count();

        $recentEstimates = Estimate::with(['houseType:id,name', 'state:id,name'])
            ->latest('created_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'estimates_today' => $estimatesToday,
            'estimates_month' => $estimatesMonth,
            'estimates_total' => $estimatesTotal,
            'popular_types' => $popularTypes,
            'top_state' => $topState,
            'contractors_total' => $contractorsTotal,
            'contractors_pending' => $contractorsPending,
            'contractors_approved' => $contractorsApproved,
            'recent_estimates' => $recentEstimates,
        ]);
    }
}

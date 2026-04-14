<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContractorController as AdminContractorController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FloorPlanController;
use App\Http\Controllers\Admin\HouseTypeController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\ContractorController;
use App\Http\Controllers\EstimateController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EstimateController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::prefix('estimate')->name('estimate.')->group(function () {
    Route::get('/compare', [EstimateController::class, 'compare'])->name('compare');
    Route::get('/{houseType:slug}', [EstimateController::class, 'show'])->name('show');
    Route::get('/{houseType:slug}/pdf', [EstimateController::class, 'pdf'])->name('pdf');
});

Route::prefix('contractors')->name('contractors.')->group(function () {
    Route::get('/', [ContractorController::class, 'index'])->name('index');
    Route::get('/register', [ContractorController::class, 'create'])->name('register');
    Route::post('/register', [ContractorController::class, 'store'])->name('store');
    Route::get('/{contractor}', [ContractorController::class, 'show'])->name('show');
    Route::post('/{contractor}/reviews', [ReviewController::class, 'store'])->name('reviews.store')->middleware('throttle:3,60');
});

// ── Admin Auth ──
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// ── Admin Panel (auth + admin middleware) ──
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    // House Types
    Route::resource('house-types', HouseTypeController::class)->except('show');
    Route::patch('house-types/{houseType}/toggle-active', [HouseTypeController::class, 'toggleActive'])->name('house-types.toggle-active');

    // Floor Plans (nested under house types for create/store, shallow for edit/update/delete)
    Route::get('house-types/{houseType}/floor-plans/create', [FloorPlanController::class, 'create'])->name('house-types.floor-plans.create');
    Route::post('house-types/{houseType}/floor-plans', [FloorPlanController::class, 'store'])->name('house-types.floor-plans.store');
    Route::get('floor-plans/{floorPlan}/edit', [FloorPlanController::class, 'edit'])->name('floor-plans.edit');
    Route::put('floor-plans/{floorPlan}', [FloorPlanController::class, 'update'])->name('floor-plans.update');
    Route::delete('floor-plans/{floorPlan}', [FloorPlanController::class, 'destroy'])->name('floor-plans.destroy');

    // Cost Rates (Livewire page)
    Route::view('cost-rates', 'admin.cost-rates.index')->name('cost-rates.index');

    // Material Prices (Livewire page)
    Route::view('material-prices', 'admin.material-prices.index')->name('material-prices.index');

    // Contractors
    Route::get('contractors', [AdminContractorController::class, 'index'])->name('contractors.index');
    Route::get('contractors/{contractor}/edit', [AdminContractorController::class, 'edit'])->name('contractors.edit');
    Route::put('contractors/{contractor}', [AdminContractorController::class, 'update'])->name('contractors.update');
    Route::patch('contractors/{contractor}/approve', [AdminContractorController::class, 'approve'])->name('contractors.approve');
    Route::patch('contractors/{contractor}/suspend', [AdminContractorController::class, 'suspend'])->name('contractors.suspend');
    Route::delete('contractors/{contractor}', [AdminContractorController::class, 'destroy'])->name('contractors.destroy');

    // Audit Log
    Route::get('audit-log', [AuditLogController::class, 'index'])->name('audit-log.index');

    // Reviews
    Route::patch('reviews/{review}/approve', [AdminReviewController::class, 'approve'])->name('reviews.approve');
    Route::patch('reviews/{review}/reject', [AdminReviewController::class, 'reject'])->name('reviews.reject');
});

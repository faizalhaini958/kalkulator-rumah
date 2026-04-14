<?php

namespace App\Providers;

use App\Models\CostRate;
use App\Models\MaterialPrice;
use App\Observers\PriceChangeObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        CostRate::observe(PriceChangeObserver::class);
        MaterialPrice::observe(PriceChangeObserver::class);
    }
}

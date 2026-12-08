<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use App\Models\ViatorDestination;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share random destinations with all views that include the topbar
        // Cache for 5 minutes to avoid slow random query on every page load
        View::composer('layout.partials.topbar', function ($view) {
            $destinations = Cache::remember('menu_destinations', 300, function () {
                return ViatorDestination::where('type', 'CITY')
                    ->whereNotNull('latitude')
                    ->whereNotNull('longitude')
                    ->inRandomOrder()
                    ->limit(4)
                    ->get();
            });
            $view->with('menuDestinations', $destinations);
        });
    }
}

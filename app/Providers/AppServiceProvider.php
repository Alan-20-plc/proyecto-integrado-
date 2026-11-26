<?php

namespace App\Providers;

use App\Models\Preorden;
use App\Models\Urna;
use App\Observers\PreordenObserver;
use App\Observers\UrnaObserver;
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
        Urna::observe(UrnaObserver::class);
        Preorden::observe(PreordenObserver::class);
    }
}

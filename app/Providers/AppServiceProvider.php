<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
    // Forceer HTTPS (nodig voor de Codespaces proxy)
    if (config('app.env') !== 'local' || str_contains(config('app.url'), 'github.dev')) {
        URL::forceScheme('https');
    }

    // Forceer de root URL zodat redirects niet naar localhost gaan
    if (!empty(config('app.url'))) {
        URL::forceRootUrl(config('app.url'));
    }
}
}

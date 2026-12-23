<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Laravel\Sanctum\Sanctum;
use App\Models\TokenAccesoCentral;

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
        Paginator::useBootstrapFive();

        // Mantener los tokens de la API en PostgreSQL principal.
        Sanctum::usePersonalAccessTokenModel(TokenAccesoCentral::class);
    }
}

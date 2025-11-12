<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Définir les routes de l’application.
     */
    public function boot(): void
    {
        $this->routes(function () {
            // Routes API (préfixées par /api)
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Routes Web (pour le front classique)
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route; // Make sure this line is still here!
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
        // REMOVE THE '$this->routes(function () { ... });' wrapper
        // and place the route definitions directly here.

        // Carga las rutas de la API con el prefijo '/api' y el middleware 'api'
        Route::middleware('api')
            ->prefix('api')
            ->group(base_path('routes/api.php'));

        // Carga las rutas web con el middleware 'web' (optional, but good practice if you use web routes)
        Route::middleware('web')
            ->group(base_path('routes/web.php'));
    }
}
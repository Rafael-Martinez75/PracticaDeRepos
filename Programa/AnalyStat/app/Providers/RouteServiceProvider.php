<?php
class RouteServiceProvider extends ServiceProvider
{
    // ... (Propiedades como HOME)

    public function boot(): void
    {
        // ... (Tu código base de Laravel puede tener otras llamadas aquí)

        $this->routes(function () {
            
            // Asegúrate de importar 'Route' si tu versión lo requiere
            // use Illuminate\Support\Facades\Route; 
            
            // Carga de rutas API (usará routes/api.php)
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Carga de rutas Web (usará routes/web.php)
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    // ... (El resto del archivo)
}
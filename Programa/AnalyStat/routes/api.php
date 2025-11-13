<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalisisGeneralController; // Importa el controlador

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí puedes registrar rutas API para tu aplicación. Estas rutas son
| cargadas por el RouteServiceProvider dentro de un grupo que tiene asignado 
| el middleware "api". Disfruta construyendo tu API!
|
*/

// Ruta de ejemplo (opcional, puedes borrarla si quieres)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// RUTA CLAVE: Usada por el JavaScript (fetch) del dashboard para obtener datos.
// Laravel le añade automáticamente el prefijo '/api' al inicio de esta ruta.
Route::get('/dashboard/{encuestaId}', [AnalisisGeneralController::class, 'getJsonData']);
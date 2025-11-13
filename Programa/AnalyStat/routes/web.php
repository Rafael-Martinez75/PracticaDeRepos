<?php
use App\Http\Controllers\AnalisisGeneralController;
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;

// 🚀 1. RUTA DE BIENVENIDA (HOME)
// Al iniciar 'php artisan serve' o al navegar a la raíz (http://127.0.0.1:8000/),
// se cargará la vista 'welcome.blade.php'.
Route::get('/', function () {
    return view('welcome');
});

// 2. RUTA DEL DASHBOARD PRINCIPAL
// URL: http://127.0.0.1:8000/analisis/1
Route::get('/analisis/{encuestaId}', [AnalisisGeneralController::class, 'mostrarResultados'])->name('analisis.resultados');

// 3. RUTA API (Generalmente iría en routes/api.php, pero si la mantienes en web.php):
// URL: http://127.0.0.1:8000/api/dashboard/1
// NOTA: Si usas esta ruta, Laravel la tratará con la misma seguridad que las rutas web.
Route::get('/api/dashboard/{encuestaId}', [AnalisisGeneralController::class, 'getJsonData']);

Route::post('/export/reporte', [ExportController::class, 'exportReporte']);
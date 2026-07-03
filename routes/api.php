<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TallerApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Rutas públicas de la API
Route::prefix('v1')->group(function () {
    // Talleres
    Route::get('/talleres', [TallerApiController::class, 'index'])
        ->name('api.talleres.index');
    
    Route::get('/talleres/{id}', [TallerApiController::class, 'show'])
        ->name('api.talleres.show');
    
    Route::get('/talleres/categoria/{categoria}', [TallerApiController::class, 'byCategory'])
        ->name('api.talleres.categoria');

    // Estadísticas
    Route::get('/estadisticas', [TallerApiController::class, 'estadisticas'])
        ->name('api.estadisticas');
})->middleware('throttle:60,1');

// Inscripciones: requiere autenticación (Sanctum) para que nadie pueda
// inscribir a otro usuario suplantando su user_id en el body del request.
Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:30,1'])->group(function () {
    Route::post('/inscripciones', [TallerApiController::class, 'inscribir'])
        ->name('api.inscripciones.store');
});

// Documentación de la API
Route::get('/docs', function () {
    return response()->json([
        'nombre' => 'API ExploraUTN',
        'version' => 'v1',
        'descripcion' => 'API REST para la gestión de talleres extracurriculares',
        'endpoints' => [
            'GET /api/v1/talleres' => 'Obtener todos los talleres activos',
            'GET /api/v1/talleres/{id}' => 'Obtener un taller específico',
            'GET /api/v1/talleres/categoria/{categoria}' => 'Obtener talleres por categoría',
            'POST /api/v1/inscripciones' => 'Inscribe al usuario autenticado (Bearer token Sanctum) en el taller indicado por taller_id',
            'GET /api/v1/estadisticas' => 'Obtener estadísticas generales del sistema',
        ],
        'categorias_disponibles' => [
            'Tecnología',
            'Arte y Diseño',
            'Música',
            'Deportes',
            'Idiomas',
            'Ciencias'
        ],
        'formato_respuesta' => [
            'success' => 'boolean',
            'data' => 'array|object',
            'message' => 'string'
        ]
    ]);
})->name('api.docs');
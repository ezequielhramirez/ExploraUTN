<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Volt;
use App\Models\Inscripcion;
use App\Models\Taller;
use App\Models\User;
use App\Livewire\AsistenciaCrud;
use App\Livewire\InscripcionCrud;
use App\Livewire\TallerCrud;
use App\Http\Controllers\InscripcionController;

// Rutas públicas
Route::get('/', function () {
    $stats = [
        'talleres_activos' => Taller::where('activo', true)->count(),
        'estudiantes_inscritos' => Inscripcion::where('estado', 'confirmada')->distinct('user_id')->count('user_id'),
        'categorias' => Taller::where('activo', true)->distinct()->pluck('categoria'),
    ];

    return view('home', ['stats' => $stats]);
})->name('home');

Route::get('/talleres', function () {
    $categoria = request('categoria');

    $talleres = Taller::with('inscripciones')
        ->where('activo', true)
        ->when($categoria, fn ($query) => $query->where('categoria', $categoria))
        ->paginate(12)
        ->withQueryString();

    $categorias = Taller::where('activo', true)->distinct()->pluck('categoria');

    return view('talleres-publicos', compact('talleres', 'categorias', 'categoria'));
})->name('talleres.publicos');

// Probador de API
Route::get('/api-tester', function () {
    return view('api-tester');
})->name('api.tester');

// Rutas autenticadas
Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        $user = Auth::user();

        if ($user->esAdmin()) {
            $stats = [
                'total_talleres' => Taller::count(),
                'total_inscripciones' => Inscripcion::count(),
                'total_estudiantes' => User::where('role', 'estudiante')->count(),
            ];
        } elseif ($user->esProfesor()) {
            $misTalleresIds = Taller::where('profesor_id', $user->id)->pluck('id');

            $stats = [
                'mis_talleres' => $misTalleresIds->count(),
                'mis_estudiantes' => Inscripcion::whereIn('taller_id', $misTalleresIds)
                    ->where('estado', 'confirmada')
                    ->distinct('user_id')
                    ->count('user_id'),
            ];
        } else {
            $stats = [
                'mis_inscripciones' => Inscripcion::where('user_id', $user->id)->count(),
                'talleres_disponibles' => Taller::where('activo', true)->count(),
            ];
        }

        return view('dashboard', ['stats' => $stats]);
    })->name('dashboard');

    // Inscripción rápida desde talleres públicos
    Route::post('/inscribirme/{taller}', [InscripcionController::class, 'store'])
        ->name('inscribirme');

    // Inscripciones - acceso diferenciado por rol
    Route::get('/inscripciones', InscripcionCrud::class)
        ->name('inscripciones.crud');
    
    // Talleres - admin y profesor (autorización vía TallerPolicy dentro del componente)
    Route::get('/talleres/crud', TallerCrud::class)
        ->name('talleres.crud');

    // Asistencia - admin y profesor (autorización vía AsistenciaPolicy/TallerPolicy)
    Route::get('/asistencia', AsistenciaCrud::class)
        ->name('asistencia.crud');

    // Configuración de perfil (Volt)
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';

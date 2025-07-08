<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Volt;
use App\Models\Taller;
use App\Models\User;
use App\Livewire\InscripcionCrud;
use App\Livewire\TallerCrud;
use App\Http\Controllers\ProfileController;

// Rutas públicas
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/talleres', function () {
    $talleres = Taller::with('inscripciones')
        ->where('activo', true)
        ->paginate(12);
    return view('talleres-publicos', compact('talleres'));
})->name('talleres.publicos');

// Probador de API
Route::get('/api-tester', function () {
    return view('api-tester');
})->name('api.tester');

// Rutas autenticadas
Route::middleware(['auth'])->group(function () {
    Route::view('dashboard', 'dashboard')
        ->name('dashboard');

    // Inscripción rápida desde talleres públicos
    Route::post('/inscribirme/{taller}', function (Taller $taller) {
        $user = Auth::user();
        
        // Buscar si ya existe una inscripción (cualquier estado)
        $inscripcionExistente = $user->inscripciones()
            ->where('taller_id', $taller->id)
            ->first();
            
        if ($inscripcionExistente) {
            // Si ya está confirmada, mostrar mensaje
            if ($inscripcionExistente->estado === 'confirmada') {
                return redirect()->back()->with('error', 'Ya estás inscrito en este taller');
            }
            
            // Si está cancelada o pendiente, reactivar la inscripción
            $inscripcionExistente->estado = 'confirmada';
            $inscripcionExistente->fecha_inscripcion = now();
            $inscripcionExistente->save();
            
            return redirect()->back()->with('mensaje', 'Te has reinscrito exitosamente en el taller: ' . $taller->nombre);
        }
        
        // Verificar cupo disponible
        $inscripcionesActivas = $taller->inscripciones()->where('estado', 'confirmada')->count();
        if ($inscripcionesActivas >= $taller->cupo_maximo) {
            return redirect()->back()->with('error', 'No hay cupo disponible para este taller');
        }
        
        // Crear nueva inscripción
        $user->inscripciones()->create([
            'taller_id' => $taller->id,
            'fecha_inscripcion' => now(),
            'estado' => 'confirmada'
        ]);
        
        return redirect()->back()->with('mensaje', 'Te has inscrito exitosamente en el taller: ' . $taller->nombre);
    })->name('inscribirme');

    // Inscripciones - acceso diferenciado por rol
    Route::get('/inscripciones', InscripcionCrud::class)
        ->name('inscripciones.crud');
    
    // Talleres - solo para admin (verificación directa)
    Route::get('/talleres/crud', TallerCrud::class)
        ->name('talleres.crud');

    // Perfil del usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Configuración de perfil (Volt)
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';

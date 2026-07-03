<?php

use App\Livewire\AsistenciaCrud;
use App\Models\Asistencia;
use App\Models\Inscripcion;
use App\Models\Taller;
use App\Models\User;
use Livewire\Livewire;

function crearTallerConInscripto(): array
{
    $taller = Taller::create([
        'nombre' => 'Taller de prueba',
        'descripcion' => 'Descripción',
        'categoria' => 'Tecnología',
        'fecha_inicio' => now(),
        'fecha_fin' => now()->addMonth(),
        'horario' => 'Lunes 10:00-12:00',
        'ubicacion' => 'Aula 1',
        'cupo_maximo' => 10,
        'activo' => true,
    ]);

    $estudiante = User::factory()->create(['role' => 'estudiante']);

    Inscripcion::create([
        'user_id' => $estudiante->id,
        'taller_id' => $taller->id,
        'fecha_inscripcion' => now(),
        'estado' => 'confirmada',
    ]);

    return [$taller, $estudiante];
}

test('un estudiante no puede acceder al control de asistencia', function () {
    $estudiante = User::factory()->create(['role' => 'estudiante']);

    $this->actingAs($estudiante)->get('/asistencia')->assertForbidden();
});

test('un admin puede registrar asistencia para los inscriptos de un taller', function () {
    [$taller, $estudiante] = crearTallerConInscripto();
    $admin = User::factory()->create(['role' => 'admin']);

    Livewire::actingAs($admin)
        ->test(AsistenciaCrud::class)
        ->set('tallerId', $taller->id)
        ->set('fecha', now()->format('Y-m-d'))
        ->set("estados.{$estudiante->id}", 'presente')
        ->call('guardar');

    expect(Asistencia::where('user_id', $estudiante->id)
        ->where('taller_id', $taller->id)
        ->where('estado', 'presente')
        ->exists())->toBeTrue();
});

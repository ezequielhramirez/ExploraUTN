<?php

use App\Livewire\AsistenciaCrud;
use App\Livewire\TallerCrud;
use App\Models\Inscripcion;
use App\Models\Taller;
use App\Models\User;
use Livewire\Livewire;

function crearTallerDe(?User $profesor = null, string $nombre = 'Taller de prueba'): Taller
{
    return Taller::create([
        'profesor_id' => $profesor?->id,
        'nombre' => $nombre,
        'descripcion' => 'Descripción',
        'categoria' => 'Tecnología',
        'fecha_inicio' => now(),
        'fecha_fin' => now()->addMonth(),
        'horario' => 'Lunes 10:00-12:00',
        'ubicacion' => 'Aula 1',
        'cupo_maximo' => 10,
        'activo' => true,
    ]);
}

test('un profesor puede acceder a talleres y asistencia', function () {
    $profesor = User::factory()->create(['role' => 'profesor']);

    $this->actingAs($profesor)->get('/talleres/crud')->assertOk();
    $this->actingAs($profesor)->get('/asistencia')->assertOk();
});

test('un profesor solo ve sus propios talleres en la gestión', function () {
    $profesor = User::factory()->create(['role' => 'profesor']);
    $otroProfesor = User::factory()->create(['role' => 'profesor']);

    $tallerPropio = crearTallerDe($profesor, 'Taller propio');
    $tallerAjeno = crearTallerDe($otroProfesor, 'Taller ajeno');

    Livewire::actingAs($profesor)
        ->test(TallerCrud::class)
        ->assertSee($tallerPropio->nombre)
        ->assertDontSee($tallerAjeno->nombre);
});

test('un profesor no puede editar ni eliminar el taller de otro profesor', function () {
    $profesor = User::factory()->create(['role' => 'profesor']);
    $otroProfesor = User::factory()->create(['role' => 'profesor']);
    $tallerAjeno = crearTallerDe($otroProfesor);

    expect($profesor->can('update', $tallerAjeno))->toBeFalse();
    expect($profesor->can('delete', $tallerAjeno))->toBeFalse();
    expect($otroProfesor->can('update', $tallerAjeno))->toBeTrue();
});

test('al crear un taller, un profesor queda asignado automáticamente como su profesor', function () {
    $profesor = User::factory()->create(['role' => 'profesor']);

    Livewire::actingAs($profesor)
        ->test(TallerCrud::class)
        ->set('nombre', 'Taller nuevo')
        ->set('descripcion', 'Descripción')
        ->set('categoria', 'Tecnología')
        ->set('fecha_inicio', now()->format('Y-m-d'))
        ->set('fecha_fin', now()->addMonth()->format('Y-m-d'))
        ->set('horario', 'Lunes 10:00-12:00')
        ->set('ubicacion', 'Aula 1')
        ->set('cupo_maximo', 10)
        ->call('save');

    $taller = Taller::where('nombre', 'Taller nuevo')->first();

    expect($taller)->not->toBeNull();
    expect($taller->profesor_id)->toBe($profesor->id);
});

test('un profesor no puede tomar asistencia de un taller que no es suyo', function () {
    $profesor = User::factory()->create(['role' => 'profesor']);
    $otroProfesor = User::factory()->create(['role' => 'profesor']);
    $tallerAjeno = crearTallerDe($otroProfesor);

    $estudiante = User::factory()->create(['role' => 'estudiante']);
    Inscripcion::create([
        'user_id' => $estudiante->id,
        'taller_id' => $tallerAjeno->id,
        'fecha_inscripcion' => now(),
        'estado' => 'confirmada',
    ]);

    Livewire::actingAs($profesor)
        ->test(AsistenciaCrud::class)
        ->set('tallerId', $tallerAjeno->id)
        ->set('fecha', now()->format('Y-m-d'))
        ->set("estados.{$estudiante->id}", 'presente')
        ->call('guardar')
        ->assertForbidden();
});

test('un estudiante no puede acceder a la gestión de talleres ni asistencia', function () {
    $estudiante = User::factory()->create(['role' => 'estudiante']);

    $this->actingAs($estudiante)->get('/talleres/crud')->assertForbidden();
    $this->actingAs($estudiante)->get('/asistencia')->assertForbidden();
});

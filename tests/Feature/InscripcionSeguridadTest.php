<?php

use App\Models\Inscripcion;
use App\Models\Taller;
use App\Models\User;

function crearTaller(array $overrides = []): Taller
{
    return Taller::create(array_merge([
        'nombre' => 'Taller de prueba',
        'descripcion' => 'Descripción de prueba',
        'categoria' => 'Tecnología',
        'fecha_inicio' => now()->addDay(),
        'fecha_fin' => now()->addMonth(),
        'horario' => 'Lunes 10:00-12:00',
        'ubicacion' => 'Aula 1',
        'cupo_maximo' => 1,
        'activo' => true,
    ], $overrides));
}

test('un invitado no puede inscribirse vía la API', function () {
    $taller = crearTaller();

    $response = $this->postJson('/api/v1/inscripciones', ['taller_id' => $taller->id]);

    $response->assertStatus(401);
});

test('un usuario autenticado solo puede inscribirse a sí mismo, no a otro user_id', function () {
    $atacante = User::factory()->create();
    $victima = User::factory()->create();
    $taller = crearTaller();

    // Antes del fix, enviar un user_id ajeno permitía inscribir a otra persona.
    $response = $this->actingAs($atacante)->postJson('/api/v1/inscripciones', [
        'taller_id' => $taller->id,
        'user_id' => $victima->id,
    ]);

    $response->assertStatus(201);

    expect(Inscripcion::where('taller_id', $taller->id)->where('user_id', $atacante->id)->exists())->toBeTrue();
    expect(Inscripcion::where('taller_id', $taller->id)->where('user_id', $victima->id)->exists())->toBeFalse();
});

test('no se puede inscribir dos veces ni superar el cupo', function () {
    $user = User::factory()->create();
    $otro = User::factory()->create();
    $taller = crearTaller(['cupo_maximo' => 1]);

    $this->actingAs($user)->postJson('/api/v1/inscripciones', ['taller_id' => $taller->id])
        ->assertStatus(201);

    $this->actingAs($user)->postJson('/api/v1/inscripciones', ['taller_id' => $taller->id])
        ->assertStatus(400);

    $this->actingAs($otro)->postJson('/api/v1/inscripciones', ['taller_id' => $taller->id])
        ->assertStatus(400);
});

test('un estudiante no puede acceder al CRUD de talleres', function () {
    $estudiante = User::factory()->create(['role' => 'estudiante']);

    $this->actingAs($estudiante)->get('/talleres/crud')->assertForbidden();
});

test('un admin puede acceder al CRUD de talleres', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get('/talleres/crud')->assertOk();
});

test('un estudiante no puede editar la inscripción de otro estudiante', function () {
    $estudiante = User::factory()->create(['role' => 'estudiante']);
    $otro = User::factory()->create(['role' => 'estudiante']);
    $taller = crearTaller();

    $inscripcion = Inscripcion::create([
        'user_id' => $otro->id,
        'taller_id' => $taller->id,
        'fecha_inscripcion' => now(),
        'estado' => 'confirmada',
    ]);

    expect($estudiante->can('update', $inscripcion))->toBeFalse();
    expect($otro->can('update', $inscripcion))->toBeTrue();
});

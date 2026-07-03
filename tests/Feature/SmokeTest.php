<?php

use App\Models\User;

test('la página pública de talleres carga sin errores', function () {
    $this->get('/talleres')->assertOk();
});

test('la página pública de talleres filtra por categoría', function () {
    \App\Models\Taller::create([
        'nombre' => 'Taller A', 'descripcion' => 'Desc', 'categoria' => 'Tecnología',
        'fecha_inicio' => now(), 'fecha_fin' => now()->addMonth(), 'horario' => 'Lunes',
        'ubicacion' => 'Aula 1', 'cupo_maximo' => 10, 'activo' => true,
    ]);
    \App\Models\Taller::create([
        'nombre' => 'Taller B', 'descripcion' => 'Desc', 'categoria' => 'Arte',
        'fecha_inicio' => now(), 'fecha_fin' => now()->addMonth(), 'horario' => 'Martes',
        'ubicacion' => 'Aula 2', 'cupo_maximo' => 10, 'activo' => true,
    ]);

    $response = $this->get('/talleres?categoria=Arte');

    $response->assertOk()->assertSee('Taller B')->assertDontSee('Taller A');
});

test('un estudiante puede ver sus inscripciones', function () {
    $estudiante = User::factory()->create(['role' => 'estudiante']);

    $this->actingAs($estudiante)->get('/inscripciones')->assertOk();
});

test('un admin puede ver la gestión de inscripciones y asistencia', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get('/inscripciones')->assertOk();
    $this->actingAs($admin)->get('/asistencia')->assertOk();
    $this->actingAs($admin)->get('/talleres/crud')->assertOk();
});

test('el dashboard de admin muestra las tarjetas de estadísticas', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get('/dashboard')
        ->assertOk()
        ->assertSee('Total Talleres')
        ->assertSee('Control de Asistencia');
});

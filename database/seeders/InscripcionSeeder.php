<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InscripcionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener usuarios estudiantes y talleres
        $estudiantes = \App\Models\User::where('role', 'estudiante')->get();
        $talleres = \App\Models\Taller::all();

        // Crear inscripciones aleatorias pero realistas
        $inscripciones = [
            // Taller de Robótica (ID: 1)
            ['user_id' => 2, 'taller_id' => 1, 'fecha_inscripcion' => now()->subDays(30), 'estado' => 'confirmada'],
            ['user_id' => 3, 'taller_id' => 1, 'fecha_inscripcion' => now()->subDays(28), 'estado' => 'confirmada'],
            ['user_id' => 4, 'taller_id' => 1, 'fecha_inscripcion' => now()->subDays(25), 'estado' => 'confirmada'],
            ['user_id' => 5, 'taller_id' => 1, 'fecha_inscripcion' => now()->subDays(22), 'estado' => 'confirmada'],
            ['user_id' => 6, 'taller_id' => 1, 'fecha_inscripcion' => now()->subDays(20), 'estado' => 'confirmada'],
            ['user_id' => 7, 'taller_id' => 1, 'fecha_inscripcion' => now()->subDays(18), 'estado' => 'confirmada'],
            ['user_id' => 8, 'taller_id' => 1, 'fecha_inscripcion' => now()->subDays(15), 'estado' => 'confirmada'],
            
            // Taller de Desarrollo Web (ID: 2)
            ['user_id' => 2, 'taller_id' => 2, 'fecha_inscripcion' => now()->subDays(25), 'estado' => 'confirmada'],
            ['user_id' => 9, 'taller_id' => 2, 'fecha_inscripcion' => now()->subDays(23), 'estado' => 'confirmada'],
            ['user_id' => 10, 'taller_id' => 2, 'fecha_inscripcion' => now()->subDays(21), 'estado' => 'confirmada'],
            ['user_id' => 11, 'taller_id' => 2, 'fecha_inscripcion' => now()->subDays(19), 'estado' => 'confirmada'],
            ['user_id' => 12, 'taller_id' => 2, 'fecha_inscripcion' => now()->subDays(17), 'estado' => 'confirmada'],
            ['user_id' => 13, 'taller_id' => 2, 'fecha_inscripcion' => now()->subDays(15), 'estado' => 'confirmada'],
            ['user_id' => 3, 'taller_id' => 2, 'fecha_inscripcion' => now()->subDays(12), 'estado' => 'confirmada'],
            ['user_id' => 4, 'taller_id' => 2, 'fecha_inscripcion' => now()->subDays(10), 'estado' => 'confirmada'],
            
            // Taller de Emprendimiento (ID: 3)
            ['user_id' => 5, 'taller_id' => 3, 'fecha_inscripcion' => now()->subDays(20), 'estado' => 'confirmada'],
            ['user_id' => 6, 'taller_id' => 3, 'fecha_inscripcion' => now()->subDays(18), 'estado' => 'confirmada'],
            ['user_id' => 7, 'taller_id' => 3, 'fecha_inscripcion' => now()->subDays(16), 'estado' => 'confirmada'],
            ['user_id' => 8, 'taller_id' => 3, 'fecha_inscripcion' => now()->subDays(14), 'estado' => 'confirmada'],
            ['user_id' => 9, 'taller_id' => 3, 'fecha_inscripcion' => now()->subDays(12), 'estado' => 'confirmada'],
            ['user_id' => 10, 'taller_id' => 3, 'fecha_inscripcion' => now()->subDays(10), 'estado' => 'confirmada'],
            
            // Taller de Fotografía Digital (ID: 4)
            ['user_id' => 11, 'taller_id' => 4, 'fecha_inscripcion' => now()->subDays(15), 'estado' => 'confirmada'],
            ['user_id' => 12, 'taller_id' => 4, 'fecha_inscripcion' => now()->subDays(13), 'estado' => 'confirmada'],
            ['user_id' => 13, 'taller_id' => 4, 'fecha_inscripcion' => now()->subDays(11), 'estado' => 'confirmada'],
            ['user_id' => 2, 'taller_id' => 4, 'fecha_inscripcion' => now()->subDays(9), 'estado' => 'confirmada'],
            ['user_id' => 3, 'taller_id' => 4, 'fecha_inscripcion' => now()->subDays(7), 'estado' => 'confirmada'],
            
            // Taller de Inglés Técnico (ID: 5)
            ['user_id' => 4, 'taller_id' => 5, 'fecha_inscripcion' => now()->subDays(35), 'estado' => 'confirmada'],
            ['user_id' => 5, 'taller_id' => 5, 'fecha_inscripcion' => now()->subDays(33), 'estado' => 'confirmada'],
            ['user_id' => 6, 'taller_id' => 5, 'fecha_inscripcion' => now()->subDays(31), 'estado' => 'confirmada'],
            ['user_id' => 7, 'taller_id' => 5, 'fecha_inscripcion' => now()->subDays(29), 'estado' => 'confirmada'],
            ['user_id' => 8, 'taller_id' => 5, 'fecha_inscripcion' => now()->subDays(27), 'estado' => 'confirmada'],
            ['user_id' => 9, 'taller_id' => 5, 'fecha_inscripcion' => now()->subDays(25), 'estado' => 'confirmada'],
            
            // Algunas inscripciones pendientes
            ['user_id' => 10, 'taller_id' => 1, 'fecha_inscripcion' => now()->subDays(5), 'estado' => 'pendiente'],
            ['user_id' => 11, 'taller_id' => 5, 'fecha_inscripcion' => now()->subDays(3), 'estado' => 'pendiente'],
            ['user_id' => 12, 'taller_id' => 3, 'fecha_inscripcion' => now()->subDays(2), 'estado' => 'pendiente'],
            
            // Algunas inscripciones canceladas
            ['user_id' => 13, 'taller_id' => 1, 'fecha_inscripcion' => now()->subDays(40), 'estado' => 'cancelada'],
            ['user_id' => 2, 'taller_id' => 3, 'fecha_inscripcion' => now()->subDays(35), 'estado' => 'cancelada'],
        ];

        foreach ($inscripciones as $inscripcion) {
            \App\Models\Inscripcion::create($inscripcion);
        }
    }
}

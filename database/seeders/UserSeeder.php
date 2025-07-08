<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario administrador
        \App\Models\User::create([
            'name' => 'Administrador UTN',
            'email' => 'admin@utn.edu.ar',
            'email_verified_at' => now(),
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            'role' => 'admin'
        ]);

        // Crear usuarios estudiantes de ejemplo
        $estudiantes = [
            ['name' => 'Betiana Ramírez Hermosa', 'email' => 'betiana.ramirez@estudiante.utn.edu.ar'],
            ['name' => 'Ezequiel Ramírez Hermosa', 'email' => 'ezequiel.ramirez@estudiante.utn.edu.ar'],
            ['name' => 'María López', 'email' => 'maria.lopez@estudiante.utn.edu.ar'],
            ['name' => 'Juan Pérez', 'email' => 'juan.perez@estudiante.utn.edu.ar'],
            ['name' => 'Lucía Fernández', 'email' => 'lucia.fernandez@estudiante.utn.edu.ar'],
            ['name' => 'Diego Rodríguez', 'email' => 'diego.rodriguez@estudiante.utn.edu.ar'],
            ['name' => 'Sofía Morales', 'email' => 'sofia.morales@estudiante.utn.edu.ar'],
            ['name' => 'Mateo Silva', 'email' => 'mateo.silva@estudiante.utn.edu.ar'],
            ['name' => 'Valentina Castro', 'email' => 'valentina.castro@estudiante.utn.edu.ar'],
            ['name' => 'Sebastián Herrera', 'email' => 'sebastian.herrera@estudiante.utn.edu.ar'],
            ['name' => 'Camila Vargas', 'email' => 'camila.vargas@estudiante.utn.edu.ar'],
            ['name' => 'Gabriel Ruiz', 'email' => 'gabriel.ruiz@estudiante.utn.edu.ar']
        ];

        foreach ($estudiantes as $estudiante) {
            \App\Models\User::create([
                'name' => $estudiante['name'],
                'email' => $estudiante['email'],
                'email_verified_at' => now(),
                'password' => \Illuminate\Support\Facades\Hash::make('estudiante123'),
                'role' => 'estudiante'
            ]);
        }
    }
}

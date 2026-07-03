<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Las carreras asignadas a cada estudiante son reales de la UTN
     * Facultad Regional Formosa.
     */
    public function run(): void
    {
        // Usuario administrador
        User::create([
            'name' => 'Administrador UTN',
            'email' => 'admin@utn.edu.ar',
            'email_verified_at' => now(),
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'telefono' => '+54 362 443-2683',
        ]);

        // Estudiantes de ejemplo, cada uno con una carrera real de la FRRE
        $estudiantes = [
            ['name' => 'Betiana Ramírez Hermosa', 'email' => 'betiana.ramirez@estudiante.utn.edu.ar', 'carrera' => 'Tecnicatura Universitaria en Programación', 'anio_cursado' => 2, 'nacimiento' => '2003-04-12'],
            ['name' => 'Ezequiel Ramírez Hermosa', 'email' => 'ezequiel.ramirez@estudiante.utn.edu.ar', 'carrera' => 'Tecnicatura Universitaria en Programación', 'anio_cursado' => 2, 'nacimiento' => '2002-11-30'],
            ['name' => 'María López', 'email' => 'maria.lopez@estudiante.utn.edu.ar', 'carrera' => 'Ingeniería en Sistemas de Información', 'anio_cursado' => 3, 'nacimiento' => '2001-06-18'],
            ['name' => 'Juan Pérez', 'email' => 'juan.perez@estudiante.utn.edu.ar', 'carrera' => 'Ingeniería Electromecánica', 'anio_cursado' => 4, 'nacimiento' => '2000-02-25'],
            ['name' => 'Lucía Fernández', 'email' => 'lucia.fernandez@estudiante.utn.edu.ar', 'carrera' => 'Ingeniería Química', 'anio_cursado' => 1, 'nacimiento' => '2005-09-09'],
            ['name' => 'Diego Rodríguez', 'email' => 'diego.rodriguez@estudiante.utn.edu.ar', 'carrera' => 'Licenciatura en Administración Rural', 'anio_cursado' => 2, 'nacimiento' => '2003-12-03'],
            ['name' => 'Sofía Morales', 'email' => 'sofia.morales@estudiante.utn.edu.ar', 'carrera' => 'Tecnicatura Universitaria en Mecatrónica', 'anio_cursado' => 1, 'nacimiento' => '2004-07-21'],
            ['name' => 'Mateo Silva', 'email' => 'mateo.silva@estudiante.utn.edu.ar', 'carrera' => 'Ingeniería en Sistemas de Información', 'anio_cursado' => 5, 'nacimiento' => '1999-05-14'],
            ['name' => 'Valentina Castro', 'email' => 'valentina.castro@estudiante.utn.edu.ar', 'carrera' => 'Tecnicatura Universitaria en Operación y Mantenimiento de Redes Eléctricas', 'anio_cursado' => 2, 'nacimiento' => '2002-08-27'],
            ['name' => 'Sebastián Herrera', 'email' => 'sebastian.herrera@estudiante.utn.edu.ar', 'carrera' => 'Ingeniería Electromecánica', 'anio_cursado' => 3, 'nacimiento' => '2001-10-05'],
            ['name' => 'Camila Vargas', 'email' => 'camila.vargas@estudiante.utn.edu.ar', 'carrera' => 'Tecnicatura Universitaria en Logística', 'anio_cursado' => 1, 'nacimiento' => '2004-03-16'],
            ['name' => 'Gabriel Ruiz', 'email' => 'gabriel.ruiz@estudiante.utn.edu.ar', 'carrera' => 'Ingeniería en Sistemas de Información', 'anio_cursado' => 2, 'nacimiento' => '2003-01-22'],
        ];

        foreach ($estudiantes as $index => $estudiante) {
            User::create([
                'name' => $estudiante['name'],
                'email' => $estudiante['email'],
                'email_verified_at' => now(),
                'password' => Hash::make('estudiante123'),
                'role' => 'estudiante',
                'carrera' => $estudiante['carrera'],
                'anio_cursado' => $estudiante['anio_cursado'],
                'fecha_nacimiento' => $estudiante['nacimiento'],
                'telefono' => sprintf('+54 9 362 %03d-%04d', 400 + $index, 1000 + $index * 37),
            ]);
        }

        // Profesores a cargo de talleres. Se crean al final para no correr los
        // IDs de los estudiantes, que InscripcionSeeder referencia por número fijo.
        $profesores = [
            ['name' => 'Marcos Benítez', 'email' => 'marcos.benitez@frfo.utn.edu.ar', 'telefono' => '+54 9 362 444-1010'],
            ['name' => 'Patricia Sosa', 'email' => 'patricia.sosa@frfo.utn.edu.ar', 'telefono' => '+54 9 362 444-2020'],
        ];

        foreach ($profesores as $profesor) {
            User::create([
                'name' => $profesor['name'],
                'email' => $profesor['email'],
                'email_verified_at' => now(),
                'password' => Hash::make('profesor123'),
                'role' => 'profesor',
                'telefono' => $profesor['telefono'],
            ]);
        }
    }
}

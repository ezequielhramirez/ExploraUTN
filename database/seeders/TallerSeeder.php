<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Taller;
use App\Models\User;

class TallerSeeder extends Seeder
{
    public function run(): void
    {
        $profesores = User::where('role', 'profesor')->orderBy('id')->pluck('id');

        // Crear talleres extracurriculares
        $talleres = [
            [
                'nombre' => 'Taller de Robótica',
                'descripcion' => 'Aprende a construir y programar robots utilizando Arduino y sensores diversos.',
                'categoria' => 'Tecnología',
                'fecha_inicio' => '2025-08-01',
                'fecha_fin' => '2025-12-15',
                'horario' => 'Martes y Jueves 14:00-16:00',
                'ubicacion' => 'Laboratorio de Electrónica - Piso 3',
                'cupo_maximo' => 20,
                'activo' => true,
                'profesor_id' => $profesores->get(0),
            ],
            [
                'nombre' => 'Taller de Desarrollo Web',
                'descripcion' => 'Curso práctico para aprender desarrollo web con HTML, CSS, JavaScript y PHP.',
                'categoria' => 'Programación',
                'fecha_inicio' => '2025-08-15',
                'fecha_fin' => '2025-12-20',
                'horario' => 'Lunes y Miércoles 16:00-18:00',
                'ubicacion' => 'Aula de Informática 205',
                'cupo_maximo' => 25,
                'activo' => true,
                'profesor_id' => $profesores->get(0),
            ],
            [
                'nombre' => 'Taller de Emprendimiento',
                'descripcion' => 'Desarrolla habilidades empresariales y aprende a crear tu propio negocio.',
                'categoria' => 'Negocios',
                'fecha_inicio' => '2025-09-01',
                'fecha_fin' => '2025-11-30',
                'horario' => 'Viernes 18:00-20:00',
                'ubicacion' => 'Aula Magna - Piso 1',
                'cupo_maximo' => 30,
                'activo' => true
            ],
            [
                'nombre' => 'Taller de Fotografía Digital',
                'descripcion' => 'Aprende técnicas de fotografía y edición digital para proyectos creativos.',
                'categoria' => 'Arte',
                'fecha_inicio' => '2025-08-20',
                'fecha_fin' => '2025-11-15',
                'horario' => 'Sábados 10:00-12:00',
                'ubicacion' => 'Estudio de Arte - Piso 2',
                'cupo_maximo' => 15,
                'activo' => true
            ],
            [
                'nombre' => 'Taller de Inglés Técnico',
                'descripcion' => 'Mejora tu nivel de inglés enfocado en terminología técnica e ingeniería.',
                'categoria' => 'Idiomas',
                'fecha_inicio' => '2025-07-15',
                'fecha_fin' => '2025-12-10',
                'horario' => 'Martes y Jueves 19:00-20:30',
                'ubicacion' => 'Aula de Idiomas 301',
                'cupo_maximo' => 20,
                'activo' => true
            ],
            [
                'nombre' => 'Taller de Inteligencia Artificial',
                'descripcion' => 'Introducción a Machine Learning y Deep Learning con Python.',
                'categoria' => 'Tecnología',
                'fecha_inicio' => '2025-09-15',
                'fecha_fin' => '2025-12-01',
                'horario' => 'Miércoles y Viernes 18:00-20:00',
                'ubicacion' => 'Laboratorio de Cómputo - Piso 4',
                'cupo_maximo' => 18,
                'activo' => true,
                'profesor_id' => $profesores->get(1),
            ],
            [
                'nombre' => 'Taller de Diseño Gráfico',
                'descripcion' => 'Aprende herramientas de diseño digital como Photoshop, Illustrator y Figma.',
                'categoria' => 'Arte',
                'fecha_inicio' => '2025-08-05',
                'fecha_fin' => '2025-11-20',
                'horario' => 'Lunes y Miércoles 20:00-22:00',
                'ubicacion' => 'Aula de Diseño - Piso 2',
                'cupo_maximo' => 22,
                'activo' => true
            ],
            [
                'nombre' => 'Taller de Sustentabilidad',
                'descripcion' => 'Proyectos de energía renovable y tecnologías verdes.',
                'categoria' => 'Medio Ambiente',
                'fecha_inicio' => '2025-09-10',
                'fecha_fin' => '2025-11-25',
                'horario' => 'Jueves 16:00-18:00',
                'ubicacion' => 'Laboratorio de Química - Piso 1',
                'cupo_maximo' => 16,
                'activo' => true
            ]
        ];

        foreach ($talleres as $taller) {
            Taller::create($taller);
        }
    }
}

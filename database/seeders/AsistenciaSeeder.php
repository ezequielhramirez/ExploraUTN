<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Asistencia;
use App\Models\Inscripcion;

class AsistenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear asistencias para el Taller de Inglés Técnico (ID: 5) que ya comenzó
        $inscripcionesIngles = Inscripcion::where('taller_id', 5)
                                         ->where('estado', 'confirmada')
                                         ->get();

        $fechas_asistencia = [
            '2025-07-16', // Primer día después del inicio
            '2025-07-18', // Segundo día (jueves)
            '2025-07-23', // Martes siguiente
            '2025-07-25', // Jueves siguiente
            '2025-07-30', // Martes siguiente
            '2025-08-01', // Jueves siguiente
            '2025-08-06', // Martes siguiente
        ];

        foreach ($inscripcionesIngles as $inscripcion) {
            foreach ($fechas_asistencia as $fecha) {
                // Solo crear asistencias para fechas que ya pasaron (hasta hoy)
                if ($fecha <= now()->format('Y-m-d')) {
                    // 85% presente, 15% ausente
                    $estado = rand(1, 100) <= 85 ? 'presente' : 'ausente';
                    
                    $observacion = '';
                    if ($estado === 'ausente') {
                        $observaciones = [
                            'Justificó la ausencia por examen',
                            'Falta sin justificar',
                            'Problema de salud',
                            'Compromiso familiar',
                            'Llegada tardía'
                        ];
                        $observacion = $observaciones[array_rand($observaciones)];
                    }

                    Asistencia::create([
                        'user_id' => $inscripcion->user_id,
                        'taller_id' => $inscripcion->taller_id,
                        'fecha' => $fecha,
                        'estado' => $estado,
                        'observaciones' => $observacion
                    ]);
                }
            }
        }

        // Crear algunas asistencias adicionales para otros talleres con fechas ajustadas
        $asistencias_adicionales = [
            // Taller de Robótica (algunas clases ya comenzaron)
            ['user_id' => 2, 'taller_id' => 1, 'fecha' => '2025-07-08', 'estado' => 'presente'],
            ['user_id' => 3, 'taller_id' => 1, 'fecha' => '2025-07-08', 'estado' => 'presente'],
            ['user_id' => 4, 'taller_id' => 1, 'fecha' => '2025-07-08', 'estado' => 'ausente', 'observaciones' => 'Examen parcial'],
            
            // Taller de Fotografía (algunas clases ya comenzaron)
            ['user_id' => 11, 'taller_id' => 4, 'fecha' => '2025-07-06', 'estado' => 'presente'],
            ['user_id' => 12, 'taller_id' => 4, 'fecha' => '2025-07-06', 'estado' => 'presente'],
        ];

        foreach ($asistencias_adicionales as $asistencia) {
            Asistencia::create($asistencia);
        }
    }
}

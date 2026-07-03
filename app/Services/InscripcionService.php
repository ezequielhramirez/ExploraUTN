<?php

namespace App\Services;

use App\Models\Inscripcion;
use App\Models\Taller;
use App\Models\User;
use RuntimeException;

/**
 * Única fuente de verdad para inscribir usuarios a talleres.
 *
 * Antes esta lógica estaba duplicada (con reglas ligeramente distintas) en
 * el closure de routes/web.php y en TallerApiController::inscribir().
 */
class InscripcionService
{
    /**
     * Inscribe (o reactiva) a un usuario en un taller.
     *
     * @throws RuntimeException si el taller no está activo o no hay cupo disponible.
     */
    public function inscribir(User $user, Taller $taller): Inscripcion
    {
        if (! $taller->activo) {
            throw new RuntimeException('El taller no está activo.');
        }

        if (! $user->esEstudiante()) {
            throw new RuntimeException('Sólo los estudiantes pueden inscribirse en los talleres.');
        }

        $inscripcionExistente = Inscripcion::where('user_id', $user->id)
            ->where('taller_id', $taller->id)
            ->first();

        if ($inscripcionExistente) {
            if ($inscripcionExistente->estado === 'confirmada') {
                throw new RuntimeException('Ya estás inscrito en este taller.');
            }

            if ($this->cuposDisponibles($taller) <= 0) {
                throw new RuntimeException('No hay cupo disponible para este taller.');
            }

            $inscripcionExistente->update([
                'estado' => 'confirmada',
                'fecha_inscripcion' => now(),
            ]);

            return $inscripcionExistente;
        }

        if ($this->cuposDisponibles($taller) <= 0) {
            throw new RuntimeException('No hay cupo disponible para este taller.');
        }

        return $taller->inscripciones()->create([
            'user_id' => $user->id,
            'fecha_inscripcion' => now(),
            'estado' => 'confirmada',
        ]);
    }

    public function cuposDisponibles(Taller $taller): int
    {
        $confirmadas = $taller->inscripciones()->where('estado', 'confirmada')->count();

        return max(0, $taller->cupo_maximo - $confirmadas);
    }
}

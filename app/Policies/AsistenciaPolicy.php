<?php

namespace App\Policies;

use App\Models\Asistencia;
use App\Models\User;

class AsistenciaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esAdmin() || $user->esProfesor();
    }

    public function create(User $user): bool
    {
        return $user->esAdmin() || $user->esProfesor();
    }

    public function update(User $user, Asistencia $asistencia): bool
    {
        return $user->esAdmin() || ($user->esProfesor() && $asistencia->taller->profesor_id === $user->id);
    }

    public function delete(User $user, Asistencia $asistencia): bool
    {
        return $user->esAdmin() || ($user->esProfesor() && $asistencia->taller->profesor_id === $user->id);
    }
}

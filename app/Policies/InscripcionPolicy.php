<?php

namespace App\Policies;

use App\Models\Inscripcion;
use App\Models\User;

class InscripcionPolicy
{
    public function viewAny(User $user): bool
    {
        // Todos los roles tienen acceso al componente, el filtro de datos se hace en el render.
        return true;
    }

    public function view(User $user, Inscripcion $inscripcion): bool
    {
        return $user->esAdmin() 
            || $inscripcion->user_id === $user->id
            || ($user->esProfesor() && $inscripcion->taller->profesor_id === $user->id);
    }

    public function update(User $user, Inscripcion $inscripcion): bool
    {
        return $user->esAdmin() 
            || $inscripcion->user_id === $user->id
            || ($user->esProfesor() && $inscripcion->taller->profesor_id === $user->id);
    }

    public function delete(User $user, Inscripcion $inscripcion): bool
    {
        return $user->esAdmin() 
            || $inscripcion->user_id === $user->id
            || ($user->esProfesor() && $inscripcion->taller->profesor_id === $user->id);
    }
}

<?php

namespace App\Policies;

use App\Models\Taller;
use App\Models\User;

class TallerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esAdmin() || $user->esProfesor();
    }

    public function create(User $user): bool
    {
        return $user->esAdmin() || $user->esProfesor();
    }

    public function update(User $user, Taller $taller): bool
    {
        return $user->esAdmin() || ($user->esProfesor() && $taller->profesor_id === $user->id);
    }

    public function delete(User $user, Taller $taller): bool
    {
        return $user->esAdmin() || ($user->esProfesor() && $taller->profesor_id === $user->id);
    }
}

<?php

namespace App\Policies;

use App\Models\Alquiler;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AlquilerPolicy
{
    public function view(User $user, Alquiler $alquiler): Response
    {
        return $this->permitirSiEsDeSuCancha($user, $alquiler);
    }

    // Reprogramar, cobrar y cancelar
    public function gestionar(User $user, Alquiler $alquiler): Response
    {
        return $this->permitirSiEsDeSuCancha($user, $alquiler);
    }

    private function permitirSiEsDeSuCancha(User $user, Alquiler $alquiler): Response
    {
        return $user->atiende($alquiler->cancha_id)
            ? Response::allow()
            : Response::deny('Este alquiler es de otra cancha.');
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InscripcionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'usuario' => $this->user->name,
            'email' => $this->user->email,
            'taller' => $this->whenLoaded('taller', fn () => $this->taller->nombre),
            'fecha_inscripcion' => $this->fecha_inscripcion?->format('Y-m-d H:i:s'),
            'estado' => $this->estado,
        ];
    }
}

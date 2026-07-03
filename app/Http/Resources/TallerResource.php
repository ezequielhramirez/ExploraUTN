<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TallerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Los cupos solo se descuentan por inscripciones "confirmada", igual que InscripcionService.
        $confirmadas = $this->inscripciones->where('estado', 'confirmada')->count();

        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'categoria' => $this->categoria,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'horario' => $this->horario,
            'ubicacion' => $this->ubicacion,
            'cupo_maximo' => $this->cupo_maximo,
            'cupos_disponibles' => max(0, $this->cupo_maximo - $confirmadas),
            'inscripciones_count' => $this->inscripciones->count(),
            'activo' => $this->activo,
        ];
    }
}

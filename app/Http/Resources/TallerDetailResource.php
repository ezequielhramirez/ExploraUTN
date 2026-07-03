<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class TallerDetailResource extends TallerResource
{
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'inscripciones' => InscripcionResource::collection($this->inscripciones),
            'total_inscripciones' => $this->inscripciones->count(),
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CursoResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'           => $this->id,
            'nombre_curso' => $this->nombre_curso,
            'codigo_curso' => $this->codigo_curso,
            'creditos'     => $this->creditos,
            'descripcion'  => $this->descripcion,
        ];
    }
}
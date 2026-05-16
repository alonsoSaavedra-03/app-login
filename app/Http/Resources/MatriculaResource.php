<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MatriculaResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id_matricula'   => $this->id_matricula,
            'alumno'         => $this->whenLoaded('alumno', fn() => $this->alumno->nombre . ' ' . $this->alumno->apellidos),
            'curso'          => $this->whenLoaded('curso',  fn() => $this->curso->nombre_curso),
            'profesor'       => $this->whenLoaded('profesor', fn() => $this->profesor?->nombre . ' ' . $this->profesor?->apellidos),
            'semestre'       => $this->semestre,
            'fecha_matricula'=> $this->fecha_matricula,
            'nota_final'     => $this->nota_final,
            'estado'         => $this->estado,
        ];
    }
}
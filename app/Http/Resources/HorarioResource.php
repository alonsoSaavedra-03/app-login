<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HorarioResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id_horario'  => $this->id_horario,
            'id_curso'    => $this->id_curso,
            'curso'       => $this->whenLoaded('curso', fn() => $this->curso->nombre_curso),
            'dia_semana'  => $this->dia_semana,
            'hora_inicio' => $this->hora_inicio,
            'hora_fin'    => $this->hora_fin,
        ];
    }
}
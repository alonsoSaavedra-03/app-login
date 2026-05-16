<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AlumnoResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'               => $this->id,
            'nombre'           => $this->nombre,
            'apellidos'        => $this->apellidos,
            'fecha_nacimiento' => $this->fecha_nacimiento,
            'dni'              => $this->dni,
            'direccion'        => $this->direccion,
            'telefono'         => $this->telefono,
            'email'            => $this->email,
            'estado_matricula' => $this->estado_matricula,
        ];
    }
}
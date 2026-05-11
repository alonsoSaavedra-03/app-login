<?php

namespace App\Models;

use App\Models\Matricula;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    protected $fillable = [
        'nombre',
        'apellidos',
        'fecha_nacimiento',
        'dni',
        'direccion',
        'telefono',
        'email',
        'estado_matricula'
    ];

    public function matriculas()
    {
        return $this->hasMany(Matricula::class, 'id_alumno', 'id');
    }
}
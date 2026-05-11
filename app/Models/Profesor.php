<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profesor extends Model
{
    protected $table = 'profesors';

    protected $fillable = [
        'nombre',
        'apellidos',
        'especialidad'
    ];

    public function matriculas()
    {
        return $this->hasMany(Matricula::class, 'id_profesor', 'id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $primaryKey = 'id_horario';

    protected $fillable = [
        'id_curso',
        'dia_semana',
        'hora_inicio',
        'hora_fin'
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'id_curso', 'id');
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class, 'id_horario', 'id_horario');
    }
}
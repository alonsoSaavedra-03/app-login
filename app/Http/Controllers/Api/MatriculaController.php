<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MatriculaResource;
use App\Models\Matricula;
use Illuminate\Http\Request;

class MatriculaController extends Controller
{
    public function toArray($request)
    {
        return [
            'id_matricula'    => $this->id_matricula,
            'id_alumno'       => $this->id_alumno,
            'id_curso'        => $this->id_curso,
            'id_profesor'     => $this->id_profesor,
            'id_horario'      => $this->id_horario,
            'alumno'          => $this->whenLoaded('alumno', 
            fn() => $this->alumno->nombre . ' ' . $this->alumno->apellidos),
            'curso'           => $this->whenLoaded('curso',  fn() => $this->curso->nombre_curso),
            'profesor'        => $this->whenLoaded('profesor', fn() => $this->profesor?->nombre . ' ' . $this->profesor?->apellidos),
            'semestre'        => $this->semestre,
            'fecha_matricula' => $this->fecha_matricula,
            'nota_final'      => $this->nota_final,
            'estado'          => $this->estado,
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_alumno'      => 'required|exists:alumnos,id',
            'id_curso'       => 'required|exists:cursos,id',
            'id_profesor'    => 'nullable|exists:profesors,id',
            'id_horario'     => 'nullable|exists:horarios,id_horario',
            'semestre'       => 'required|string',
            'fecha_matricula'=> 'required|date',
            'nota_final'     => 'nullable|numeric|min:0|max:20',
            'estado'         => 'in:aprobado,reprobado,cursando',
        ]);

        return new MatriculaResource(Matricula::create($data));
    }

    public function show(Matricula $matricula)
    {
        return new MatriculaResource($matricula->load(['alumno','curso','profesor','horario']));
    }

    public function update(Request $request, Matricula $matricula)
    {
        $data = $request->validate([
            'id_alumno'      => 'sometimes|exists:alumnos,id',
            'id_curso'       => 'sometimes|exists:cursos,id',
            'id_profesor'    => 'nullable|exists:profesors,id',
            'id_horario'     => 'nullable|exists:horarios,id_horario',
            'semestre'       => 'sometimes|string',
            'fecha_matricula'=> 'sometimes|date',
            'nota_final'     => 'nullable|numeric|min:0|max:20',
            'estado'         => 'in:aprobado,reprobado,cursando',
        ]);

        $matricula->update($data);
        return new MatriculaResource($matricula);
    }

    public function destroy(Matricula $matricula)
    {
        $matricula->delete();
        return response()->json(['message' => 'Matrícula eliminada']);
    }
}
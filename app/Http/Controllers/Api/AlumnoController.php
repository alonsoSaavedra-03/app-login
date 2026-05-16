<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AlumnoResource;
use App\Models\Alumno;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    public function index(Request $request)
    {
        $query = Alumno::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('nombre',    'like', "%{$s}%")
                ->orWhere('apellidos','like', "%{$s}%")
                ->orWhere('dni',      'like', "%{$s}%")
                ->orWhere('email',    'like', "%{$s}%");
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado_matricula', $request->estado);
        }

        return AlumnoResource::collection($query->latest()->paginate(10));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'           => 'required|string|max:255',
            'apellidos'        => 'required|string|max:255',
            'fecha_nacimiento' => 'required|date',
            'dni'              => 'required|string|unique:alumnos',
            'direccion'        => 'nullable|string',
            'telefono'         => 'nullable|string',
            'email'            => 'required|email|unique:alumnos',
            'estado_matricula' => 'in:matriculado,inactivo',
        ]);

        return new AlumnoResource(Alumno::create($data));
    }

    public function show(Alumno $alumno)
    {
        return new AlumnoResource($alumno);
    }

    public function update(Request $request, Alumno $alumno)
    {
        $data = $request->validate([
            'nombre'           => 'sometimes|string|max:255',
            'apellidos'        => 'sometimes|string|max:255',
            'fecha_nacimiento' => 'sometimes|date',
            'dni'              => 'sometimes|string|unique:alumnos,dni,' . $alumno->id,
            'direccion'        => 'nullable|string',
            'telefono'         => 'nullable|string',
            'email'            => 'sometimes|email|unique:alumnos,email,' . $alumno->id,
            'estado_matricula' => 'in:matriculado,inactivo',
        ]);

        $alumno->update($data);
        return new AlumnoResource($alumno);
    }

    public function destroy(Alumno $alumno)
    {
        $alumno->delete();
        return response()->json(['message' => 'Alumno eliminado']);
    }
}
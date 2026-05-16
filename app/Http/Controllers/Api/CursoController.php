<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CursoResource;
use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function index(Request $request)
    {
        $query = Curso::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('nombre_curso', 'like', "%{$s}%")
                ->orWhere('codigo_curso', 'like', "%{$s}%");
            });
        }

        return CursoResource::collection($query->latest()->paginate(10));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_curso' => 'required|string|max:255',
            'codigo_curso' => 'required|string|unique:cursos',
            'creditos'     => 'required|integer|min:1',
            'descripcion'  => 'nullable|string',
        ]);

        return new CursoResource(Curso::create($data));
    }

    public function show(Curso $curso)
    {
        return new CursoResource($curso);
    }

    public function update(Request $request, Curso $curso)
    {
        $data = $request->validate([
            'nombre_curso' => 'sometimes|string|max:255',
            'codigo_curso' => 'sometimes|string|unique:cursos,codigo_curso,' . $curso->id,
            'creditos'     => 'sometimes|integer|min:1',
            'descripcion'  => 'nullable|string',
        ]);

        $curso->update($data);
        return new CursoResource($curso);
    }

    public function destroy(Curso $curso)
    {
        $curso->delete();
        return response()->json(['message' => 'Curso eliminado']);
    }
}
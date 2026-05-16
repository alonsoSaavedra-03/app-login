<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProfesorResource;
use App\Models\Profesor;
use Illuminate\Http\Request;

class ProfesorController extends Controller
{
    public function index(Request $request)
    {
        $query = Profesor::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('nombre',       'like', "%{$s}%")
                ->orWhere('apellidos',  'like', "%{$s}%")
                ->orWhere('especialidad','like', "%{$s}%");
            });
        }

        return ProfesorResource::collection($query->latest()->paginate(10));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'       => 'required|string|max:255',
            'apellidos'    => 'required|string|max:255',
            'especialidad' => 'required|string|max:255',
        ]);

        return new ProfesorResource(Profesor::create($data));
    }

    public function show(Profesor $profesor)
    {
        return new ProfesorResource($profesor);
    }

    public function update(Request $request, Profesor $profesor)
    {
        $data = $request->validate([
            'nombre'       => 'sometimes|string|max:255',
            'apellidos'    => 'sometimes|string|max:255',
            'especialidad' => 'sometimes|string|max:255',
        ]);

        $profesor->update($data);
        return new ProfesorResource($profesor);
    }

    public function destroy(Profesor $profesor)
    {
        $profesor->delete();
        return response()->json(['message' => 'Profesor eliminado']);
    }
}
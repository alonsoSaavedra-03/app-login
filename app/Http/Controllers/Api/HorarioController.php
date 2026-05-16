<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HorarioResource;
use App\Models\Horario;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    public function index(Request $request)
    {
        $query = Horario::with('curso');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('dia_semana', 'like', "%{$s}%")
                ->orWhereHas('curso', fn($q) => $q->where('nombre_curso', 'like', "%{$s}%"));
        }

        return HorarioResource::collection($query->latest('id_horario')->paginate(10));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_curso'    => 'required|exists:cursos,id',
            'dia_semana'  => 'required|string',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin'    => 'required|date_format:H:i|after:hora_inicio',
        ]);

        return new HorarioResource(Horario::create($data));
    }

    public function show(Horario $horario)
    {
        return new HorarioResource($horario->load('curso'));
    }

    public function update(Request $request, Horario $horario)
    {
        $data = $request->validate([
            'id_curso'    => 'sometimes|exists:cursos,id',
            'dia_semana'  => 'sometimes|string',
            'hora_inicio' => 'sometimes|date_format:H:i',
            'hora_fin'    => 'sometimes|date_format:H:i|after:hora_inicio',
        ]);

        $horario->update($data);
        return new HorarioResource($horario);
    }

    public function destroy(Horario $horario)
    {
        $horario->delete();
        return response()->json(['message' => 'Horario eliminado']);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Curso;
use App\Models\Profesor;
use App\Models\Matricula;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $stats = [
            'total_alumnos'    => Alumno::count(),
            'alumnos_activos'  => Alumno::where('estado_matricula', 'matriculado')->count(),
            'total_cursos'     => Curso::count(),
            'total_profesores' => Profesor::count(),
            'total_matriculas' => Matricula::count(),
            'aprobados'        => Matricula::where('estado', 'aprobado')->count(),
            'reprobados'       => Matricula::where('estado', 'reprobado')->count(),
            'cursando'         => Matricula::where('estado', 'cursando')->count(),
        ];

        $matriculas_recientes = Matricula::with(['alumno', 'curso', 'profesor'])
            ->latest()
            ->take(5)
            ->get();

        return view('home', compact('stats', 'matriculas_recientes'));
    }
}
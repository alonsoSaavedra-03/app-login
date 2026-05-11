<?php
 
namespace App\Http\Controllers;
 
use App\Models\Alumno;
use App\Models\Curso;
use App\Models\Profesor;
use App\Models\Horario;
use App\Models\Matricula;
 
class MostrarController extends Controller
{   
    public function mostrar()
    {
        return view('mostrar');
    }
    public function alumnos()
    {
        $datos        = Alumno::orderBy('created_at', 'desc')->paginate(15);
        $totalAlumnos = Alumno::count();
        $matriculados = Alumno::where('estado_matricula', 'matriculado')->count();
        $inactivos    = Alumno::where('estado_matricula', 'inactivo')->count();
 
        return view('mostrar.alumnos', compact('datos', 'totalAlumnos', 'matriculados', 'inactivos'));
    }
 
    public function cursos()
    {
        $datos       = Curso::orderBy('created_at', 'desc')->paginate(15);
        $totalCursos = Curso::count();
 
        return view('mostrar.cursos', compact('datos', 'totalCursos'));
    }
 
    public function profesores()
    {
        $datos           = Profesor::orderBy('created_at', 'desc')->paginate(15);
        $totalProfesores = Profesor::count();
 
        return view('mostrar.profesores', compact('datos', 'totalProfesores'));
    }
 
    public function horarios()
    {
        $datos         = Horario::with('curso')->orderBy('dia_semana')->paginate(15);
        $totalHorarios = Horario::count();
 
        return view('mostrar.horarios', compact('datos', 'totalHorarios'));
    }
 
    public function matriculas()
    {
        $datos           = Matricula::with(['alumno', 'curso', 'profesor', 'horario'])
                            ->orderBy('fecha_matricula', 'desc')
                            ->paginate(15);
        $totalMatriculas = Matricula::count();
        $aprobados       = Matricula::where('estado', 'aprobado')->count();
        $reprobados      = Matricula::where('estado', 'reprobado')->count();
        $cursando        = Matricula::where('estado', 'cursando')->count();
 
        return view('mostrar.matriculas', compact('datos', 'totalMatriculas', 'aprobados', 'reprobados', 'cursando'));
    }
}
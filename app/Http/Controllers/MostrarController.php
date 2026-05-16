<?php
 
namespace App\Http\Controllers;
 
use App\Models\Alumno;
use App\Models\Curso;
use App\Models\Profesor;
use App\Models\Horario;
use App\Models\Matricula;
 
class MostrarController extends Controller
{   
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function alumnos()
    {
        return view('dashboard.alumnos');
    }

    public function cursos()
    {
        return view('dashboard.cursos');
    }

    public function profesores()
    {
        return view('dashboard.profesores');
    }

    public function horarios()
    {
        return view('dashboard.horarios');
    }

    public function matriculas()
    {
        return view('dashboard.matriculas');
    }
}
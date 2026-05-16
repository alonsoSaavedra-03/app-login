<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AlumnoController;
use App\Http\Controllers\Api\CursoController;
use App\Http\Controllers\Api\ProfesorController;
use App\Http\Controllers\Api\HorarioController;
use App\Http\Controllers\Api\MatriculaController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth.basic')->get('/user',function(Request $request)
    {
        return $request->user();
    }
);

Route::apiResource('alumnos',   AlumnoController::class);
Route::apiResource('cursos',    CursoController::class);
Route::apiResource('profesores', ProfesorController::class);
Route::apiResource('horarios',  HorarioController::class);
Route::apiResource('matriculas', MatriculaController::class);
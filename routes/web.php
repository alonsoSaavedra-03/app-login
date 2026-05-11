<?php
 
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MostrarController;
 
Route::get('/', function () {
    return view('welcome');
});
 
Auth::routes();
 
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
 
Route::get('/login/google', [App\Http\Controllers\Auth\LoginController::class, 'redirectToGoogle']);
Route::get('/login/google/callback', [App\Http\Controllers\Auth\LoginController::class, 'handleGoogleCallback']);
 
Route::get('/mostrar', [MostrarController::class, 'mostrar'])->name('mostrar');

Route::get('/dashboard',            [MostrarController::class, 'alumnos'])    ->name('mostrar.alumnos');
Route::get('/dashboard/cursos',     [MostrarController::class, 'cursos'])     ->name('mostrar.cursos');
Route::get('/dashboard/profesores', [MostrarController::class, 'profesores']) ->name('mostrar.profesores');
Route::get('/dashboard/horarios',   [MostrarController::class, 'horarios'])   ->name('mostrar.horarios');
Route::get('/dashboard/matriculas', [MostrarController::class, 'matriculas']) ->name('mostrar.matriculas');
 
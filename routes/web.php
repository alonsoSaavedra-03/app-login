<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MostrarController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\FacebookLoginController;
use App\Http\Controllers\Auth\GitHubLoginController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/login/google', [App\Http\Controllers\Auth\LoginController::class, 'redirectToGoogle']);
Route::get('/login/google/callback', [App\Http\Controllers\Auth\LoginController::class, 'handleGoogleCallback']);

Route::get('/login/facebook', [FacebookLoginController::class, 'redirectToFacebook']);
Route::get('/login/facebook/callback', [FacebookLoginController::class, 'handleFacebookCallback']);

Route::get('/login/github', [GitHubLoginController::class, 'redirectToGitHub']);
Route::get('/login/github/callback', [GitHubLoginController::class, 'handleGitHubCallback']);

Route::get('/mostrar', [MostrarController::class, 'mostrar'])->name('mostrar');

// ── Dashboard (protegido) ──────────────────────────────────────────
Route::middleware(['auth'])->prefix('dashboard')->group(function () {
    Route::get('/',           [MostrarController::class, 'alumnos'])    ->name('mostrar.alumnos');
    Route::get('/cursos',     [MostrarController::class, 'cursos'])     ->name('mostrar.cursos');
    Route::get('/profesores', [MostrarController::class, 'profesores']) ->name('mostrar.profesores');
    Route::get('/horarios',   [MostrarController::class, 'horarios'])   ->name('mostrar.horarios');
    Route::get('/matriculas', [MostrarController::class, 'matriculas']) ->name('mostrar.matriculas');
    Route::get('/alumnos', [MostrarController::class, 'alumnos']) ->name('mostrar.alumnos');
});
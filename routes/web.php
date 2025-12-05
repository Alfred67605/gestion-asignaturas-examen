<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsignaturaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Rutas del Módulo Asignaturas
|--------------------------------------------------------------------------
*/

// API Routes para Asignaturas (JSON)
Route::get('/asignaturas', [AsignaturaController::class, 'listar']);
Route::post('/asignaturas', [AsignaturaController::class, 'crear']);

// Vista Blade para Asignaturas (Formulario + Tabla)
Route::get('/asignaturas/lista', function() {
    $asignaturas = \App\Models\Asignatura::all();
    return view('asignaturas.index', compact('asignaturas'));
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsignaturaController;   // ← ESTA LÍNEA ES LA IMPORTANTE

Route::get('/', function(){ return redirect('/asignaturas'); });

// Rutas para API simple
Route::post('/asignaturas/crear', [AsignaturaController::class, 'crear']);
Route::get('/asignaturas/listar', [AsignaturaController::class, 'listar']);

// Ruta para vista Blade
Route::get('/asignaturas', [AsignaturaController::class, 'vistaListar'])
    ->name('asignaturas.index');

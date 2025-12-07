<?php

use App\Http\Controllers\CursoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CursoController::class, 'index']);

Route::get('/crear/{nombre}/{descripcion}', [CursoController::class, 'crear']);

Route::get('/ver/{id}', [CursoController::class, 'ver']);

Route::get('/actualizar/{id}/{nombre?}/{descripcion?}', [CursoController::class, 'actualizar']);

Route::get('/eliminar/{id}', [CursoController::class, 'eliminar']);
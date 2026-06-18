<?php

use App\Http\Controllers\Api\MaterialController;
use App\Http\Controllers\Api\ReporteController;
use App\Http\Controllers\Api\RegistroController;
use App\Http\Controllers\Api\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/materiales', [MaterialController::class, 'index']);
Route::get('/materiales/{material}', [MaterialController::class, 'show']);

Route::get('/usuarios/{cedula}', [UsuarioController::class, 'show']);
Route::post('/usuarios', [UsuarioController::class, 'store']);
Route::get('/usuarios/{cedula}/historial', [UsuarioController::class, 'historial']);

Route::post('/registros', [RegistroController::class, 'store']);

Route::get('/reportes/resumen', [ReporteController::class, 'resumen']);

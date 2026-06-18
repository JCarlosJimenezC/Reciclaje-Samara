<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EstacionController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.dashboard'));

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('materiales', MaterialController::class)->except(['show']);
    Route::resource('estaciones', EstacionController::class)->except(['show']);
    Route::resource('usuarios', UsuarioController::class)->only(['index', 'show', 'create', 'store', 'edit', 'update']);
});

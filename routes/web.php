<?php

use App\Http\Controllers\DashboardController;

use App\Http\Controllers\EquipoController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\MantenimientoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('ubicaciones', UbicacionController::class);
Route::resource('equipos', EquipoController::class);
Route::resource('mantenimientos', MantenimientoController::class);


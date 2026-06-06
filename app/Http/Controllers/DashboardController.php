<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Ubicacion;
use App\Models\Mantenimiento;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEquipos = Equipo::count();
        $totalUbicaciones = Ubicacion::count();
        $totalMantenimientos = Mantenimiento::count();
        $equiposMantenimiento = Equipo::where('estado', 'En mantenimiento')->count();

        return view('dashboard', compact(
            'totalEquipos',
            'totalUbicaciones',
            'totalMantenimientos',
            'equiposMantenimiento'
        ));
    }
}
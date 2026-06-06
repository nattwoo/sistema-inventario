<?php

namespace App\Http\Controllers;

use App\Models\Mantenimiento;
use App\Models\Equipo;
use Illuminate\Http\Request;

class MantenimientoController extends Controller
{
    // 1. Ver la bitácora completa de servicios realizados
    public function index()
    {
        // Cargamos el mantenimiento junto con la relación del equipo para ver marcas y números de serie
        $mantenimientos = Mantenimiento::with('equipo')->get();
        return view('mantenimientos.index', compact('mantenimientos'));
    }

    // 2. Mostrar formulario para registrar una nueva orden de servicio
    public function create()
    {
        // Mandamos llamar todos los equipos para meterlos al menú select
        $equipos = Equipo::all();
        return view('mantenimientos.create', compact('equipos'));
    }

    // 3. Guardar el reporte técnico en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'id_equipo' => 'required|exists:equipos,id_equipo',
            'tipo_mantenimiento' => 'required|string',
            'descripcion_falla' => 'required|string',
            'acciones_realizadas' => 'required|string',
            'fecha_mantenimiento' => 'required|date',
        ]);

        Mantenimiento::create($request->all());

        return redirect()->route('mantenimientos.index')->with('success', 'Reporte de servicio añadido a la bitácora.');
    }

    // 4. Mostrar formulario para corregir o actualizar un reporte existente
    public function edit($id)
    {
        $mantenimiento = Mantenimiento::findOrFail($id);
        $equipos = Equipo::all();
        return view('mantenimientos.edit', compact('mantenimiento', 'equipos'));
    }

    // 5. Guardar los cambios editados
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_equipo' => 'required|exists:equipos,id_equipo',
            'tipo_mantenimiento' => 'required|string',
            'descripcion_falla' => 'required|string',
            'acciones_realizadas' => 'required|string',
            'fecha_mantenimiento' => 'required|date',
        ]);

        $mantenimiento = Mantenimiento::findOrFail($id);
        $mantenimiento->update($request->all());

        return redirect()->route('mantenimientos.index')->with('success', 'Reporte de servicio actualizado correctamente.');
    }

    // 6. Eliminar un registro de la bitácora
    public function destroy($id)
    {
        $mantenimiento = Mantenimiento::findOrFail($id);
        $mantenimiento->delete();

        return redirect()->route('mantenimientos.index')->with('success', 'Registro de servicio eliminado.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Ubicacion;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $equipos = Equipo::with('ubicacion')
            ->when($buscar, function ($query, $buscar) {
                $query->where('num_serie', 'like', "%$buscar%")
                    ->orWhere('tipo_equipo', 'like', "%$buscar%")
                    ->orWhere('marca', 'like', "%$buscar%")
                    ->orWhere('modelo', 'like', "%$buscar%");
            })
            ->orderBy('id_equipo', 'desc')
            ->get();

        return view('equipos.index', compact('equipos', 'buscar'));
    }

    public function create()
    {
        $ubicaciones = Ubicacion::all();
        return view('equipos.create', compact('ubicaciones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo_equipo' => 'required|string',
            'num_serie' => 'required|string|unique:equipos,num_serie',
            'marca' => 'required|string',
            'modelo' => 'required|string',
            'caracteristicas' => 'required|string',
            'estado' => 'required|string',
            'ubicacion_id' => 'required|exists:ubicacions,id_ubicacion',
        ]);

        Equipo::create($request->all());

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo registrado exitosamente en el inventario.');
    }

    public function edit($id)
    {
        $equipo = Equipo::findOrFail($id);
        $ubicaciones = Ubicacion::all();

        return view('equipos.edit', compact('equipo', 'ubicaciones'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tipo_equipo' => 'required|string',
            'num_serie' => 'required|string|unique:equipos,num_serie,' . $id . ',id_equipo',
            'marca' => 'required|string',
            'modelo' => 'required|string',
            'caracteristicas' => 'required|string',
            'estado' => 'required|string',
            'ubicacion_id' => 'required|exists:ubicacions,id_ubicacion',
        ]);

        $equipo = Equipo::findOrFail($id);
        $equipo->update($request->all());

        return redirect()->route('equipos.index')
            ->with('success', 'Datos del equipo actualizados correctamente.');
    }

    public function destroy($id)
    {
        $equipo = Equipo::findOrFail($id);
        $equipo->delete();

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo dado de baja y removido del sistema.');
    }
}
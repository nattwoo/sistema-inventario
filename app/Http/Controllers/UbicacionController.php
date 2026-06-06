<?php

namespace App\Http\Controllers;

use App\Models\Ubicacion;
use Illuminate\Http\Request;

class UbicacionController extends Controller
{
    public function index()
    {
        $ubicaciones = Ubicacion::all();
        return view('ubicaciones.index', compact('ubicaciones'));
    }

    public function create()
    {
        return view('ubicaciones.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_area' => 'required|string|max:255',
            'capacidad' => 'required|integer|min:1',
        ]);

        Ubicacion::create($request->all());
        return redirect()->route('ubicaciones.index')->with('success', 'Área registrada correctamente.');
    }

    public function edit($id)
    {
        $ubicacion = Ubicacion::findOrFail($id);
        return view('ubicaciones.edit', compact('ubicacion'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_area' => 'required|string|max:255',
            'capacidad' => 'required|integer|min:1',
        ]);

        $ubicacion = Ubicacion::findOrFail($id);
        $ubicacion->update($request->all());
        return redirect()->route('ubicaciones.index')->with('success', 'Área actualizada correctamente.');
    }

    public function destroy($id)
    {
        $ubicacion = Ubicacion::findOrFail($id);
        $ubicacion->delete();
        return redirect()->route('ubicaciones.index')->with('success', 'Área eliminada correctamente.');
    }
}
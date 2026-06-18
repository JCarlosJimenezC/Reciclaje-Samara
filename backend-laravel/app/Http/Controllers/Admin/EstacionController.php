<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Estacion;
use Illuminate\Http\Request;

class EstacionController extends Controller
{
    public function index()
    {
        $estaciones = Estacion::latest()->get();
        return view('admin.estaciones.index', compact('estaciones'));
    }

    public function create()
    {
        return view('admin.estaciones.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'    => 'required|string|max:100',
            'ubicacion' => 'required|string|max:255',
        ]);
        $datos['activa'] = $request->has('activa');
        Estacion::create($datos);
        return redirect()->route('admin.estaciones.index')->with('exito', 'Estación creada exitosamente.');
    }

    public function edit(Estacion $estacion)
    {
        return view('admin.estaciones.edit', compact('estacion'));
    }

    public function update(Request $request, Estacion $estacion)
    {
        $datos = $request->validate([
            'nombre'    => 'required|string|max:100',
            'ubicacion' => 'required|string|max:255',
        ]);
        $datos['activa'] = $request->has('activa');
        $estacion->update($datos);
        return redirect()->route('admin.estaciones.index')->with('exito', 'Estación actualizada.');
    }

    public function destroy(Estacion $estacion)
    {
        $estacion->delete();
        return redirect()->route('admin.estaciones.index')->with('exito', 'Estación eliminada.');
    }
}

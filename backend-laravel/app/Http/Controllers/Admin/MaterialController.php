<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        $materiales = Material::latest()->get();
        return view('admin.materiales.index', compact('materiales'));
    }

    public function create()
    {
        return view('admin.materiales.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'       => 'required|string|max:100',
            'puntos_por_kg'=> 'required|numeric|min:0',
            'unidad'       => 'required|string|max:20',
            'descripcion'  => 'nullable|string|max:500',
            'activo'       => 'boolean',
        ]);
        $datos['activo'] = $request->has('activo');
        Material::create($datos);
        return redirect()->route('admin.materiales.index')->with('exito', 'Material creado exitosamente.');
    }

    public function edit(Material $material)
    {
        return view('admin.materiales.edit', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $datos = $request->validate([
            'nombre'       => 'required|string|max:100',
            'puntos_por_kg'=> 'required|numeric|min:0',
            'unidad'       => 'required|string|max:20',
            'descripcion'  => 'nullable|string|max:500',
        ]);
        $datos['activo'] = $request->has('activo');
        $material->update($datos);
        return redirect()->route('admin.materiales.index')->with('exito', 'Material actualizado.');
    }

    public function destroy(Material $material)
    {
        $material->delete();
        return redirect()->route('admin.materiales.index')->with('exito', 'Material eliminado.');
    }
}

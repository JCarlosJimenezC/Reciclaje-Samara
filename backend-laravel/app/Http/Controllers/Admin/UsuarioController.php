<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegistroReciclaje;
use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::orderByDesc('puntos_totales')->get();
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function show(Usuario $usuario)
    {
        $registros = $usuario->registros()->with(['material', 'estacion'])->latest()->paginate(15);
        return view('admin.usuarios.show', compact('usuario', 'registros'));
    }

    public function create()
    {
        return view('admin.usuarios.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'   => 'required|string|max:255',
            'cedula'   => 'required|string|unique:usuarios,cedula',
            'email'    => 'nullable|email',
            'telefono' => 'nullable|string|max:20',
        ]);
        Usuario::create($datos);
        return redirect()->route('admin.usuarios.index')->with('exito', 'Usuario registrado.');
    }

    public function edit(Usuario $usuario)
    {
        return view('admin.usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, Usuario $usuario)
    {
        $datos = $request->validate([
            'nombre'   => 'required|string|max:255',
            'email'    => 'nullable|email',
            'telefono' => 'nullable|string|max:20',
        ]);
        $usuario->update($datos);
        return redirect()->route('admin.usuarios.index')->with('exito', 'Usuario actualizado.');
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function show(string $cedula): JsonResponse
    {
        $usuario = Usuario::where('cedula', $cedula)->first();

        if (! $usuario) {
            return response()->json(['mensaje' => 'Usuario no encontrado'], 404);
        }

        return response()->json($usuario);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'nombre'   => 'required|string|max:255',
            'cedula'   => 'required|string|unique:usuarios,cedula',
            'email'    => 'nullable|email',
            'telefono' => 'nullable|string|max:20',
        ]);

        $usuario = Usuario::create($datos);
        return response()->json($usuario, 201);
    }

    public function historial(string $cedula): JsonResponse
    {
        $usuario = Usuario::where('cedula', $cedula)->first();

        if (! $usuario) {
            return response()->json(['mensaje' => 'Usuario no encontrado'], 404);
        }

        $registros = $usuario->registros()
            ->with(['material', 'estacion'])
            ->latest()
            ->get();

        return response()->json([
            'usuario'   => $usuario,
            'registros' => $registros,
        ]);
    }
}

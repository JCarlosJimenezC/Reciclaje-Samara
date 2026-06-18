<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\RegistroReciclaje;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistroController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'usuario_id'  => 'required|exists:usuarios,id',
            'material_id' => 'required|exists:materiales,id',
            'estacion_id' => 'required|exists:estaciones,id',
            'cantidad_kg' => 'required|numeric|min:0.001',
            'notas'       => 'nullable|string|max:500',
        ]);

        $material = Material::findOrFail($datos['material_id']);
        $puntos   = (int) round($material->puntos_por_kg * $datos['cantidad_kg']);

        DB::transaction(function () use ($datos, $puntos, &$registro) {
            $registro = RegistroReciclaje::create(array_merge($datos, ['puntos_obtenidos' => $puntos]));

            Usuario::where('id', $datos['usuario_id'])
                ->increment('puntos_totales', $puntos);
        });

        $registro->load(['usuario', 'material', 'estacion']);

        return response()->json([
            'registro'       => $registro,
            'puntos_ganados' => $puntos,
            'puntos_totales' => $registro->usuario->puntos_totales,
        ], 201);
    }
}

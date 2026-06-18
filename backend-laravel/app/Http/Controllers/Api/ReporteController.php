<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\RegistroReciclaje;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function resumen(): JsonResponse
    {
        $porMaterial = DB::table('registros_reciclaje')
            ->join('materiales', 'registros_reciclaje.material_id', '=', 'materiales.id')
            ->select(
                'materiales.nombre',
                DB::raw('SUM(cantidad_kg) as total_kg'),
                DB::raw('SUM(puntos_obtenidos) as total_puntos'),
                DB::raw('COUNT(*) as total_registros')
            )
            ->groupBy('materiales.id', 'materiales.nombre')
            ->orderByDesc('total_kg')
            ->get();

        $topUsuarios = Usuario::orderByDesc('puntos_totales')
            ->limit(5)
            ->get(['id', 'nombre', 'cedula', 'puntos_totales']);

        $totalGeneral = RegistroReciclaje::count();
        $totalKg      = RegistroReciclaje::sum('cantidad_kg');
        $totalPuntos  = RegistroReciclaje::sum('puntos_obtenidos');

        return response()->json([
            'por_material'  => $porMaterial,
            'top_usuarios'  => $topUsuarios,
            'total_registros' => $totalGeneral,
            'total_kg'      => round($totalKg, 2),
            'total_puntos'  => $totalPuntos,
        ]);
    }
}

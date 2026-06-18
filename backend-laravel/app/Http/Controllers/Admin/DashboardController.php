<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\RegistroReciclaje;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $topUsuarios = Usuario::orderByDesc('puntos_totales')->limit(5)->get();

        $porMaterial = DB::table('registros_reciclaje')
            ->join('materiales', 'registros_reciclaje.material_id', '=', 'materiales.id')
            ->select('materiales.nombre', DB::raw('SUM(cantidad_kg) as total_kg'), DB::raw('COUNT(*) as total_registros'))
            ->groupBy('materiales.id', 'materiales.nombre')
            ->orderByDesc('total_kg')
            ->get();

        $registrosRecientes = RegistroReciclaje::with(['usuario', 'material', 'estacion'])
            ->latest()->limit(10)->get();

        $stats = [
            'total_usuarios'  => Usuario::count(),
            'total_kg'        => round(RegistroReciclaje::sum('cantidad_kg'), 2),
            'total_registros' => RegistroReciclaje::count(),
            'total_puntos'    => RegistroReciclaje::sum('puntos_obtenidos'),
        ];

        return view('admin.dashboard', compact('topUsuarios', 'porMaterial', 'registrosRecientes', 'stats'));
    }
}

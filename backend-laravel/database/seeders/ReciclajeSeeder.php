<?php

namespace Database\Seeders;

use App\Models\Estacion;
use App\Models\Material;
use App\Models\RegistroReciclaje;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class ReciclajeSeeder extends Seeder
{
    public function run(): void
    {
        $materiales = [
            ['nombre' => 'Plástico PET', 'puntos_por_kg' => 15, 'unidad' => 'kg', 'descripcion' => 'Botellas de agua, refrescos', 'activo' => true],
            ['nombre' => 'Vidrio',       'puntos_por_kg' => 8,  'unidad' => 'kg', 'descripcion' => 'Botellas, frascos de vidrio', 'activo' => true],
            ['nombre' => 'Papel / Cartón','puntos_por_kg'=> 5,  'unidad' => 'kg', 'descripcion' => 'Periódicos, cajas, revistas', 'activo' => true],
            ['nombre' => 'Aluminio',     'puntos_por_kg' => 30, 'unidad' => 'kg', 'descripcion' => 'Latas de aluminio', 'activo' => true],
            ['nombre' => 'Aceite usado', 'puntos_por_kg' => 20, 'unidad' => 'litros', 'descripcion' => 'Aceite de cocina usado', 'activo' => true],
            ['nombre' => 'Electrónicos', 'puntos_por_kg' => 25, 'unidad' => 'kg', 'descripcion' => 'Celulares, baterías, cables', 'activo' => true],
        ];
        foreach ($materiales as $m) {
            Material::create($m);
        }

        $estaciones = [
            ['nombre' => 'Estación Central Sámara',  'ubicacion' => 'Frente al parque central, Sámara, Nicoya', 'activa' => true],
            ['nombre' => 'Estación Playa Sámara',    'ubicacion' => 'Calle principal, 100m del acceso a la playa', 'activa' => true],
            ['nombre' => 'Estación Escuela Guanacaste','ubicacion'=> 'Escuela Alfredo González Flores, Sámara', 'activa' => true],
        ];
        foreach ($estaciones as $e) {
            Estacion::create($e);
        }

        $usuarios = [
            ['nombre' => 'María Vargas Mora',   'cedula' => '5-0123-0456', 'email' => 'maria@ejemplo.cr', 'telefono' => '8800-1111'],
            ['nombre' => 'Carlos Jiménez Solís','cedula' => '5-0234-0567', 'email' => 'carlos@ejemplo.cr','telefono' => '8800-2222'],
            ['nombre' => 'Ana Rojas Campos',    'cedula' => '5-0345-0678', 'email' => 'ana@ejemplo.cr',   'telefono' => '8800-3333'],
            ['nombre' => 'Luis Pérez Ulate',    'cedula' => '5-0456-0789', 'email' => null,               'telefono' => '8800-4444'],
            ['nombre' => 'Sofía Murillo Vega',  'cedula' => '5-0567-0890', 'email' => 'sofia@ejemplo.cr', 'telefono' => null],
        ];
        foreach ($usuarios as $u) {
            Usuario::create($u);
        }

        $mat     = Material::all()->keyBy('nombre');
        $est     = Estacion::all();
        $users   = Usuario::all();

        $registros = [
            [$users[0]->id, $mat['Plástico PET']->id, $est[0]->id, 2.5],
            [$users[0]->id, $mat['Aluminio']->id,     $est[0]->id, 0.8],
            [$users[1]->id, $mat['Vidrio']->id,       $est[1]->id, 5.0],
            [$users[1]->id, $mat['Papel / Cartón']->id,$est[1]->id,3.2],
            [$users[2]->id, $mat['Plástico PET']->id, $est[2]->id, 1.5],
            [$users[2]->id, $mat['Electrónicos']->id, $est[0]->id, 0.5],
            [$users[3]->id, $mat['Aceite usado']->id, $est[1]->id, 2.0],
            [$users[4]->id, $mat['Aluminio']->id,     $est[2]->id, 1.2],
        ];

        foreach ($registros as [$uid, $mid, $eid, $kg]) {
            $material = Material::find($mid);
            $puntos   = (int) round($material->puntos_por_kg * $kg);
            RegistroReciclaje::create([
                'usuario_id'     => $uid,
                'material_id'    => $mid,
                'estacion_id'    => $eid,
                'cantidad_kg'    => $kg,
                'puntos_obtenidos'=> $puntos,
            ]);
            Usuario::where('id', $uid)->increment('puntos_totales', $puntos);
        }
    }
}

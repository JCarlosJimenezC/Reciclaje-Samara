<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroReciclaje extends Model
{
    protected $table    = 'registros_reciclaje';
    protected $fillable = ['usuario_id', 'material_id', 'estacion_id', 'cantidad_kg', 'puntos_obtenidos', 'notas'];

    protected $casts = ['cantidad_kg' => 'float'];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function estacion(): BelongsTo
    {
        return $this->belongsTo(Estacion::class);
    }
}

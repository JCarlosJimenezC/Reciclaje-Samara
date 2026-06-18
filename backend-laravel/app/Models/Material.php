<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    protected $table    = 'materiales';
    protected $fillable = ['nombre', 'puntos_por_kg', 'unidad', 'descripcion', 'activo'];

    protected $casts = ['activo' => 'boolean', 'puntos_por_kg' => 'float'];

    public function registros(): HasMany
    {
        return $this->hasMany(RegistroReciclaje::class);
    }
}

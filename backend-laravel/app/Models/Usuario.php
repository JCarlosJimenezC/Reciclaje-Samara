<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Model
{
    protected $table    = 'usuarios';
    protected $fillable = ['nombre', 'cedula', 'email', 'telefono', 'puntos_totales'];

    public function registros(): HasMany
    {
        return $this->hasMany(RegistroReciclaje::class);
    }
}

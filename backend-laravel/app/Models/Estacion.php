<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estacion extends Model
{
    protected $table    = 'estaciones';
    protected $fillable = ['nombre', 'ubicacion', 'activa'];

    protected $casts = ['activa' => 'boolean'];

    public function registros(): HasMany
    {
        return $this->hasMany(RegistroReciclaje::class);
    }
}

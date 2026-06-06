<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    protected $primaryKey = 'id_ubicacion'; // Indicamos nuestra PK personalizada
    protected $fillable = ['nombre_area', 'capacidad'];

    // Una ubicación puede tener muchos equipos asociados
    public function equipos()
    {
        return $this->hasMany(Equipo::class, 'ubicacion_id', 'id_ubicacion');
    }
}
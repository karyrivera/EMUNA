<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maquilero extends Model
{
    protected $fillable = [
        'nombre',
        'capacidad_minima',
        'capacidad_maxima',
        'tiempo_estimado_entrega',
        'tipo_mercancia',
        'fecha_pedido',
        'fecha_entrega',
    ];
}

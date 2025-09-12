<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoProceso extends Model
{
    protected $fillable = [
        'nombre',
        'pieza',
    ];
    protected $table = 'tipo_procesos';
}

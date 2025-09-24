<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Modelo extends Model
{
    protected $fillable = [
        'sku',
        'nombre',
        'tipo',
        'cliente_id',
        'marca',
        'compradora',
        'molde',
        'descripcion',
        'color_id',
        'proveedor_id',
        'mts',
        'kgs',
        'precio_max_estampado',
        'precio_max_maquila',
        'foto',
    ];
    protected $table = 'modelos';

    public function cliente():BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }


    public function color():BelongsTo
    {
        return $this->belongsTo(Color::class);
    }

    public function proveedor():BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function tallasModelo():hashMany
    {
        return $this->hasMany(TallaModelo::class);
    }
    public function telasModelo():hashMany
    {
        return $this->hasMany(TelaModelo::class);
    }




}

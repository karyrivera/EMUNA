<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Variante;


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
        'cantidad_telas',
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
    public function tela():BelongsTo
    {
        return $this->belongsTo(Tela::class);
    }
    public function talla():BelongsTo
    {
        return $this->belongsTo(Talla::class);
    }
    public function proveedor():BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function modeloTelaTallas():HasMany
    {
        return $this->hasMany(ModeloTelaTallas::class);
    }
    public function variantes():HasMany
    {
        return $this->hasMany(Variante::class);
    }




}

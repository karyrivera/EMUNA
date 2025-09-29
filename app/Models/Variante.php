<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Variante extends Model
{
    protected $fillable = [
        'modelo_id',
        'tela_id',
        'color_id',
        'proveedor_id',
        'tipo_tela',
        'nombre_tela',
        'consumo',
        'aprovechamiento',
        'ancho',
        'tolerancia',
        'medida',
        'rendimiento',
        'composicion',
        'precio',
        'subtotal',
        'materia_prima',
    ];
    protected $table = 'variantes';

    public function modelo(): BelongsTo
    {
        return $this->belongsTo(Modelo::class);
    }
    public function tela(): BelongsTo
    {
        return $this->belongsTo(Tela::class);
    }
    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class);  
    }
    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }
}

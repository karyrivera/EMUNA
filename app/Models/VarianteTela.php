<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VarianteTela extends Model
{
    protected $fillable = [
        'variante_id',
        'tela_id',
        'color_id',
        'proveedor_id',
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
        'etiqueta',
    ];

    protected $table = 'variante_telas';

    public function variante(): BelongsTo
    {
        return $this->belongsTo(Variante::class);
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



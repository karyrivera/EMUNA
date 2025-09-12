<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tela extends Model
{
    protected $fillable = [
        'nombre',
        'composicion',
        'color_id',
        'ancho',
        'precio',
        'proveedor_id',
        'peso',
        'rendimiento',
    ];

    public function proveedor():BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }
    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class ModeloTelaTallas extends Pivot
{
    protected $fillable = [
        'modelo_id',
        'talla_id',
        'tela_id',
        'color_id'
    ];
    protected $table = 'modelos_telas_tallas';

    public function modelo(): BelongsTo
    {
        return $this->belongsTo(Modelo::class);
    }
     public function tela():BelongsTo
    {
        return $this->belongsTo(Tela::class);
    }
     public function talla():BelongsTo
    {
        return $this->belongsTo(Talla::class);
    }
    
    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class);
    }
}

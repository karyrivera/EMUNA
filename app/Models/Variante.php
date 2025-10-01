<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Variante extends Model
{
    protected $fillable = [
        'modelo_id',
        // Los campos específicos de telas ahora viven en VarianteTela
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

    public function telas(): HasMany
    {
        return $this->hasMany(VarianteTela::class);
    }
}

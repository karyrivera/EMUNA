<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Avio extends Model
{
    protected $fillable = [
        'nombre',
        'proveedor_id',
        'descripcion',
        'precio',
    ];
    
    public function proveedor():BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }
}

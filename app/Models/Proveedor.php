<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{
    protected $fillable = ['nombre', 'tipo_proveedor'];

    protected $table ='proveedores';
    public function telas(): HasMany
    {
        return $this->hasMany(Tela::class);
    }

    
}

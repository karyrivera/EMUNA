<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Color extends Model
{
    protected $fillable = [
        'nombre',
    ];
    protected $table = 'colores';
    public function telas(): HasMany
    {
        return $this->hasMany(Tela::class);
    }
}

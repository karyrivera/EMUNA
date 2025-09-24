<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TallaModelo extends Model
{
    protected $fillable = [
        'modelo_id',
        'talla',
    ];
    protected $table = 'tallas_modelos';

    public function modelo():BelongsTo
    {
        return $this->belongsTo(Modelo::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelaModelo extends Model
{
    protected $fillable = [
        'modelo_id',
        'tela_id',
    ];
    protected $table = 'tela_modelos';

    public function modelo()
    {
        return $this->belongsTo(Modelo::class);
    }
    public function tela()
    {
        return $this->belongsTo(Tela::class);
    }
}

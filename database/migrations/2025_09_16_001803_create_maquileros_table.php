<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('maquileros', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('capacidad_minima'); // partes bajas y medias
            $table->string('capacidad_maxima'); // partes altas y
            $table->string('tiempo_estimado_entrega');
            $table->string('tipo_mercancia');//(modelo, tallas, cantidad), (avios) 
            $table->string('fecha_pedido');
            $table->string('fecha_entrega');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maquileros');
    }
};

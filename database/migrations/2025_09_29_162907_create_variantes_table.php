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
        Schema::create('variantes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('modelo_id');
            $table->unsignedBigInteger('tela_id');
            $table->unsignedBigInteger('color_id');
            $table->unsignedBigInteger('proveedor_id');
            $table->string('tipo_tela');
            $table->string('nombre_tela');
            $table->string('consumo');
            $table->string('aprovechamiento');
            $table->string('ancho');
            $table->string('tolerancia');
            $table->string('medida');
            $table->string('rendimiento');
            $table->string('composicion');
            $table->string('precio');
            $table->string('subtotal');
            $table->string('materia_prima');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variantes');
    }
};

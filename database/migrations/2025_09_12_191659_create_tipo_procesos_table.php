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
        Schema::create('tipo_procesos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Nombre del tipo de proceso
            $table->string('pieza'); // Pieza a la que va ligada
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipo_procesos');
    }
};

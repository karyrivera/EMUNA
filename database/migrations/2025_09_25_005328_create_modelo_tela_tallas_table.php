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
        Schema::create('modelos_telas_tallas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('modelo_id')->constrained()->onDelete('cascade')->references('id')->on('modelos');
            $table->foreignId('talla_id')->constrained()->onDelete('cascade')->references('id')->on('tallas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modelos_telas_tallas');
    }
};

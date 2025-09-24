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
        Schema::create('tallas_modelos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('modelo_id')
                ->constrained()
                ->onDelete('cascade')
                ->references('id')->on('modelos');
            $table->string('talla');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tallas_modelos');
    }
};

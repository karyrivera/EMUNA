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
        Schema::create('telas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('composicion');
            $table->string('color_id');
            $table->string('ancho');
            $table->string('precio');
            $table->foreignId('proveedor_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete()
                ->references('id')->on('proveedores');;
            $table->string('peso')->nullable();
            $table->string('rendimiento')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telas');
    }
};

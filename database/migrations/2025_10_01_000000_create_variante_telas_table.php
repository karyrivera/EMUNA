<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('variante_telas');
        Schema::create('variante_telas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variante_id')->constrained('variantes')->cascadeOnDelete();
            $table->foreignId('tela_id')->nullable()->constrained('telas')->nullOnDelete();
            // Ajustar nombres de tablas según tu esquema existente
            $table->foreignId('color_id')->nullable()->constrained('colores', 'id')->nullOnDelete();
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores', 'id')->nullOnDelete();
            $table->string('nombre_tela')->nullable();
            $table->decimal('consumo', 10, 4)->nullable();
            $table->string('aprovechamiento')->nullable();
            $table->string('ancho')->nullable();
            $table->string('tolerancia')->nullable();
            $table->string('medida')->nullable();
            $table->string('rendimiento')->nullable();
            $table->string('composicion')->nullable();
            $table->decimal('precio', 10, 2)->nullable();
            $table->decimal('subtotal', 12, 2)->nullable();
            $table->string('materia_prima')->nullable();
            $table->string('etiqueta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('variante_telas');
    }
};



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
        Schema::create('modelos', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('nombre');
            $table->enum('tipo', ['resurtible', 'planeacion', 'otb']);//(resurtible, planeacion (cada 4 meses), otb (por unica ocasión)) 
            $table->foreignId('cliente_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete()
                ->references('id')->on('clientes');
            $table->string('marca');
            $table->string('compradora');
            $table->string('molde');
          
            $table->text('descripcion')->nullable();
             $table->foreignId('color_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete()
                ->references('id')->on('colores');
             $table->foreignId('proveedor_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete()
                ->references('id')->on('proveedores');
            $table->decimal('mts', 8, 2)->nullable();
            $table->decimal('kgs', 8, 2)->nullable();
            $table->decimal('precio_max_estampado', 10, 2)->nullable();
            $table->decimal('precio_max_maquila', 10, 2)->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modelos');
    }
};

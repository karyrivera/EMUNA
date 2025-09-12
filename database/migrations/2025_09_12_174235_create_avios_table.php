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
        Schema::create('avios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->foreignId('proveedor_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete()
                ->references('id')->on('proveedores');
            $table->text('descripcion')->nullable();
            $table->string('precio');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avios');
    }
};

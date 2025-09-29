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
        Schema::table('modelos_telas_tallas', function (Blueprint $table) {
            if (!Schema::hasColumn('modelos_telas_tallas', 'tela_id')) {
                $table->foreignId('tela_id')->nullable()->constrained()->onDelete('cascade')->references('id')->on('telas');
            }
            if (!Schema::hasColumn('modelos_telas_tallas', 'color_id')) {
                $table->foreignId('color_id')->nullable()->constrained()
                ->onDelete('cascade')->references('id')->on('colores');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('modelos_telas_tallas', function (Blueprint $table) {
            $table->dropForeign(['tela_id']);
            $table->dropForeign(['color_id']);
            $table->dropColumn(['tela_id', 'color_id']);
        });
    }
};

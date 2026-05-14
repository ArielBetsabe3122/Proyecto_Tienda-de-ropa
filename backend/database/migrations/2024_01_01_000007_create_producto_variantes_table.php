<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producto_variantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')
                  ->constrained('productos')
                  ->onDelete('cascade');
            $table->foreignId('talla_id')
                  ->constrained('tallas')
                  ->onDelete('restrict');
            $table->foreignId('color_id')
                  ->constrained('colores')
                  ->onDelete('restrict');
            $table->string('sku', 50)->unique()->nullable();
            $table->integer('stock')->default(0);
            $table->timestamps();

            $table->unique(['producto_id', 'talla_id', 'color_id'], 'producto_talla_color_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto_variantes');
    }
};

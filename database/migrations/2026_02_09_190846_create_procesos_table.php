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
        Schema::create('procesos', function (Blueprint $table) {
            $table->id();
    
            $table->dateTime('fecha_proceso');
    
            $table->unsignedBigInteger('identificacion_operario');
    
            $table->unsignedBigInteger('producto_procesar');
            $table->unsignedBigInteger('producto_procesado');
    
            $table->decimal('kg_procesar', 10, 2);
            $table->decimal('costo_kg', 10, 2);
    
            $table->decimal('porcentaje_merma', 5, 2)->default(0);
            $table->decimal('kg_resultado', 10, 2);
            $table->decimal('costo_total_proceso', 12, 2);
    
            $table->text('notas')->nullable();
    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procesos');
    }
};

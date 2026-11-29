<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Encabezado: "Inventario, mes 11 del 2026"
        Schema::create('revisiones_inventario', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('mes');
            $table->unsignedSmallInteger('anio');
            $table->date('fecha');              // fecha en que se registró el conteo
            $table->timestamps();

            $table->index(['anio', 'mes']);
        });

        // Una fila por producto contado, con "foto" de código/nombre/unidad y del stock del sistema
        Schema::create('revision_inventario_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('revision_id')
                ->constrained('revisiones_inventario')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('producto_id')->nullable();
            $table->string('codigo');
            $table->string('nombre');
            $table->string('unidad')->nullable();
            $table->decimal('fisico', 14, 2);
            $table->decimal('sistema', 14, 2);
            $table->decimal('diferencia', 14, 2);   // fisico - sistema
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revision_inventario_items');
        Schema::dropIfExists('revisiones_inventario');
    }
};

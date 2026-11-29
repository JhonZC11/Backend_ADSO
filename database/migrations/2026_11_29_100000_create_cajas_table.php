<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cajas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');                              // día en que se abrió
            $table->unsignedTinyInteger('turno')->default(1);   // 1, 2, ... dentro del día
            $table->string('estado', 10)->default('abierta');   // abierta | cerrada
            $table->decimal('base_inicial', 14, 2);             // base de cambio del turno

            // Rango de ventas que pertenece al turno (por id de la tabla ventas):
            // cuentan las ventas con id > venta_id_desde y id <= venta_id_hasta
            $table->unsignedBigInteger('venta_id_desde')->default(0);
            $table->unsignedBigInteger('venta_id_hasta')->nullable();

            $table->timestamp('abierta_at')->nullable();
            $table->timestamp('cerrada_at')->nullable();

            // "Foto" que se guarda al cerrar, para conservar la trazabilidad
            $table->decimal('total_ventas', 14, 2)->nullable();
            $table->unsignedInteger('num_ventas')->nullable();
            $table->decimal('esperado', 14, 2)->nullable();         // base + ventas
            $table->decimal('efectivo_fisico', 14, 2)->nullable();  // lo contado
            $table->decimal('diferencia', 14, 2)->nullable();       // físico - esperado
            $table->text('notas')->nullable();

            $table->timestamps();

            $table->unique(['fecha', 'turno']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cajas');
    }
};

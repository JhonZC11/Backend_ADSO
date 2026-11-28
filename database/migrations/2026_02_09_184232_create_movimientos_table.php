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
    Schema::create('movimientos', function (Blueprint $table) {
        $table->id();
        $table->string('motivo');
        $table->string('documento', 100)->nullable();
        $table->date('fecha_actual');

        $table->unsignedBigInteger('proveedor')->nullable();
        $table->string('nombre_proveedor')->nullable();
        $table->date('fecha_factura')->nullable();

        $table->string('productoId');
        $table->text('descripcion_item')->nullable();

        $table->decimal('cantidad', 12, 2);
        $table->decimal('valor_unitario', 14, 2);
        $table->decimal('valor_total', 16, 2);

        $table->string('tipo');            // entrada | salida
        $table->text('notas')->nullable();

        $table->decimal('stockAnterior', 12, 2)->nullable();
        $table->decimal('stockNuevo', 12, 2)->nullable();

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};
